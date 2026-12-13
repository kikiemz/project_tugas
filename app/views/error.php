<section class="flex flex-col items-center gap-3 py-16 text-center">
  <span class="material-symbols-outlined text-display-lg text-muted">error</span>
  <h2 class="font-headline text-headline-lg"><?= e($judul ?? 'Terjadi Kesalahan') ?></h2>
  <p class="text-body-md text-muted"><?= e($pesan ?? '') ?></p>
  <a href="<?= e(url('/')) ?>" class="min-h-11 px-5 inline-flex items-center rounded bg-primary text-on-primary font-label">Kembali ke Dashboard</a>
</section>
