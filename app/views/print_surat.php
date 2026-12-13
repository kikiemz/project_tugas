<!DOCTYPE html><html lang="id"><head><?php require __DIR__.'/head.php'; ?>
<style>@page{size:A4;margin:15mm}body{background:#fff}</style></head>
<body class="text-on-surface font-body p-8 max-w-3xl mx-auto">
<div class="text-center border-b-2 border-on-surface pb-4 mb-6">
  <p class="text-body-sm">Pemerintah Daerah Provinsi Jawa Barat • Dinas Pendidikan</p>
  <p class="font-display text-headline-lg">SMK NEGERI 1 GARUT</p>
  <p class="text-body-sm">Jl. Cimanuk No. 309A, Garut 44151</p>
</div>
<h1 class="font-headline text-headline-md mb-1">Lembar Arsip Surat</h1>
<p class="text-body-sm text-muted mb-6 tabular-nums"><?= e($surat['no_agenda']) ?> • <?= e(LABEL_STATUS[$surat['status_surat']]) ?></p>
<dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-body-md">
  <div><dt class="text-label-md text-muted">Perihal</dt><dd class="font-label"><?= e($surat['perihal']) ?></dd></div>
  <div><dt class="text-label-md text-muted">Jenis / Sifat</dt><dd>Surat <?= $surat['jenis_surat']==='masuk'?'Masuk':'Keluar' ?> / <?= e(LABEL_SIFAT[$surat['sifat_surat']]) ?></dd></div>
  <div><dt class="text-label-md text-muted">No. Surat</dt><dd><?= e($surat['no_surat'] ?: '-') ?></dd></div>
  <div><dt class="text-label-md text-muted">Kategori</dt><dd><?= e($surat['nama_kategori'] ?? '-') ?></dd></div>
  <div><dt class="text-label-md text-muted">Asal Surat</dt><dd><?= e($surat['asal_surat'] ?: '-') ?></dd></div>
  <div><dt class="text-label-md text-muted">Unit Tujuan</dt><dd><?= e($surat['nama_unit'] ?: ($surat['tujuan_surat'] ?: '-')) ?></dd></div>
  <div><dt class="text-label-md text-muted">Tgl Surat / Terima</dt><dd><?= e(tgl_id($surat['tgl_surat'],false)) ?> / <?= e(tgl_id($surat['tgl_terima'],false)) ?></dd></div>
  <div><dt class="text-label-md text-muted">Dicatat Oleh</dt><dd><?= e($surat['nama_penginput']) ?></dd></div>
</dl>
<?php if($disposisiList): ?>
<h2 class="font-headline text-title-lg mt-8 mb-3">Disposisi</h2>
<table class="w-full text-body-sm border-collapse">
<thead><tr class="border-b-2 border-on-surface text-left"><th class="py-2 pr-3">Pemberi</th><th class="py-2 pr-3">Penerima</th><th class="py-2 pr-3">Instruksi</th><th class="py-2 pr-3">Batas Waktu</th><th class="py-2">Status</th></tr></thead>
<tbody><?php foreach($disposisiList as $d): ?>
<tr class="border-b border-border"><td class="py-2 pr-3"><?= e($d['nama_pemberi']) ?></td><td class="py-2 pr-3"><?= e($d['nama_penerima']) ?></td>
<td class="py-2 pr-3"><?= e(LABEL_INSTRUKSI[$d['instruksi']] ?? $d['instruksi']) ?><?= $d['catatan'] ? ' — '.e($d['catatan']) : '' ?></td>
<td class="py-2 pr-3"><?= e(tgl_id($d['batas_waktu'])) ?></td><td class="py-2"><?= e(LABEL_TINDAK[$d['status_tindak_lanjut']]) ?></td></tr>
<?php endforeach; ?></tbody></table>
<?php endif; ?>
<script>window.addEventListener('load',()=>window.print());</script>
</body></html>
