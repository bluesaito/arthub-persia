<section class="container" style="padding-top:48px;">
  <div style="display:grid; grid-template-columns:280px 1fr; gap:36px;">
    <aside>
      <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; text-align:center;">
        <div style="width:96px;height:96px;border-radius:50%;background:var(--bg-elevated);margin:0 auto 16px;overflow:hidden;">
          <?php if (!empty($user['avatar_path'])): ?><img src="<?= htmlspecialchars($user['avatar_path']) ?>" alt=""><?php endif; ?>
        </div>
        <h1 style="font-size:20px; font-family:var(--font-display); margin:0 0 4px;"><?= htmlspecialchars($profile['display_name'] ?: $user['full_name']) ?></h1>
        <p style="color:var(--text-muted); font-size:13px; margin:0 0 14px;"><?= htmlspecialchars($profile['headline'] ?? '') ?></p>
        <span class="status-badge status-<?= $profile['commission_status'] ?>">
          <?= ['open'=>'باز برای سفارش','limited'=>'کمیسیون محدود','closed'=>'بسته'][$profile['commission_status']] ?>
        </span>
        <?php if (!empty($profile['commission_note'])): ?>
          <p style="font-size:13px; color:var(--text-muted); margin-top:10px;"><?= htmlspecialchars($profile['commission_note']) ?></p>
        <?php endif; ?>
        <div style="margin:18px 0; font-size:14px;">★ <?= number_format($profile['rating_avg'],1) ?> از ۵ (<?= $profile['rating_count'] ?> نظر)</div>
        <?php if ($profile['base_price']): ?>
          <div style="font-size:14px; color:var(--text-muted); margin-bottom:16px;">شروع قیمت: <?= number_format($profile['base_price']) ?> <?= htmlspecialchars($profile['currency']) ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_role']==='client' && $profile['commission_status']!=='closed'): ?>
          <a href="<?= BASE_URL ?>/order/new/<?= $user['id'] ?>" class="btn btn-primary btn-block">ثبت سفارش</a>
        <?php endif; ?>
        <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] != $user['id']): ?>
          <a href="<?= BASE_URL ?>/messages/<?= $user['id'] ?>" class="btn btn-ghost btn-block" style="margin-top:8px;">ارسال پیام</a>
        <?php endif; ?>

        <?php if ($styles): ?>
          <div style="margin-top:18px; display:flex; flex-wrap:wrap; gap:6px; justify-content:center;">
            <?php foreach ($styles as $s): ?>
              <span style="font-size:12px; padding:4px 10px; border:1px solid var(--border); border-radius:999px; color:var(--text-muted);"><?= htmlspecialchars($s['name']) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </aside>

    <div>
      <h2 style="font-family:var(--font-display); margin-bottom:20px;">نمونه‌کارها</h2>
      <?php if (empty($portfolio)): ?>
        <p style="color:var(--text-muted)">هنوز نمونه‌کاری اضافه نشده است.</p>
      <?php else: ?>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px;">
          <?php foreach ($portfolio as $p): $isNsfw = !empty($p['is_nsfw']); ?>
            <div class="portfolio-card <?= $isNsfw ? 'is-sensitive' : '' ?>" style="border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--border); background:var(--surface); position:relative;">
              <img src="<?= htmlspecialchars($p['image_path']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="portfolio-img" style="width:100%; aspect-ratio:1; object-fit:cover; <?= $isNsfw ? 'filter:blur(24px); transition:filter .2s ease;' : '' ?>">
              <?php if ($isNsfw): ?>
                <div class="sensitive-overlay" onclick="this.parentElement.classList.add('revealed'); this.parentElement.querySelector('.portfolio-img').style.filter='none'; this.style.display='none';"
                     style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px; background:rgba(0,0,0,.45); cursor:pointer; text-align:center; padding:10px;">
                  <span style="font-size:22px;">🔞</span>
                  <span style="font-size:12px; color:#fff;">محتوای حساس — برای مشاهده کلیک کنید</span>
                </div>
              <?php endif; ?>
              <div style="padding:10px 12px; font-size:13px;"><?= htmlspecialchars($p['title']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h2 style="font-family:var(--font-display); margin:36px 0 20px;">نظرات مشتریان</h2>
      <?php if (empty($reviews)): ?>
        <p style="color:var(--text-muted)">هنوز نظری ثبت نشده است.</p>
      <?php else: ?>
        <?php foreach ($reviews as $r): ?>
          <div style="border-bottom:1px solid var(--border); padding:16px 0;">
            <div style="display:flex; justify-content:space-between;">
              <strong><?= htmlspecialchars($r['client_name']) ?></strong>
              <span class="rating">★ <?= $r['rating'] ?>/۵</span>
            </div>
            <p style="color:var(--text-muted); font-size:14px; margin:6px 0 0;"><?= htmlspecialchars($r['comment']) ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
