<section class="container" style="padding-top:44px; max-width:640px;">
  <h2 style="font-family:var(--font-display);">ویرایش پروفایل</h2>
  <form action="<?= BASE_URL ?>/artist/profile/edit" method="post" style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px; margin-top:20px;">
    <?= $this->csrfField() ?>
    <div class="field">
      <label>نام نمایشی</label>
      <input type="text" name="display_name" value="<?= htmlspecialchars($profile['display_name'] ?? '') ?>">
    </div>
    <div class="field">
      <label>عنوان کوتاه (headline)</label>
      <input type="text" name="headline" value="<?= htmlspecialchars($profile['headline'] ?? '') ?>" placeholder="مثال: طراح کانسپت کاراکتر">
    </div>
    <div class="field">
      <label>قیمت پایه</label>
      <input type="number" name="base_price" value="<?= htmlspecialchars($profile['base_price'] ?? '') ?>">
    </div>
    <div class="field">
      <label>زمان تحویل تقریبی (روز)</label>
      <input type="number" name="turnaround_days" value="<?= htmlspecialchars($profile['turnaround_days'] ?? '') ?>">
    </div>
    <div class="field">
      <label>سبک‌های هنری</label>
      <div style="display:flex; flex-wrap:wrap; gap:8px;">
        <?php foreach ($allStyles as $s): ?>
          <label style="display:flex; align-items:center; gap:6px; font-size:13px; border:1px solid var(--border); padding:6px 10px; border-radius:999px;">
            <input type="checkbox" name="styles[]" value="<?= $s['id'] ?>" <?= in_array($s['id'],$myStyleIds)?'checked':'' ?>>
            <?= htmlspecialchars($s['name']) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">ذخیره تغییرات</button>
  </form>
</section>
