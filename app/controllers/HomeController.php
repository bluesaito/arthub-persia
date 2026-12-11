<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/ArtistProfile.php';
require_once ROOT_PATH . '/app/models/ArtStyle.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $artistModel = new ArtistProfile();
        $styleModel  = new ArtStyle();

        $this->view('home/index', [
            'featured' => $artistModel->featured(8),
            'styles'   => $styleModel->all('name ASC'),
            'title'    => 'ArtHub Persia — کمیشن هنری و بازار آرتیست‌های فارسی‌زبان',
            'description' => 'ArtHub Persia بازار کمیشن (سفارش کار اختصاصی) از آرتیست‌های فارسی‌زبان و ایرانی است. نمونه‌کارها را ببینید، سبک هنری مدنظرتان را پیدا کنید و مستقیم سفارش کمیشن ثبت کنید.',
        ]);
    }

    /** sitemap.xml پویا — شامل صفحه اصلی، جستجو و پروفایل عمومی هر آرتیست فعال */
    public function sitemap(): void
    {
        $artistModel = new ArtistProfile();
        $artists = $artistModel->all(); // لیست کامل آرتیست‌های دارای پروفایل عمومی

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $staticUrls = [BASE_URL . '/', BASE_URL . '/search'];
        foreach ($staticUrls as $url) {
            echo "  <url><loc>" . htmlspecialchars($url) . "</loc><changefreq>daily</changefreq></url>\n";
        }
        foreach ($artists as $a) {
            $uid = $a['user_id'] ?? $a['id'] ?? null;
            if (!$uid) continue;
            $url = BASE_URL . '/artist/' . $uid;
            echo "  <url><loc>" . htmlspecialchars($url) . "</loc><changefreq>weekly</changefreq></url>\n";
        }
        echo '</urlset>';
        exit;
    }

    public function guide(): void
    {
        $this->view('home/guide', [
            'title'       => 'راهنمای سایت — ArtHub Persia',
            'description' => 'با ArtHub Persia چطور کار کنیم؟ راهنمای کامل ثبت‌نام، سفارش کمیشن، پرداخت و ویژگی‌های سایت.',
        ]);
    }

    public function search(): void
    {
        $artistModel = new ArtistProfile();
        $styleModel  = new ArtStyle();

        $filters = array_filter([
            'style_id'          => $this->input('style_id'),
            'commission_status' => $this->input('commission_status'),
            'q'                 => $this->input('q'),
            'max_price'         => $this->input('max_price'),
        ], fn($v) => $v !== null && $v !== '');

        $this->view('home/search', [
            'results' => $artistModel->search($filters),
            'styles'  => $styleModel->all('name ASC'),
            'filters' => $filters,
            'title'   => 'جستجوی آرتیست برای کمیشن — ArtHub Persia',
            'description' => 'آرتیست‌های فارسی‌زبان و ایرانی را برای سفارش کمیشن بر اساس سبک هنری، وضعیت پذیرش سفارش و بازه قیمت فیلتر و پیدا کنید.',
        ]);
    }
}
