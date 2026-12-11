<section class="container" style="padding-top:44px; max-width:560px;">
  <h2 style="font-family:var(--font-display);">افزودن نمونه‌کار</h2>
  <?php if (!empty($_SESSION['form_errors'])): ?>
    <div class="alert alert-error"><ul><?php foreach ($_SESSION['form_errors'] as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; unset($_SESSION['form_errors']); ?></ul></div>
  <?php endif; ?>
  <form action="<?= BASE_URL ?>/artist/portfolio/add" method="post" enctype="multipart/form-data" style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px; margin-top:20px;">
    <?= $this->csrfField() ?>
    <div class="field"><label>عنوان اثر</label><input type="text" name="title" required></div>
    <div class="field"><label>توضیح کوتاه</label><input type="text" name="description"></div>
    <div class="field">
      <label>سبک</label>
      <select name="style_id">
        <option value="">بدون سبک</option>
        <?php foreach ($styles as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label>تصویر</label><input type="file" name="image" accept="image/*" required></div>
    <div class="field" style="display:flex; align-items:center; gap:8px;">
      <input type="checkbox" name="is_nsfw" id="is_nsfw" value="1" style="width:auto;">
      <label for="is_nsfw" style="margin:0;">این تصویر محتوای حساس/بزرگ‌سالان (+۱۸) دارد</label>
    </div>
    <p style="font-size:12px; color:var(--text-faint); margin-top:-8px;">در این حالت، تصویر برای بازدیدکننده‌ها به‌صورت تار نمایش داده می‌شود و فقط با کلیک باز می‌شود.</p>
    <button class="btn btn-primary" type="submit">افزودن</button>
  </form>
</section>
