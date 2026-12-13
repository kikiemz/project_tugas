<?php
$inputCls = 'min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none';
$tabCls = fn($t) => $tab === $t
  ? 'px-4 min-h-11 inline-flex items-center rounded-full bg-primary text-on-primary font-label text-label-lg'
  : 'px-4 min-h-11 inline-flex items-center rounded-full bg-card border border-border text-muted hover:bg-surface-subtle font-label text-label-lg';
?>
<section class="flex flex-col gap-4">
  <form method="get" action="<?= e(url('/surat')) ?>" class="flex flex-col gap-3">
    <div class="flex flex-col lg:flex-row gap-3 lg:items-center">
      <label class="relative flex-1">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted">search</span>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari no. agenda, no. surat, perihal, asal/tujuan…" class="<?= $inputCls ?> w-full pl-11">
      </label>
      <select name="jenis" class="<?= $inputCls ?>" onchange="this.form.submit()">
        <option value="">Semua Jenis</option>
        <option value="masuk" <?= $jenis==='masuk'?'selected':'' ?>>Surat Masuk</option>
        <option value="keluar" <?= $jenis==='keluar'?'selected':'' ?>>Surat Keluar</option>
      </select>
      <select name="status" class="<?= $inputCls ?>" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <?php foreach (LABEL_STATUS as $k=>$v): ?><option value="<?= $k ?>" <?= $status===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
      </select>
      <select name="kategori" class="<?= $inputCls ?>" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        <?php foreach ($kategoriList as $k): ?><option value="<?= (int)$k['id_kategori'] ?>" <?= (string)$kategori===(string)$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
      </select>
      <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover">Cari</button>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <?php foreach (['semua'=>'Semua','masuk'=>'Masuk','keluar'=>'Keluar','belum'=>'Belum selesai'] as $t=>$label): ?>
      <a href="<?= e(url('/surat?tab='.$t.($q?'&q='.urlencode($q):''))) ?>" class="<?= $tabCls($t) ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <span class="flex-1"></span>
      <a href="<?= e(url('/surat/export?'.http_build_query(array_filter(['q'=>$q,'jenis'=>$jenis,'status'=>$status,'kategori'=>$kategori,'tab'=>$tab])))) ?>" class="inline-flex items-center gap-2 min-h-11 px-4 rounded bg-card border border-border-strong font-label hover:bg-surface-subtle">
        <span class="material-symbols-outlined text-title-lg">download</span>Export
      </a>
      <?php if (can('catat_surat', $u)): ?>
      <a href="<?= e(url('/surat/baru')) ?>" class="hidden sm:inline-flex items-center gap-2 min-h-11 px-5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover">
        <span class="material-symbols-outlined text-title-lg">add</span>Catat Surat
      </a>
      <?php endif; ?>
    </div>
  </form>

  <div class="bg-card border border-border rounded-md p-5 lg:p-6 flex flex-col gap-4">
    <?php if (!$suratList): ?>
    <div class="flex flex-col items-center gap-2 py-12 text-center">
      <span class="material-symbols-outlined text-display-lg text-muted">search_off</span>
      <p class="font-label text-title-md">Tidak ada surat ditemukan</p>
      <p class="text-body-sm text-muted">Coba ubah kata kunci pencarian atau atur ulang filter tanggal dan status surat.</p>
      <a href="<?= e(url('/surat')) ?>" class="mt-2 min-h-11 px-5 inline-flex items-center rounded bg-primary text-on-primary font-label">Reset Filter</a>
    </div>
    <?php else: ?>
    <div class="hidden lg:block overflow-x-auto">
      <table class="w-full text-body-md">
        <thead><tr class="text-left text-label-md text-muted border-b border-border">
          <th class="py-2.5 pr-4 font-label">No. Agenda</th><th class="py-2.5 pr-4 font-label">Tgl Terima</th>
          <th class="py-2.5 pr-4 font-label">Jenis</th><th class="py-2.5 pr-4 font-label">Asal / Tujuan</th>
          <th class="py-2.5 pr-4 font-label">Perihal</th><th class="py-2.5 pr-4 font-label">Status</th><th class="py-2.5 font-label">Aksi</th>
        </tr></thead>
        <tbody>
        <?php foreach ($suratList as $s): ?>
          <tr class="border-b border-border last:border-0 hover:bg-surface">
            <td class="py-3 pr-4 tabular-nums whitespace-nowrap font-label"><?= e($s['no_agenda']) ?></td>
            <td class="py-3 pr-4 whitespace-nowrap"><?= e(tgl_id($s['tgl_terima'] ?: $s['tgl_agenda'])) ?></td>
            <td class="py-3 pr-4"><?= $s['jenis_surat']==='masuk' ? 'Masuk' : 'Keluar' ?></td>
            <td class="py-3 pr-4 text-muted"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?></td>
            <td class="py-3 pr-4"><?= e($s['perihal']) ?></td>
            <td class="py-3 pr-4"><?= badge_status($s['status_surat']) ?></td>
            <td class="py-3"><a href="<?= e(url('/surat/'.$s['id_surat'])) ?>" aria-label="Lihat detail" class="inline-flex w-11 h-11 items-center justify-center rounded text-primary hover:bg-soft-teal"><span class="material-symbols-outlined">visibility</span></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="lg:hidden flex flex-col divide-y divide-border">
      <?php foreach ($suratList as $s): ?>
      <a href="<?= e(url('/surat/'.$s['id_surat'])) ?>" class="py-3 flex flex-col gap-1">
        <span class="flex items-center justify-between gap-2"><span class="text-label-md tabular-nums text-muted"><?= e($s['no_agenda']) ?></span><?= badge_status($s['status_surat']) ?></span>
        <span class="font-label text-title-md"><?= e($s['perihal']) ?></span>
        <span class="text-body-sm text-muted"><?= $s['jenis_surat']==='masuk'?'Masuk':'Keluar' ?> • <?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?> • <?= e(tgl_id($s['tgl_terima'] ?: $s['tgl_agenda'])) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
      <p class="text-body-sm text-muted">Menampilkan <?= $total ? (($halaman-1)*$perHalaman+1) : 0 ?>–<?= min($total, $halaman*$perHalaman) ?> dari <?= (int)$total ?> surat</p>
      <div class="flex gap-2">
        <?php if ($halaman > 1): ?><a class="min-h-11 px-4 inline-flex items-center rounded border border-border-strong font-label" href="<?= e(url('/surat?'.http_build_query(array_merge($_GET,['halaman'=>$halaman-1])))) ?>">Sebelumnya</a><?php endif; ?>
        <?php if ($halaman * $perHalaman < $total): ?><a class="min-h-11 px-4 inline-flex items-center rounded border border-border-strong font-label" href="<?= e(url('/surat?'.http_build_query(array_merge($_GET,['halaman'=>$halaman+1])))) ?>">Berikutnya</a><?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
