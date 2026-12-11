<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/ArtistProfile.php';
require_once ROOT_PATH . '/app/models/PortfolioItem.php';
require_once ROOT_PATH . '/app/models/ArtStyle.php';
require_once ROOT_PATH . '/app/models/Review.php';
require_once ROOT_PATH . '/app/models/User.php';

class ArtistController extends Controller
{
    /** پروفایل عمومی آرتیست — قابل مشاهده برای همه */
    public function show(int $id): void
    {
        $artistModel = new ArtistProfile();
        $profile = $artistModel->findByUserId($id);
        if (!$profile) { http_response_code(404); $this->view('errors/404', [], null); return; }

        $userModel = new User();
        $user = $userModel->find($id);

        $portfolio = (new PortfolioItem())->forArtist($id);
        $styles = $artistModel->stylesFor($id);
        $reviews = (new Review())->forArtist($id);

        $displayName = $profile['display_name'] ?: $user['full_name'];
        $bioExcerpt  = trim(mb_substr((string)($user['bio'] ?? ''), 0, 155));

        $this->view('artist/show', [
            'profile'   => $profile,
            'user'      => $user,
            'portfolio' => $portfolio,
            'styles'    => $styles,
            'reviews'   => $reviews,
            'title'     => $displayName . ' — ArtHub Persia',
            'description' => $bioExcerpt !== '' ? $bioExcerpt : ($displayName . ' در ArtHub Persia — نمونه‌کار، سبک‌های هنری و سفارش کمیشن.'),
        ]);
    }

    /** داشبورد شخصی آرتیست */
    public function dashboard(): void
    {
        $this->requireRole('artist');
        $uid = $this->currentUserId();

        $artistModel = new ArtistProfile();
        $profile = $artistModel->findByUserId($uid);
        $portfolio = (new PortfolioItem())->forArtist($uid);

        require_once ROOT_PATH . '/app/models/Order.php';
        $orders = (new Order())->forArtist($uid);

        $this->view('artist/dashboard', [
            'profile'   => $profile,
            'portfolio' => $portfolio,
            'orders'    => $orders,
            'title'     => 'پنل آرتیست — ArtHub Persia',
        ]);
    }

    public function editProfile(): void
    {
        $this->requireRole('artist');
        $uid = $this->currentUserId();
        $artistModel = new ArtistProfile();
        $profile = $artistModel->findByUserId($uid);
        $allStyles = (new ArtStyle())->all('name ASC');
        $myStyleIds = array_column($artistModel->stylesFor($uid), 'id');

        $this->view('artist/edit_profile', [
            'profile' => $profile, 'allStyles' => $allStyles, 'myStyleIds' => $myStyleIds,
            'title' => 'ویرایش پروفایل — ArtHub Persia',
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireRole('artist');
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $artistModel = new ArtistProfile();

        $artistModel->update($uid, [
            'display_name'    => trim($this->input('display_name', '')),
            'headline'        => trim($this->input('headline', '')),
            'base_price'      => $this->input('base_price') !== '' ? $this->input('base_price') : null,
            'turnaround_days' => $this->input('turnaround_days') !== '' ? $this->input('turnaround_days') : null,
        ]);

        // به‌روزرسانی سبک‌های انتخابی
        $db = Database::getConnection();
        $db->prepare("DELETE FROM artist_styles WHERE artist_id = :id")->execute(['id' => $uid]);
        $styleIds = $_POST['styles'] ?? [];
        $stmt = $db->prepare("INSERT INTO artist_styles (artist_id, style_id) VALUES (:a, :s)");
        foreach ($styleIds as $sid) {
            $stmt->execute(['a' => $uid, 's' => (int)$sid]);
        }

        $this->flash('success', 'پروفایل با موفقیت به‌روزرسانی شد.');
        $this->redirect('/artist/dashboard');
    }

    public function updateCommissionStatus(): void
    {
        $this->requireRole('artist');
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $status = $this->input('commission_status');

        if (!in_array($status, ['open', 'limited', 'closed'], true)) {
            $this->flash('error', 'وضعیت نامعتبر است.');
            $this->redirect('/artist/dashboard');
        }

        (new ArtistProfile())->update($uid, [
            'commission_status' => $status,
            'commission_note'   => trim($this->input('commission_note', '')),
        ]);

        $this->flash('success', 'وضعیت کمیسیون به‌روزرسانی شد.');
        $this->redirect('/artist/dashboard');
    }

    public function addPortfolioForm(): void
    {
        $this->requireRole('artist');
        $styles = (new ArtStyle())->all('name ASC');
        $this->view('artist/add_portfolio', ['styles' => $styles, 'title' => 'افزودن نمونه‌کار']);
    }

    public function storePortfolio(): void
    {
        $this->requireRole('artist');
        $this->verifyCsrf();
        $uid = $this->currentUserId();

        $errors = [];
        $imagePath = null;

        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $tmpPath = $_FILES['image']['tmp_name'];

            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'فرمت تصویر مجاز نیست (jpg, png, webp).';
            } elseif ($_FILES['image']['size'] > 8 * 1024 * 1024) {
                $errors[] = 'حجم تصویر نباید بیشتر از ۸ مگابایت باشد.';
            } elseif (!is_uploaded_file($tmpPath) || @getimagesize($tmpPath) === false) {
                // getimagesize فقط روی فایل‌هایی که واقعاً تصویر معتبر هستن موفق می‌شه —
                // جلوی آپلود فایل‌های مخرب با پسوند جعلی (مثلاً shell.php.jpg) رو می‌گیره
                $errors[] = 'فایل انتخاب‌شده یک تصویر معتبر نیست.';
            } else {
                $dir = UPLOAD_PATH . '/portfolio';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $filename = 'p_' . $uid . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($tmpPath, $dir . '/' . $filename);
                $imagePath = UPLOAD_URL . '/portfolio/' . $filename;
            }
        } else {
            $errors[] = 'انتخاب تصویر الزامی است.';
        }

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $this->redirect('/artist/portfolio/add');
        }

        (new PortfolioItem())->insert([
            'artist_id'   => $uid,
            'title'       => trim($this->input('title', '')),
            'description' => trim($this->input('description', '')),
            'image_path'  => $imagePath,
            'style_id'    => $this->input('style_id') ?: null,
            'is_nsfw'     => $this->input('is_nsfw') ? 1 : 0,
        ]);

        $this->flash('success', 'نمونه‌کار اضافه شد.');
        $this->redirect('/artist/dashboard');
    }

    public function deletePortfolio(int $id): void
    {
        $this->requireRole('artist');
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $item = (new PortfolioItem())->find($id);
        if ($item && (int)$item['artist_id'] === $uid) {
            (new PortfolioItem())->delete($id);
            $this->flash('success', 'نمونه‌کار حذف شد.');
        }
        $this->redirect('/artist/dashboard');
    }
}
