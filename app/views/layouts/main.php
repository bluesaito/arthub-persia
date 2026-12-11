<?php
// ---- SEO defaults: هر ویو می‌تواند $title و $description و $canonical اختصاصی بفرستد ----
$metaTitle       = $title ?? 'ArtHub Persia — بازار حرفه‌ای آرتیست‌های فارسی‌زبان';
$metaDescription = $description ?? 'ArtHub Persia بازار سفارش کار اختصاصی (کمیشن) از آرتیست‌های فارسی‌زبان است. نمونه‌کار آرتیست‌ها را ببینید، سفارش ثبت کنید و پیشرفت کار را دنبال کنید.';
$metaCanonical   = $canonical ?? (BASE_URL . $_SERVER['REQUEST_URI']);
$metaImage       = $ogImage ?? (BASE_URL . '/assets/img/og-cover.jpg');

// ---- تشخیص صفحه‌ی اصلی: دکمه‌ی حالت شب/روز فقط همین‌جا نمایش داده می‌شود ----
$__ahpPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$__ahpBase = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
if ($__ahpBase !== '' && str_starts_with($__ahpPath, $__ahpBase)) {
    $__ahpPath = substr($__ahpPath, strlen($__ahpBase));
}
$__ahpPath = '/' . trim($__ahpPath, '/');
$isHomePage = ($__ahpPath === '/');
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<script>
// جلوگیری از پرش رنگ صفحه هنگام لود: تم و رنگ ذخیره‌شده‌ی کاربر را قبل از رندر اعمال می‌کند
(function(){
  try {
    var t = localStorage.getItem('ahp_theme');
    if (t === 'light' || t === 'dark') document.documentElement.setAttribute('data-theme', t);
    var a = JSON.parse(localStorage.getItem('ahp_accent') || 'null');
    if (a && a.accent) {
      var s = document.documentElement.style;
      s.setProperty('--accent', a.accent);
      s.setProperty('--accent-dim', a.dim);
      s.setProperty('--accent-ink', a.ink);
    }
  } catch (e) {}
})();
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($metaTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
<link rel="canonical" href="<?= htmlspecialchars($metaCanonical) ?>">
<meta name="robots" content="index, follow">
<!-- Open Graph / نمایش لینک در شبکه‌های اجتماعی و پیام‌رسان‌ها -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
<meta property="og:url" content="<?= htmlspecialchars($metaCanonical) ?>">
<meta property="og:locale" content="fa_IR">
<meta property="og:site_name" content="ArtHub Persia">
<meta name="twitter:card" content="summary">
<!-- PWA -->
<link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
<link rel="icon" href="<?= BASE_URL ?>/favicon.ico">
<link rel="apple-touch-icon" href="<?= BASE_URL ?>/assets/img/icons/apple-touch-icon.png">
<meta name="theme-color" content="#14121B">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="ArtHub Persia">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<?php if (defined('DEMO_MODE') && DEMO_MODE): ?>
<div style="background:#fbbf24; color:#111; text-align:center; font-size:13px; padding:6px 12px;">
  🧪 این نسخه‌ی نمایشی (دمو) ArtHub Persia است — صرفاً برای مشاهده‌ی نحوه‌ی کار سایت
</div>
<?php endif; ?>

<header class="site-header">
  <div class="inner">
    <a href="<?= BASE_URL ?>/" class="brand">
      <span class="mark">ه</span>
      ArtHub <span style="color:var(--accent)">Persia</span>
    </a>

    <input type="checkbox" id="nav-toggle" class="nav-toggle-checkbox">
    <label for="nav-toggle" class="nav-toggle-btn" aria-label="باز کردن منو">
      <span></span><span></span><span></span>
    </label>

    <nav class="nav-links">
      <a href="<?= BASE_URL ?>/">🏠 خانه</a>
      <a href="<?= BASE_URL ?>/guide">راهنمای سایت</a>
      <a href="<?= BASE_URL ?>/search">جستجوی آرتیست</a>
      <a href="<?= BASE_URL ?>/#how">چگونه کار می‌کند</a>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <?php if ($_SESSION['user_role'] === 'artist'): ?>
          <a href="<?= BASE_URL ?>/artist/dashboard">پنل من</a>
        <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
          <a href="<?= BASE_URL ?>/admin">پنل ادمین</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/orders">سفارش‌های من</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/messages">پیام‌ها</a>
        <a href="<?= BASE_URL ?>/account">تنظیمات حساب</a>
      <?php endif; ?>
      <div class="nav-links-mobile-actions">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <a href="<?= BASE_URL ?>/logout" class="btn btn-ghost btn-sm btn-block">خروج</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/login" class="btn btn-ghost btn-sm btn-block">ورود</a>
          <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm btn-block">ثبت‌نام</a>
        <?php endif; ?>
      </div>
    </nav>

    <div class="nav-actions">
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="<?= BASE_URL ?>/account" style="color:var(--text-muted); font-size:14px; text-decoration:none;">سلام، <?= htmlspecialchars($_SESSION['user_name']) ?></a>
        <a href="<?= BASE_URL ?>/logout" class="btn btn-ghost btn-sm">خروج</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/login" class="btn btn-ghost btn-sm">ورود</a>
        <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm">ثبت‌نام</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<?php if ($isHomePage): ?>
<!-- ابزارک شناور تنظیم ظاهر سایت (حالت روشن/تاریک + رنگ دلخواه) فقط در صفحه‌ی
     اصلی نمایش داده می‌شود؛ در بقیه‌ی صفحات همون تمی که قبلاً انتخاب شده
     (از localStorage) بدون تغییر و بدون دکمه اعمال می‌مونه -->
<div class="theme-fab">
  <button type="button" class="theme-fab-btn" id="theme-mode-btn" aria-label="تغییر حالت روشن/تاریک" title="حالت روشن/تاریک">
    <span id="theme-mode-icon">🌙</span>
  </button>
  <button type="button" class="theme-fab-btn" id="theme-color-btn" aria-label="انتخاب رنگ تم سایت" title="رنگ تم سایت">🎨</button>
</div>
<div class="theme-popover-backdrop" id="theme-popover-backdrop" hidden></div>
<div class="theme-popover" id="theme-popover" hidden role="dialog" aria-label="انتخاب رنگ تم سایت">
  <p class="theme-popover-title">رنگ تم سایت</p>
  <div class="accent-swatches">
    <button type="button" class="swatch" data-color="#D8A84E" style="background:#D8A84E" title="طلایی (پیش‌فرض)"></button>
    <button type="button" class="swatch" data-color="#8E6FC4" style="background:#8E6FC4" title="بنفش"></button>
    <button type="button" class="swatch" data-color="#4F91E8" style="background:#4F91E8" title="آبی"></button>
    <button type="button" class="swatch" data-color="#4FB8B0" style="background:#4FB8B0" title="فیروزه‌ای"></button>
    <button type="button" class="swatch" data-color="#E2685C" style="background:#E2685C" title="قرمز"></button>
    <button type="button" class="swatch" data-color="#6FCF97" style="background:#6FCF97" title="سبز"></button>
  </div>
  <label class="accent-custom">
    رنگ دلخواه
    <input type="color" id="accent-custom-input" value="#D8A84E">
  </label>
  <button type="button" class="accent-reset" id="accent-reset-btn">بازگشت به رنگ پیش‌فرض</button>
</div>
<?php endif; ?>

<?php if (!empty($_SESSION['flash'])): ?>
  <div class="container" style="padding-top:20px;">
    <?php foreach ($_SESSION['flash'] as $type => $msg): ?>
      <div class="alert alert-<?= $type === 'error' ? 'error' : 'success' ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endforeach; unset($_SESSION['flash']); ?>
  </div>
<?php endif; ?>

<main><?= $content ?></main>

<footer class="site-footer">
  <div class="container inner">
    <span>© <?= date('Y') ?> ArtHub Persia — بازار حرفه‌ای آرتیست‌های فارسی‌زبان</span>
    <span>پشتیبانی تلگرام: <a href="https://t.me/bunnymund" target="_blank" rel="noopener" style="color:var(--accent);">@bunnymund</a></span>
  </div>
  <div class="container inner" style="padding-top:0; flex-direction:column; align-items:center; gap:10px;">
    <span style="font-size:13px; color:var(--text-muted);">ما را در شبکه‌های اجتماعی دنبال کنید</span>
    <div style="display:flex; gap:16px;">
      <a href="https://x.com/Saito1386" target="_blank" rel="noopener" aria-label="X" style="color:var(--text-muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2H22l-7.4 8.5L23.3 22H16.6l-5.2-6.8L5.4 22H2.3l7.9-9L1.7 2h6.9l4.7 6.2L18.9 2Zm-1.2 18h1.7L7.4 4H5.6l12.1 16Z"/></svg>
      </a>
      <a href="https://www.instagram.com/lshadow_15l?stkn=MWJqOWtqd2dvMGgxbA==" target="_blank" rel="noopener" aria-label="Instagram" style="color:var(--text-muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
      </a>
      <a href="https://t.me/bluesaito" target="_blank" rel="noopener" aria-label="Telegram" style="color:var(--text-muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 4.4 2.9 11.7c-1.2.5-1.2 1.2-.2 1.5l4.9 1.5 1.9 5.8c.2.6.4.8.8.8.5 0 .7-.2 1-.5l2.4-2.3 4.8 3.6c.9.5 1.5.2 1.7-.8L23.9 5.5c.3-1.2-.5-1.7-1.5-1.3Z"/></svg>
      </a>
      <a href="https://rubika.ir/page/Bluesaito" target="_blank" rel="noopener" aria-label="Rubika" style="color:var(--text-muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M9 9h4a2.5 2.5 0 0 1 0 5H9V9Zm0 5 4.5 5"/></svg>
      </a>
    </div>
  </div>
</footer>

<script src="<?= BASE_URL ?>/assets/js/theme.js"></script>
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('<?= BASE_URL ?>/service-worker.js').catch(() => {});
  });
}
</script>

</body>
</html>
