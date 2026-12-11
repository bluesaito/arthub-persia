<section class="container" style="padding-top:44px; max-width:700px;">
  <div class="section-head">
    <h2><?= htmlspecialchars($order['title']) ?></h2>
    <span class="status-badge status-open"><?= $statuses[$order['status']] ?? $order['status'] ?></span>
  </div>

  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; margin-bottom:24px;">
    <p style="color:var(--text-muted); white-space:pre-line;"><?= htmlspecialchars($order['description']) ?></p>
    <?php if (!empty($order['reference_note'])): ?><p style="color:var(--text-faint); font-size:13px;">رفرنس: <?= htmlspecialchars($order['reference_note']) ?></p><?php endif; ?>
    <p style="font-size:14px;">قیمت: <strong><?= number_format($order['price']) ?> <?= htmlspecialchars($order['currency']) ?></strong></p>
    <?php if ($order['deadline_at']): ?><p style="font-size:14px; color:var(--text-muted);">مهلت: <?= $order['deadline_at'] ?></p><?php endif; ?>

    <?php if (($order['payment_status'] ?? 'unpaid') === 'paid'): ?>
      <p style="font-size:14px; color:#4ade80;">✅ این سفارش پرداخت شده است.</p>
    <?php elseif (!$isArtist): ?>
      <form method="post" action="<?= BASE_URL ?>/order/<?= $order['id'] ?>/pay" style="margin-top:8px;">
        <?= $this->csrfField() ?>
        <button type="submit" class="btn btn-primary">پرداخت سفارش</button>
      </form>
      <?php if (ZARINPAL_SANDBOX): ?>
        <p style="font-size:12px; color:var(--text-faint); margin-top:6px;">درگاه پرداخت روی حالت آزمایشی (Sandbox) است — پول واقعی کم نمی‌شود.</p>
      <?php endif; ?>
    <?php else: ?>
      <p style="font-size:14px; color:var(--text-muted);">⏳ هنوز توسط مشتری پرداخت نشده.</p>
    <?php endif; ?>
  </div>

  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; margin-bottom:24px;">
    <h3 style="margin-top:0;">تغییر وضعیت</h3>
    <form action="<?= BASE_URL ?>/order/<?= $order['id'] ?>/status" method="post" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
      <?= $this->csrfField() ?>
      <div class="field" style="flex:1; min-width:180px; margin-bottom:0;">
        <select name="status">
          <?php foreach ($statuses as $val => $label): ?>
            <option value="<?= $val ?>" <?= $order['status']===$val?'selected':'' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="flex:2; min-width:200px; margin-bottom:0;">
        <input type="text" name="note" placeholder="یادداشت (اختیاری)">
      </div>
      <button class="btn btn-primary" type="submit">ثبت</button>
    </form>
  </div>

  <?php if (!$isArtist && $order['status'] === 'completed'): ?>
    <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px;">
      <h3 style="margin-top:0;">ثبت نظر و امتیاز</h3>
      <form action="<?= BASE_URL ?>/order/<?= $order['id'] ?>/review" method="post">
        <?= $this->csrfField() ?>
        <div class="field">
          <label>امتیاز</label>
          <select name="rating"><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> ستاره</option><?php endfor; ?></select>
        </div>
        <div class="field"><label>نظر شما</label><textarea name="comment" rows="3" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); color:var(--text); padding:12px; border-radius:var(--radius-sm); font-family:inherit;"></textarea></div>
        <button class="btn btn-primary" type="submit">ثبت نظر</button>
      </form>
    </div>
  <?php endif; ?>
</section>
