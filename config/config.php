<?php
/**
 * تنظیمات مرکزی ArtHub Persia
 * قبل از اجرا مقادیر زیر را با اطلاعات سرور خودتان جایگزین کنید.
 */

// ---- دیتابیس ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'arthub_persia');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- آدرس پایه سایت (بدون اسلش انتهایی) ----
define('BASE_URL', 'http://localhost/arthub_persia/public');

// ---- مسیرهای آپلود ----
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

// ---- امنیت ----
define('APP_ENV', 'development'); // development | production
define('SESSION_NAME', 'arthub_session');
define('PASSWORD_MIN_LENGTH', 8);

// ---- بنر نسخه‌ی نمایشی (دمو) ----
// وقتی true باشه، بالای همه‌ی صفحات یه نوار کوچیک نشون داده می‌شه.
// موقع publish نهایی روی دامنه‌ی واقعی، این رو false کن.
define('DEMO_MODE', false);

// ---- درگاه پرداخت زرین‌پال (ZarinPal) ----
// ⚠️ فعلاً روی حالت Sandbox (تست) است — هیچ پول واقعی جابه‌جا نمی‌شود.
// وقتی کد پذیرندگی (Merchant ID) واقعی را از زرین‌پال گرفتی:
//   ۱) مقدار زیر را با همان کد جایگزین کن
//   ۲) ZARINPAL_SANDBOX را false کن
define('ZARINPAL_MERCHANT_ID', '00000000-0000-0000-0000-000000000000');
define('ZARINPAL_SANDBOX', true);
define('ZARINPAL_CALLBACK_URL', BASE_URL . '/payment/callback');

// ---- ورود با اکانت (OAuth) ----
// ⚠️ هرکدوم رو که می‌خوای فعال بشه، باید مقدار CLIENT_ID/SECRET (یا توکن) رو
// از پنل توسعه‌دهندگان همون سرویس بگیری و اینجا جایگزین کنی. تا وقتی خالیه،
// دکمه‌ی مربوطه برای کاربر پیام «هنوز فعال نشده» نشون می‌ده و خطا نمی‌ده.
define('OAUTH_CALLBACK_BASE', BASE_URL . '/auth');

define('GOOGLE_CLIENT_ID', getenv('ARTHUB_GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('ARTHUB_GOOGLE_CLIENT_SECRET') ?: '');

define('X_CLIENT_ID', getenv('ARTHUB_X_CLIENT_ID') ?: '');
define('X_CLIENT_SECRET', getenv('ARTHUB_X_CLIENT_SECRET') ?: '');

// ورود اینستاگرام از مسیر رسمی OAuth متا انجام می‌شود.
define('INSTAGRAM_CLIENT_ID', getenv('ARTHUB_INSTAGRAM_CLIENT_ID') ?: '');
define('INSTAGRAM_CLIENT_SECRET', getenv('ARTHUB_INSTAGRAM_CLIENT_SECRET') ?: '');

// تلگرام: از @BotFather یه ربات بساز، یوزرنیمش (بدون @) و توکنش رو اینجا بذار
define('TELEGRAM_BOT_USERNAME', '');
define('TELEGRAM_BOT_TOKEN', '');

// ---- نمایش خطاها فقط در محیط توسعه ----
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// ---- شروع سشن با تنظیمات امن ----
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => APP_ENV === 'production', // روی هاست واقعی با HTTPS باید true باشد
    ]);
    session_start();
}

date_default_timezone_set('Asia/Tehran');
