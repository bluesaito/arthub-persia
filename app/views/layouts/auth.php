<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<script>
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
<title><?= htmlspecialchars($title ?? 'ArtHub Persia') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div style="width:100%; max-width:420px;">
    <a href="<?= BASE_URL ?>/" class="brand" style="justify-content:center; margin-bottom:24px; display:flex;">
      <span class="mark">ه</span> ArtHub <span style="color:var(--accent)">Persia</span>
    </a>
    <?= $content ?>
  </div>
</div>

<!-- صفحات ورود/ثبت‌نام هیچ‌وقت صفحه‌ی اصلی نیستند، پس هیچ دکمه‌ی تمی اینجا نیست؛
     تمی که قبلاً از صفحه‌ی اصلی انتخاب شده همینجا هم (از localStorage، توسط
     اسکریپت بالای <head>) بدون تغییر اعمال می‌شود -->
<script src="<?= BASE_URL ?>/assets/js/theme.js"></script>
</body>
</html>
