<section class="container" style="padding-top:44px;">
  <h2 style="font-family:var(--font-display);">مدیریت سفارش‌ها</h2>
  <table style="width:100%; border-collapse:collapse; font-size:14px; margin-top:20px;">
    <thead><tr style="color:var(--text-muted); text-align:right; border-bottom:1px solid var(--border);">
      <th style="padding:10px 0;">عنوان</th><th>مشتری</th><th>آرتیست</th><th>وضعیت</th><th>عملیات</th>
    </tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr style="border-bottom:1px solid var(--border);">
        <td style="padding:10px 0;"><?= htmlspecialchars($o['title']) ?></td>
        <td><?= htmlspecialchars($o['client_name']) ?></td>
        <td><?= htmlspecialchars($o['artist_name']) ?></td>
        <td><span class="status-badge status-open"><?= $statuses[$o['status']] ?? $o['status'] ?></span></td>
        <td>
          <form action="<?= BASE_URL ?>/admin/orders/<?= $o['id'] ?>/status" method="post" style="display:flex; gap:6px;">
            <?= $this->csrfField() ?>
            <select name="status" style="background:var(--bg-elevated); border:1px solid var(--border); color:var(--text); border-radius:6px; font-size:12px;">
              <?php foreach ($statuses as $val=>$label): ?><option value="<?= $val ?>" <?= $o['status']===$val?'selected':'' ?>><?= $label ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-ghost" type="submit">اعمال</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
