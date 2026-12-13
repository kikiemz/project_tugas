<?php $inputCls='w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:outline-none'; ?>
<section class="max-w-2xl w-full mx-auto flex flex-col gap-4">
  <div class="bg-card border border-border rounded-md p-5 lg:p-8 flex flex-col gap-5">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-headline-md"><?= e(inisial($u['nama_lengkap'])) ?></div>
      <div><h2 class="font-headline text-headline-md"><?= e($u['nama_lengkap']) ?></h2>
      <p class="text-body-sm text-muted"><?= e(LABEL_ROLE[$u['nama_role']] ?? $u['nama_role']) ?><?= $u['nama_unit'] ? ' • '.e($u['nama_unit']) : '' ?> • @<?= e($u['username']) ?></p></div>
    </div>
    <form method="post" action="<?= e(url('/akun')) ?>" class="flex flex-col gap-4">
      <?= csrf_field() ?>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Email</span>
        <input type="email" name="email" value="<?= e($u['email']) ?>" class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">No. WhatsApp</span>
        <input name="no_wa" value="<?= e($u['no_wa']) ?>" class="<?= $inputCls ?>"></label>
      <div class="border-t border-border pt-4 flex flex-col gap-4">
        <p class="font-label text-title-md">Ubah Password</p>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Password Saat Ini</span>
          <input type="password" name="password_lama" autocomplete="current-password" class="<?= $inputCls ?>"></label>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Password Baru</span>
          <input type="password" name="password_baru" minlength="6" autocomplete="new-password" class="<?= $inputCls ?>"></label>
      </div>
      <div class="flex justify-end"><button class="min-h-11 px-6 rounded bg-primary text-on-primary font-label">Simpan</button></div>
    </form>
    <form method="post" action="<?= e(url('/logout')) ?>" class="border-t border-border pt-4"><?= csrf_field() ?>
      <button class="w-full min-h-11 inline-flex items-center justify-center gap-2 rounded border border-border-strong font-label">
        <span class="material-symbols-outlined text-title-lg">logout</span>Keluar</button>
    </form>
  </div>
</section>
