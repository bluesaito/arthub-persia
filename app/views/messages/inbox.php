<section class="container" style="padding-top:44px; max-width:640px;">
  <h2 style="font-family:var(--font-display);">پیام‌ها</h2>
  <?php if (empty($threads)): ?>
    <p style="color:var(--text-muted)">هنوز مکالمه‌ای ندارید.</p>
  <?php else: ?>
    <?php foreach ($threads as $t): ?>
      <a href="<?= BASE_URL ?>/messages/<?= $t['other_id'] ?>" style="display:flex; justify-content:space-between; padding:16px; border-bottom:1px solid var(--border); color:var(--text);">
        <strong><?= htmlspecialchars($t['other_name']) ?></strong>
        <span style="color:var(--text-faint); font-size:13px;"><?= $t['last_message_at'] ? date('Y/m/d', strtotime($t['last_message_at'])) : '' ?></span>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
