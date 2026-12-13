<!DOCTYPE html><html lang="id"><head><?php require __DIR__.'/head.php'; ?>
<style>@page{size:A4;margin:15mm}body{background:#fff}</style></head>
<body class="text-on-surface font-body p-8 max-w-4xl mx-auto">
<div class="text-center border-b-2 border-on-surface pb-4 mb-6">
  <p class="text-body-sm">Pemerintah Daerah Provinsi Jawa Barat • Dinas Pendidikan</p>
  <p class="font-display text-headline-lg">SMK NEGERI 1 GARUT</p>
  <p class="text-body-sm">Jl. Cimanuk No. 309A, Garut 44151 • Laporan Rekapitulasi Surat <?= e(BULAN_ID[$bulan]) ?> <?= (int)$tahun ?></p>
</div>
<div class="grid grid-cols-4 gap-4 mb-6 text-center">
  <?php foreach([['Total Masuk',$totalMasuk],['Total Keluar',$totalKeluar],['Selesai',$totalSelesai],['Belum Selesai',$totalBelum]] as [$l,$a]): ?>
  <div class="border border-border-strong rounded-md p-3"><p class="text-label-md"><?= $l ?></p><p class="font-display text-headline-lg tabular-nums"><?= (int)$a ?></p></div>
  <?php endforeach; ?>
</div>
<table class="w-full text-body-sm border-collapse">
  <thead><tr class="border-b-2 border-on-surface text-left">
    <th class="py-2 pr-3">No. Agenda</th><th class="py-2 pr-3">Tgl</th><th class="py-2 pr-3">Asal / Tujuan</th><th class="py-2 pr-3">Perihal</th><th class="py-2">Status</th></tr></thead>
  <tbody>
  <?php foreach($suratList as $s): ?>
    <tr class="border-b border-border">
      <td class="py-2 pr-3 tabular-nums whitespace-nowrap"><?= e($s['no_agenda']) ?></td>
      <td class="py-2 pr-3 whitespace-nowrap"><?= e(tgl_id($s['tgl_agenda'])) ?></td>
      <td class="py-2 pr-3"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?></td>
      <td class="py-2 pr-3"><?= e($s['perihal']) ?></td>
      <td class="py-2"><?= e(LABEL_STATUS[$s['status_surat']]) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p class="text-body-sm mt-8 text-right">Garut, <?= e(tgl_id(date('Y-m-d'), false)) ?></p>
<script>window.addEventListener('load',()=>window.print());</script>
</body></html>
