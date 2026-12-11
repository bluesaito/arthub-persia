<div class="auth-card">
  <h1>ورود به حساب</h1>
  <p class="sub">خوش برگشتید! اطلاعات حساب خود را وارد کنید.</p>

  <?php if (!empty($_SESSION['form_errors'])): ?>
    <div class="alert alert-error">
      <ul><?php foreach ($_SESSION['form_errors'] as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; unset($_SESSION['form_errors']); ?></ul>
    </div>
  <?php endif; ?>

  <form action="<?= BASE_URL ?>/login" method="post">
    <?= $this->csrfField() ?>
    <div class="field">
      <label>ایمیل یا نام‌کاربری</label>
      <input type="text" name="identifier" required autofocus>
    </div>
    <div class="field">
      <label>رمز عبور</label>
      <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">ورود</button>
  </form>

  <?php require ROOT_PATH . '/app/views/partials/social_login.php'; ?>

  <div class="auth-foot">حساب ندارید؟ <a href="<?= BASE_URL ?>/register">ثبت‌نام کنید</a></div>
</div>
