<section class="hero">
  <div class="container">
    <div style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap:50px; align-items:center;">
      <div>
        <span class="hero-eyebrow">بازار کمیشن آرتیست‌های فارسی‌زبان و ایرانی</span>
        <h1>سفارش <em>کمیشن هنری</em> از آرتیست‌های واقعی، با شفافیت کامل در هر مرحله</h1>
        <p class="lead">از طراحی کاراکتر تا نقاشی دیجیتال؛ نمونه‌کارهای آرتیست‌های فارسی‌زبان را ببینید، بر اساس سبک جستجو کنید و سفارش کمیشن خود را با پیگیری وضعیت زنده ثبت کنید.</p>
        <div class="hero-actions">
          <a href="<?= BASE_URL ?>/search" class="btn btn-primary">پیدا کردن آرتیست</a>
          <a href="<?= BASE_URL ?>/register" class="btn btn-ghost">آرتیست هستم، می‌خواهم بپیوندم</a>
        </div>
      </div>
      <div class="hero-mosaic" aria-hidden="true">
        <div class="mosaic-item a" style="background:linear-gradient(160deg,#8E6FC4,#4B3A73)"></div>
        <div class="mosaic-item b" style="background:linear-gradient(160deg,#D8A84E,#8A6626)"></div>
        <div class="mosaic-item c" style="background:linear-gradient(200deg,#6FCF97,#2E6B49)"></div>
        <div class="mosaic-item d" style="background:linear-gradient(200deg,#E2685C,#7A2C25)"></div>
        <div class="mosaic-item e" style="background:linear-gradient(160deg,#4B3A73,#8E6FC4)"></div>
        <div class="mosaic-item f" style="background:linear-gradient(160deg,#8A6626,#D8A84E)"></div>
      </div>
    </div>
  </div>
</section>

<section class="container">
  <form action="<?= BASE_URL ?>/search" method="get" class="search-panel">
    <input type="text" name="q" placeholder="نام آرتیست یا کلمه کلیدی...">
    <select name="style_id">
      <option value="">همه سبک‌ها</option>
      <?php foreach ($styles as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="commission_status">
      <option value="">هر وضعیت کمیسیون</option>
      <option value="open">باز برای سفارش</option>
      <option value="limited">محدود</option>
      <option value="closed">بسته</option>
    </select>
    <button type="submit" class="btn btn-primary">جستجو</button>
  </form>
</section>

<section class="section container">
  <div class="section-head">
    <div>
      <div class="section-label">منتخب</div>
      <h2>آرتیست‌های برگزیده</h2>
    </div>
    <a href="<?= BASE_URL ?>/search" class="see-all">مشاهده همه ←</a>
  </div>

  <?php if (empty($featured)): ?>
    <p style="color:var(--text-muted)">هنوز آرتیستی ثبت نشده. اولین نفر باشید که می‌پیوندد!</p>
  <?php else: ?>
    <div class="artist-grid">
      <?php foreach ($featured as $a): ?>
        <a href="<?= BASE_URL ?>/artist/<?= $a['user_id'] ?>" class="artist-card">
          <div class="cover">
            <div class="avatar-wrap">
              <?php if (!empty($a['avatar_path'])): ?>
                <img src="<?= htmlspecialchars($a['avatar_path']) ?>" alt="">
              <?php endif; ?>
            </div>
          </div>
          <div class="body">
            <h3><?= htmlspecialchars($a['display_name'] ?: $a['full_name']) ?></h3>
            <div class="headline"><?= htmlspecialchars($a['headline'] ?? '') ?></div>
            <div class="meta-row">
              <span class="rating">★ <?= number_format($a['rating_avg'], 1) ?> (<?= $a['rating_count'] ?>)</span>
              <span class="status-badge status-<?= $a['commission_status'] ?>">
                <?= ['open' => 'باز', 'limited' => 'محدود', 'closed' => 'بسته'][$a['commission_status']] ?>
              </span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>


