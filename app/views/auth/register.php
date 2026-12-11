<?php $old = $_SESSION['old_input'] ?? []; unset($_SESSION['old_input']); ?>
<div class="auth-card">
  <h1>ساخت حساب کاربری</h1>
  <p class="sub">به ArtHub Persia بپیوندید — به‌عنوان مشتری یا آرتیست.</p>

  <?php if (!empty($_SESSION['form_errors'])): ?>
    <div class="alert alert-error">
      <ul><?php foreach ($_SESSION['form_errors'] as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; unset($_SESSION['form_errors']); ?></ul>
    </div>
  <?php endif; ?>

  <form action="<?= BASE_URL ?>/register" method="post">
    <?= $this->csrfField() ?>

    <div class="role-toggle">
      <label>
        <input type="radio" name="role" value="client" <?= ($old['role'] ?? 'client') === 'client' ? 'checked' : '' ?>>
        <span>مشتری هستم</span>
      </label>
      <label>
        <input type="radio" name="role" value="artist" <?= ($old['role'] ?? '') === 'artist' ? 'checked' : '' ?>>
        <span>آرتیست هستم</span>
      </label>
    </div>

    <div class="field">
      <label>نام کامل</label>
      <input type="text" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" required>
    </div>
    <div class="field">
      <label>نام‌کاربری (انگلیسی)</label>
      <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" pattern="[a-zA-Z0-9_]{3,30}" required>
    </div>
    <div class="field">
      <label>ایمیل</label>
      <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
    </div>
    <div class="field">
      <label>رمز عبور</label>
      <input type="password" name="password" minlength="8" required>
    </div>
    <div class="field">
      <label>تکرار رمز عبور</label>
      <input type="password" name="password_confirm" minlength="8" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">ثبت‌نام</button>
  </form>


  <div class="auth-foot">قبلاً ثبت‌نام کرده‌اید؟ <a href="<?= BASE_URL ?>/login">وارد شوید</a></div>
</div>
