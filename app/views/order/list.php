<section class="container" style="padding-top:44px;">
  <h2 style="font-family:var(--font-display);">سفارش‌های من</h2>
  <?php if (empty($orders)): ?>
    <p style="color:var(--text-muted)">هنوز سفارشی ثبت نشده است.</p>
  <?php else: ?>
    <table style="width:100%; border-collapse:collapse; font-size:14px; margin-top:20px;">
      <thead><tr style="color:var(--text-muted); text-align:right; border-bottom:1px solid var(--border);">
        <th style="padding:10px 0;">عنوان</th><th><?= isset($orders[0]['artist_name']) ? 'آرتیست' : 'مشتری' ?></th><th>وضعیت</th><th>قیمت</th><th></th>
      </tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:10px 0;"><?= htmlspecialchars($o['title']) ?></td>
          <td><?= htmlspecialchars($o['artist_name'] ?? $o['client_name'] ?? '') ?></td>
          <td><span class="status-badge status-open"><?= $statuses[$o['status']] ?? $o['status'] ?></span></td>
          <td><?= number_format($o['price']) ?> <?= htmlspecialchars($o['currency']) ?></td>
          <td><a href="<?= BASE_URL ?>/order/<?= $o['id'] ?>" style="color:var(--accent);">مشاهده</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
