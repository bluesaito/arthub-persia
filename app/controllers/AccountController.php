<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/User.php';

/**
 * تنظیمات حساب کاربری — مشترک بین مشتری و آرتیست
 * (ویرایش‌های تخصصی‌تر آرتیست مثل سبک/قیمت همچنان در ArtistController است)
 */
class AccountController extends Controller
{
    public function edit(): void
    {
        $this->requireAuth();
        $user = (new User())->find($this->currentUserId());
        $this->view('account/edit', [
            'user'  => $user,
            'title' => 'تنظیمات حساب — ArtHub Persia',
        ]);
    }

    public function updateAvatar(): void
    {        $this->requireAuth();
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $errors = [];

        if (empty($_FILES['avatar']['name'])) {
            $errors[] = 'یک تصویر انتخاب کن.';
        } else {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext     = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            $tmpPath = $_FILES['avatar']['tmp_name'];

            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'فرمت تصویر مجاز نیست (jpg, png, webp).';
            } elseif ($_FILES['avatar']['size'] > 3 * 1024 * 1024) {
                $errors[] = 'حجم تصویر نباید بیشتر از ۳ مگابایت باشد.';
            } elseif (!is_uploaded_file($tmpPath) || @getimagesize($tmpPath) === false) {
                $errors[] = 'فایل انتخاب‌شده یک تصویر معتبر نیست.';
            } else {
                $dir = UPLOAD_PATH . '/avatars';
                if (!is_dir($dir)) mkdir($dir, 0755, true);

                // عکس قبلی رو (اگه بود) پاک کن تا فایل اضافه روی سرور جمع نشه
                $old = (new User())->find($uid)['avatar_path'] ?? null;
                if ($old) {
                    $oldFile = UPLOAD_PATH . '/avatars/' . basename($old);
                    if (is_file($oldFile)) @unlink($oldFile);
                }

                $filename = 'a_' . $uid . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($tmpPath, $dir . '/' . $filename);
                (new User())->update($uid, ['avatar_path' => UPLOAD_URL . '/avatars/' . $filename]);
                $this->flash('success', 'عکس پروفایل به‌روزرسانی شد.');
                $this->redirect('/account');
            }
        }

        $_SESSION['form_errors'] = $errors;
        $this->redirect('/account');
    }

    /** تغییر نام کامل و نام‌کاربری */
    public function updateProfile(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $userModel = new User();

        $fullName = trim($this->input('full_name', ''));
        $username = trim($this->input('username', ''));
        $email    = trim($this->input('email', ''));
        $errors = [];

        if (mb_strlen($fullName) < 3) {
            $errors[] = 'نام کامل باید حداقل ۳ حرف باشد.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل معتبر نیست.';
        } else {
            $existingEmail = $userModel->findByEmail($email);
            if ($existingEmail && (int) $existingEmail['id'] !== $uid) {
                $errors[] = 'این ایمیل قبلاً استفاده شده است.';
            }
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'نام‌کاربری فقط می‌تواند شامل حروف انگلیسی، عدد و _ باشد (۳ تا ۳۰ کاراکتر).';
        } else {
            $existing = $userModel->findByUsername($username);
            if ($existing && (int) $existing['id'] !== $uid) {
                $errors[] = 'این نام‌کاربری قبلاً گرفته شده است.';
            }
        }

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $this->redirect('/account');
        }

        $userModel->update($uid, ['full_name' => $fullName, 'username' => $username, 'email' => $email]);
        $_SESSION['user_name'] = $fullName;
        $this->flash('success', 'نام و نام‌کاربری به‌روزرسانی شد.');
        $this->redirect('/account');
    }

    /** تغییر رمز عبور — با تأیید رمز فعلی */
    public function updatePassword(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $userModel = new User();
        $user = $userModel->find($uid);

        $current  = $this->input('current_password', '');
        $new      = $this->input('new_password', '');
        $newAgain = $this->input('new_password_confirm', '');
        $errors = [];

        if (!$userModel->verifyPassword($current, $user['password_hash'])) {
            $errors[] = 'رمز عبور فعلی صحیح نیست.';
        }
        if (strlen($new) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'رمز جدید باید حداقل ' . PASSWORD_MIN_LENGTH . ' کاراکتر باشد.';
        }
        if ($new !== $newAgain) {
            $errors[] = 'تکرار رمز جدید مطابقت ندارد.';
        }

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $this->redirect('/account');
        }

        $userModel->update($uid, ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        session_regenerate_id(true); // چون اعتبار نشست حساس (رمز) عوض شد
        $this->flash('success', 'رمز عبور با موفقیت تغییر کرد.');
        $this->redirect('/account');
    }
}
