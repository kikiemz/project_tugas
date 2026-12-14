<!DOCTYPE html><html lang="id"><head><?php require __DIR__ . '/head.php'; ?></head>
<body class="bg-surface text-on-surface font-body">
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
  <header class="lg:col-span-5 bg-primary text-on-primary px-6 py-10 lg:p-12 flex flex-col justify-between gap-8">
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded bg-on-primary/15 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">inventory_2</span>
      </div>
      <div><p class="text-label-md uppercase tracking-wide text-soft-teal">Portal Administrasi</p>
      <p class="font-label text-title-lg">SMK Negeri 1 Garut</p></div>
    </div>
    <div class="flex flex-col gap-4 max-w-lg">
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg">Sistem Informasi Arsip Surat</h1>
      <p class="text-body-md text-soft-teal">Pencatatan surat masuk dan keluar, disposisi pimpinan, notifikasi otomatis, serta pencarian arsip digital terpadu.</p>
    </div>
    <div class="hidden lg:flex flex-col gap-3 pt-6 border-t border-on-primary/20">
      <div class="flex items-center gap-3 text-body-sm text-soft-teal">
        <span class="material-symbols-outlined text-title-md">verified_user</span>
        Akses terintegrasi untuk Tata Usaha, Humas, Kepala Sekolah, dan Guru
      </div>
      <p class="text-body-sm text-soft-teal">Jl. Cimanuk No. 309A, Kabupaten Garut</p>
    </div>
  </header>
  <main class="lg:col-span-7 flex items-center justify-center p-6 lg:p-12 bg-surface">
    <div class="w-full max-w-md bg-card border border-border rounded-md p-6 lg:p-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1.5">
        <h2 class="font-headline text-headline-lg">Masuk ke Arsip Surat</h2>
        <p class="text-body-md text-muted">Gunakan akun pegawai SMK Negeri 1 Garut Anda.</p>
      </div>
      <?php foreach (flashes() as [$type,$msg]): ?>
      <div class="flex items-start gap-3 bg-error-container text-on-error-container rounded-md p-4" role="alert">
        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/></svg><p class="text-body-md"><?= e($msg) ?></p>
      </div>
      <?php endforeach; ?>
      <form method="post" action="<?= e(url('/login')) ?>" class="flex flex-col gap-5">
        <?= csrf_field() ?>
        <label class="flex flex-col gap-1.5">
          <span class="text-label-lg font-label">Username</span>
          <input type="text" name="username" required placeholder="Contoh: siti.tu" value="<?= e(old('username')) ?>" autocomplete="username" class="w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="text-label-lg font-label">Password</span>
          <div class="relative flex items-center">
            <input id="password-input" type="password" name="password" required autocomplete="current-password" class="w-full min-h-11 pl-3.5 pr-12 py-2.5 rounded bg-card border border-border-strong text-body-md placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            <button type="button" aria-label="Tampilkan atau sembunyikan password" onclick="const i=document.getElementById('password-input');i.type=i.type==='password'?'text':'password';" class="absolute right-1 w-10 h-10 inline-flex items-center justify-center rounded text-muted hover:text-on-surface">
              <span class="material-symbols-outlined text-title-lg">visibility</span>
            </button>
          </div>
        </label>
        <button type="submit" class="w-full inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover transition-colors duration-state-change">Masuk</button>
      </form>
      <div class="pt-4 border-t border-border flex items-center gap-2.5 text-body-sm text-muted">
        <span class="material-symbols-outlined text-title-md text-primary shrink-0">help</span>
        <p>Lupa password? Hubungi admin TU.</p>
      </div>
      <p class="lg:hidden text-body-sm text-muted text-center">Jl. Cimanuk No. 309A, Kabupaten Garut</p>
    </div>
  </main>
</div>
</body></html>
