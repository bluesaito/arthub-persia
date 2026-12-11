<section class="container" style="padding-top:44px;">
  <h2 style="font-family:var(--font-display);">پنل ادمین</h2>
  <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin:24px 0;">
    <?php foreach ([['کاربران','users'],['آرتیست‌ها','artists'],['سفارش‌ها','orders'],['در انتظار','pending']] as [$label,$key]): ?>
      <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:22px; text-align:center;">
        <div style="font-size:30px; font-family:var(--font-display); font-weight:800; color:var(--accent);"><?= $stats[$key] ?></div>
        <div style="color:var(--text-muted); font-size:13px; margin-top:6px;"><?= $label ?></div>
      </div>
    <?php endforeach; ?>
  </div>
  <div style="display:flex; gap:14px;">
    <a href="<?= BASE_URL ?>/admin/users" class="btn btn-ghost">مدیریت کاربران</a>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-ghost">مدیریت سفارش‌ها</a>
  </div>
</section>
