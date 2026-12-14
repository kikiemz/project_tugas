<?php
$menu = [
    ['dashboard','Dashboard','dashboard','/'],
    ['surat','Daftar Surat','mail','/surat'],
    ['disposisi','Disposisi','assignment_turned_in','/disposisi'],
];
if (can('rekap', $u)) $menu[] = ['rekap','Rekap Bulanan','bar_chart','/rekap'];
if (can('master', $u)) $menu[] = ['master','Data Master','database','/master'];
$navCls = fn($key) => ($aktif ?? '') === $key
    ? 'flex items-center gap-3 min-h-11 px-3.5 rounded bg-soft-teal text-on-soft-teal font-label'
    : 'flex items-center gap-3 min-h-11 px-3.5 rounded text-muted hover:bg-surface-subtle hover:text-on-surface transition-colors duration-state-change';
?>
<!DOCTYPE html><html lang="id"><head><?php require __DIR__ . '/head.php'; ?></head>
<body class="bg-surface text-on-surface font-body">
<div class="min-h-screen flex flex-col lg:flex-row">
  <aside class="hidden lg:flex lg:flex-col lg:w-60 lg:shrink-0 bg-card border-r border-border min-h-screen sticky top-0 h-screen">
    <div class="h-16 px-5 border-b border-border flex items-center gap-3">
      <div class="w-9 h-9 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>
      </div>
      <div class="min-w-0">
        <p class="font-label text-title-md leading-tight">Arsip Surat</p>
        <p class="text-body-sm text-muted leading-tight">SMKN 1 Garut</p>
      </div>
    </div>
    <nav aria-label="Navigasi utama" class="flex-1 p-3 flex flex-col gap-1">
      <?php foreach ($menu as [$key,$label,$icon,$href]): ?>
      <a href="<?= e(url($href)) ?>" class="<?= $navCls($key) ?> <?= $key==='disposisi' ? 'justify-between' : '' ?>">
        <span class="flex items-center gap-3"><span class="material-symbols-outlined text-title-lg" aria-hidden="true"><?= $icon ?></span><?= $label ?></span>
        <?php if ($key === 'disposisi' && ($badgeDisposisi ?? 0) > 0): ?>
        <span class="inline-flex items-center justify-center min-w-6 h-5 px-1.5 rounded-full bg-primary text-on-primary text-label-md tabular-nums"><?= (int)$badgeDisposisi ?></span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </nav>
    <div class="p-3 border-t border-border">
      <a href="<?= e(url('/akun')) ?>" class="<?= $navCls('akun') ?>"><span class="material-symbols-outlined text-title-lg">person</span>Akun Saya</a>
      <form method="post" action="<?= e(url('/logout')) ?>"><?= csrf_field() ?>
        <button class="w-full flex items-center gap-3 min-h-11 px-3.5 rounded text-muted hover:bg-surface-subtle hover:text-on-surface text-left">
          <span class="material-symbols-outlined text-title-lg">logout</span>Keluar
        </button>
      </form>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="bg-card border-b border-border px-4 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="flex items-center gap-3 min-w-0">
        <button type="button" id="btn-menu" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded text-on-surface hover:bg-surface-subtle">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
        </button>
        <h1 class="font-headline text-headline-md truncate"><?= e($judul) ?></h1>
      </div>
      <a href="<?= e(url('/akun')) ?>" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full bg-surface border border-border shrink-0">
        <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-md"><?= e(inisial($u['nama_lengkap'])) ?></div>
        <div class="hidden sm:flex flex-col leading-tight">
          <span class="text-label-lg font-label"><?= e($u['nama_lengkap']) ?></span>
          <span class="text-label-md text-muted"><?= e(LABEL_ROLE[$u['nama_role']] ?? $u['nama_role']) ?></span>
        </div>
      </a>
    </header>

    <div id="menu-mobile" class="hidden lg:hidden bg-card border-b border-border p-3 flex-col gap-1">
      <?php foreach ($menu as [$key,$label,$icon,$href]): ?>
      <a href="<?= e(url($href)) ?>" class="<?= $navCls($key) ?>"><span class="material-symbols-outlined text-title-lg"><?= $icon ?></span><?= $label ?></a>
      <?php endforeach; ?>
      <form method="post" action="<?= e(url('/logout')) ?>"><?= csrf_field() ?>
        <button class="w-full flex items-center gap-3 min-h-11 px-3.5 rounded text-muted text-left"><span class="material-symbols-outlined text-title-lg">logout</span>Keluar</button>
      </form>
    </div>

    <main class="flex-1 p-4 lg:p-8 pb-24 lg:pb-8 flex flex-col gap-6 max-w-7xl w-full mx-auto">
      <?php foreach (flashes() as [$type,$msg]): ?>
        <?php if ($type === 'sukses'): ?>
        <div class="flex items-start gap-3 bg-status-selesai-bg text-status-selesai-text border border-border rounded-md p-4" role="status">
          <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.6-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4-7 7Z"/></svg><p class="text-body-md flex-1"><?= e($msg) ?></p>
          <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup"><span class="material-symbols-outlined">close</span></button>
        </div>
        <?php else: ?>
        <div class="flex items-start gap-3 bg-error-container text-on-error-container border border-border rounded-md p-4" role="alert">
          <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/></svg><p class="text-body-md flex-1"><?= e($msg) ?></p>
          <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup"><span class="material-symbols-outlined">close</span></button>
        </div>
        <?php endif; ?>
      <?php endforeach; ?>
      <?= $konten ?>
    </main>
  </div>
</div>

<?php if (can('catat_surat', $u)): ?>
<a href="<?= e(url('/surat/baru')) ?>" aria-label="Catat surat baru" class="fab lg:hidden fixed bottom-20 right-4 z-40 w-14 h-14 rounded-full bg-primary text-on-primary shadow-lg flex items-center justify-center">
  <span class="material-symbols-outlined text-headline-lg">add</span>
</a>
<?php endif; ?>

<nav class="bottom-nav lg:hidden fixed bottom-0 inset-x-0 z-40 bg-card border-t border-border grid grid-cols-4" aria-label="Navigasi bawah">
  <?php $bawah = [['dashboard','Beranda','home','/'],['surat','Surat','mail','/surat'],['disposisi','Disposisi','assignment_turned_in','/disposisi'],['akun','Akun','person','/akun']]; ?>
  <?php foreach ($bawah as [$key,$label,$icon,$href]): ?>
  <a href="<?= e(url($href)) ?>" class="relative flex flex-col items-center justify-center gap-0.5 min-h-14 py-1.5 text-label-md <?= ($aktif??'')===$key ? 'text-primary font-label' : 'text-muted' ?>">
    <span class="material-symbols-outlined text-title-lg"><?= $icon ?></span><?= $label ?>
    <?php if ($key==='disposisi' && ($badgeDisposisi ?? 0) > 0): ?><span class="absolute top-1 right-[22%] min-w-5 h-5 px-1 rounded-full bg-primary text-on-primary text-label-sm flex items-center justify-center tabular-nums"><?= (int)$badgeDisposisi ?></span><?php endif; ?>
  </a>
  <?php endforeach; ?>
</nav>
<script>
document.getElementById('btn-menu')?.addEventListener('click',()=>{const m=document.getElementById('menu-mobile');m.classList.toggle('hidden');m.classList.toggle('flex');});
</script>
</body></html>
