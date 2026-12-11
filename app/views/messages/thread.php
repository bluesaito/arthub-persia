<section class="container" style="padding-top:44px; max-width:640px;">
  <h2 style="font-family:var(--font-display);">گفتگو با <?= htmlspecialchars($otherUser['full_name'] ?? '') ?></h2>
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; height:400px; overflow-y:auto; display:flex; flex-direction:column; gap:10px; margin-bottom:16px;">
    <?php foreach ($messages as $m): ?>
      <?php $mine = $m['sender_id'] == ($_SESSION['user_id'] ?? 0); ?>
      <div style="align-self:<?= $mine ? 'flex-start':'flex-end' ?>; max-width:75%; background:<?= $mine ? 'var(--bg-elevated)' : 'rgba(216,168,78,0.15)' ?>; padding:10px 14px; border-radius:12px;">
        <?php if (!empty($m['attachment_path'])): ?>
          <img src="<?= htmlspecialchars($m['attachment_path']) ?>" alt="پیش‌نمایش" style="max-width:220px; border-radius:8px; display:block; margin-bottom:6px;">
        <?php endif; ?>
        <?php if (!empty($m['body'])): ?><div style="font-size:14px;"><?= htmlspecialchars($m['body']) ?></div><?php endif; ?>
        <div style="font-size:11px; color:var(--text-faint); margin-top:4px;"><?= date('H:i', strtotime($m['created_at'])) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if (!empty($_SESSION['form_errors'])): ?>
    <div class="alert alert-error"><?php foreach ($_SESSION['form_errors'] as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; unset($_SESSION['form_errors']); ?></div>
  <?php endif; ?>
  <form action="<?= BASE_URL ?>/messages/<?= $otherUserId ?>" method="post" enctype="multipart/form-data" style="display:flex; gap:10px; align-items:center;">
    <?= $this->csrfField() ?>
    <label style="cursor:pointer; font-size:20px;" title="افزودن تصویر">
      📎<input type="file" name="attachment" accept="image/*" style="display:none;">
    </label>
    <input type="text" name="body" placeholder="پیام خود را بنویسید..." style="flex:1; background:var(--bg-elevated); border:1px solid var(--border); color:var(--text); padding:12px; border-radius:var(--radius-sm);">
    <button class="btn btn-primary" type="submit">ارسال</button>
  </form>
  <p style="font-size:11px; color:var(--text-faint); margin-top:8px;">🔒 تصاویر ارسالی در گفتگو به‌صورت پیش‌نمایش با واترمارک نمایش داده می‌شن؛ فایل نهایی و تمیز فقط بعد از تکمیل سفارش تحویل داده می‌شه.</p>
</section>
