<section class="container" style="padding-top:44px;">
  <div class="section-head">
    <h2>پنل آرتیست</h2>
    <a href="<?= BASE_URL ?>/artist/profile/edit" class="btn btn-ghost btn-sm">ویرایش پروفایل</a>
  </div>

  <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:36px;">
    <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:22px;">
      <h3 style="margin-top:0;">وضعیت کمیسیون</h3>
      <form action="<?= BASE_URL ?>/artist/commission-status" method="post">
        <?= $this->csrfField() ?>
        <div class="field">
          <select name="commission_status">
            <?php foreach (['open'=>'باز برای سفارش','limited'=>'محدود','closed'=>'بسته'] as $val=>$label): ?>
              <option value="<?= $val ?>" <?= $profile['commission_status']===$val?'selected':'' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <input type="text" name="commission_note" placeholder="توضیح کوتاه (مثلاً: ۲ اسلات باقی‌مانده)" value="<?= htmlspecialchars($profile['commission_note'] ?? '') ?>">
        </div>
        <button class="btn btn-primary btn-sm" type="submit">ذخیره</button>
      </form>
    </div>
    <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:22px;">
      <h3 style="margin-top:0;">آمار</h3>
      <p style="color:var(--text-muted); font-size:14px;">امتیاز: ★ <?= number_format($profile['rating_avg'],1) ?> (<?= $profile['rating_count'] ?> نظر)</p>
      <p style="color:var(--text-muted); font-size:14px;">تعداد سفارش‌ها: <?= count($orders) ?></p>
    </div>
  </div>

  <div class="section-head">
    <h2>نمونه‌کارهای من</h2>
    <a href="<?= BASE_URL ?>/artist/portfolio/add" class="btn btn-primary btn-sm">+ افزودن نمونه‌کار</a>
  </div>
  <div style="display:grid; grid-template-columns:repeat(5,1fr); gap:14px; margin-bottom:44px;">
    <?php foreach ($portfolio as $p): ?>
      <div style="border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--border); background:var(--surface); position:relative;">
        <img src="<?= htmlspecialchars($p['image_path']) ?>" style="width:100%; aspect-ratio:1; object-fit:cover;">
        <form action="<?= BASE_URL ?>/artist/portfolio/<?= $p['id'] ?>/delete" method="post" style="position:absolute; top:6px; left:6px;">
          <?= $this->csrfField() ?>
          <button class="btn btn-sm" style="background:rgba(20,18,27,0.8); color:var(--danger); padding:4px 8px;" onclick="return confirm('حذف شود؟')">حذف</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="section-head"><h2>سفارش‌های اخیر</h2></div>
  <?php if (empty($orders)): ?>
    <p style="color:var(--text-muted)">هنوز سفارشی دریافت نکرده‌اید.</p>
  <?php else: ?>
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
      <thead><tr style="color:var(--text-muted); text-align:right; border-bottom:1px solid var(--border);">
        <th style="padding:10px 0;">عنوان</th><th>مشتری</th><th>وضعیت</th><th>تاریخ</th><th></th>
      </tr></thead>
      <tbody>
      <?php foreach (array_slice($orders,0,10) as $o): ?>
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:10px 0;"><?= htmlspecialchars($o['title']) ?></td>
          <td><?= htmlspecialchars($o['client_name']) ?></td>
          <td><span class="status-badge status-open"><?= Order::STATUSES[$o['status']] ?? $o['status'] ?></span></td>
          <td style="color:var(--text-muted);"><?= date('Y/m/d', strtotime($o['created_at'])) ?></td>
          <td><a href="<?= BASE_URL ?>/order/<?= $o['id'] ?>" style="color:var(--accent);">مشاهده</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
