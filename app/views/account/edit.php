<section class="container" style="max-width:480px; padding:48px 20px;">
  <h1 style="font-size:20px; margin-bottom:20px;">تنظیمات حساب</h1>

  <?php if (!empty($_SESSION['form_errors'])): ?>
    <div class="alert alert-error">
      <ul><?php foreach ($_SESSION['form_errors'] as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; unset($_SESSION['form_errors']); ?></ul>
    </div>
  <?php endif; ?>

  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; text-align:center;">
    <div style="width:110px; height:110px; border-radius:50%; background:var(--bg-elevated); margin:0 auto 18px; overflow:hidden; border:2px solid var(--accent);">
      <?php if (!empty($user['avatar_path'])): ?>
        <img src="<?= htmlspecialchars($user['avatar_path']) ?>" alt="" style="width:100%; height:100%; object-fit:cover;">
      <?php else: ?>
        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--text-faint); font-size:32px;">🖼️</div>
      <?php endif; ?>
    </div>

    <form method="post" action="<?= BASE_URL ?>/account/avatar" enctype="multipart/form-data">
      <?= $this->csrfField() ?>
      <div class="field">
        <input type="file" name="avatar" accept="image/*" required>
      </div>
      <p style="font-size:12px; color:var(--text-faint); margin:6px 0 16px;">jpg, png یا webp — حداکثر ۳ مگابایت</p>
      <button class="btn btn-primary btn-block" type="submit">آپلود عکس جدید</button>
    </form>
  </div>

  <p style="font-size:13px; color:var(--text-muted); margin-top:18px;">
    <?php if (($_SESSION['user_role'] ?? '') === 'artist'): ?>
      برای ویرایش بقیه‌ی اطلاعات پروفایل (سبک، قیمت، توضیحات) برو به <a href="<?= BASE_URL ?>/artist/profile/edit">ویرایش پروفایل آرتیست</a>.
    <?php endif; ?>
  </p>

  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; margin-top:20px;">
    <h2 style="font-size:16px; margin:0 0 16px;">نام و نام‌کاربری</h2>
    <form method="post" action="<?= BASE_URL ?>/account/profile">
      <?= $this->csrfField() ?>
      <div class="field"><label>نام کامل</label><input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required></div>
      <div class="field"><label>نام‌کاربری</label><input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required></div>
      <div class="field"><label>ایمیل</label><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
      <button class="btn btn-primary" type="submit">ذخیره</button>
    </form>
  </div>

  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; margin-top:20px;">
    <h2 style="font-size:16px; margin:0 0 16px;">تغییر رمز عبور</h2>
    <form method="post" action="<?= BASE_URL ?>/account/password">
      <?= $this->csrfField() ?>
      <div class="field"><label>رمز عبور فعلی</label><input type="password" name="current_password" required></div>
      <div class="field"><label>رمز عبور جدید</label><input type="password" name="new_password" required minlength="8"></div>
      <div class="field"><label>تکرار رمز عبور جدید</label><input type="password" name="new_password_confirm" required minlength="8"></div>
      <button class="btn btn-primary" type="submit">تغییر رمز</button>
    </form>
  </div>
</section>
