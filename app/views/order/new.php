<section class="container" style="padding-top:44px; max-width:560px;">
  <h2 style="font-family:var(--font-display);">ثبت سفارش برای <?= htmlspecialchars($user['full_name']) ?></h2>
  <form action="<?= BASE_URL ?>/order/new/<?= $user['id'] ?>" method="post" style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px; margin-top:20px;">
    <?= $this->csrfField() ?>
    <div class="field"><label>عنوان سفارش</label><input type="text" name="title" required></div>
    <div class="field"><label>توضیحات کامل</label><textarea name="description" rows="5" required style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); color:var(--text); padding:12px; border-radius:var(--radius-sm); font-family:inherit;"></textarea></div>
    <div class="field"><label>لینک رفرنس (اختیاری)</label><input type="text" name="reference_note"></div>
    <div class="field"><label>بودجه پیشنهادی</label><input type="number" name="price" value="<?= htmlspecialchars($artist['base_price'] ?? '') ?>" required></div>
    <div class="field"><label>مهلت مدنظر (اختیاری)</label><input type="date" name="deadline_at"></div>
    <button class="btn btn-primary btn-block" type="submit">ارسال سفارش</button>
  </form>
</section>
