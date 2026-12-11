<section class="container" style="padding-top:44px;">
  <h2 style="font-family:var(--font-display);">مدیریت کاربران</h2>
  <table style="width:100%; border-collapse:collapse; font-size:14px; margin-top:20px;">
    <thead><tr style="color:var(--text-muted); text-align:right; border-bottom:1px solid var(--border);">
      <th style="padding:10px 0;">نام</th><th>ایمیل</th><th>نقش</th><th>وضعیت</th><th>عملیات</th>
    </tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
      <tr style="border-bottom:1px solid var(--border);">
        <td style="padding:10px 0;"><?= htmlspecialchars($u['full_name']) ?></td>
        <td style="color:var(--text-muted);"><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td><span class="status-badge status-<?= $u['status']==='active'?'open':'closed' ?>"><?= htmlspecialchars($u['status']) ?></span></td>
        <td>
          <form action="<?= BASE_URL ?>/admin/users/<?= $u['id'] ?>/status" method="post" style="display:flex; gap:6px;">
            <?= $this->csrfField() ?>
            <select name="status" style="background:var(--bg-elevated); border:1px solid var(--border); color:var(--text); border-radius:6px; font-size:12px;">
              <?php foreach (['active','suspended','pending'] as $s): ?>
                <option value="<?= $s ?>" <?= $u['status']===$s?'selected':'' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-ghost" type="submit">اعمال</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
