<section class="container" style="padding-top:40px;">
  <form action="<?= BASE_URL ?>/search" method="get" class="search-panel">
    <input type="text" name="q" placeholder="نام آرتیست یا کلمه کلیدی..." value="<?= htmlspecialchars($filters['q'] ?? '') ?>">
    <select name="style_id">
      <option value="">همه سبک‌ها</option>
      <?php foreach ($styles as $s): ?>
        <option value="<?= $s['id'] ?>" <?= ($filters['style_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="commission_status">
      <option value="">هر وضعیت کمیسیون</option>
      <?php foreach (['open'=>'باز برای سفارش','limited'=>'محدود','closed'=>'بسته'] as $val=>$label): ?>
        <option value="<?= $val ?>" <?= ($filters['commission_status'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="max_price" placeholder="حداکثر قیمت" value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>" style="max-width:140px;">
    <button type="submit" class="btn btn-primary">جستجو</button>
  </form>
</section>

<section class="section container">
  <div class="section-head">
    <h2><?= count($results) ?> آرتیست پیدا شد</h2>
  </div>

  <?php if (empty($results)): ?>
    <p style="color:var(--text-muted)">نتیجه‌ای با این فیلترها یافت نشد. فیلترها را تغییر دهید.</p>
  <?php else: ?>
    <div class="artist-grid">
      <?php foreach ($results as $a): ?>
        <a href="<?= BASE_URL ?>/artist/<?= $a['user_id'] ?>" class="artist-card">
          <div class="cover">
            <div class="avatar-wrap">
              <?php if (!empty($a['avatar_path'])): ?><img src="<?= htmlspecialchars($a['avatar_path']) ?>" alt=""><?php endif; ?>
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
