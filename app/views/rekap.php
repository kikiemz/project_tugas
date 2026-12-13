<?php $inputCls='min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:outline-none'; ?>
<section class="flex flex-col gap-4">
  <form method="get" action="<?= e(url('/rekap')) ?>" class="flex flex-wrap items-end gap-3">
    <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Bulan</span>
      <select name="bulan" class="<?= $inputCls ?>"><?php for($b=1;$b<=12;$b++): ?><option value="<?= $b ?>" <?= $bulan===$b?'selected':'' ?>><?= BULAN_ID[$b] ?></option><?php endfor; ?></select></label>
    <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Tahun</span>
      <select name="tahun" class="<?= $inputCls ?>"><?php for($t=(int)date('Y');$t>=(int)date('Y')-5;$t--): ?><option <?= $tahun===$t?'selected':'' ?>><?= $t ?></option><?php endfor; ?></select></label>
    <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Jenis Surat</span>
      <select name="jenis" class="<?= $inputCls ?>">
        <option value="">Semua (Masuk &amp; Keluar)</option>
        <option value="masuk" <?= $jenis==='masuk'?'selected':'' ?>>Surat Masuk</option>
        <option value="keluar" <?= $jenis==='keluar'?'selected':'' ?>>Surat Keluar</option>
      </select></label>
    <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Tampilkan</button>
    <span class="flex-1"></span>
    <a href="<?= e(url('/rekap/export-excel?bulan='.$bulan.'&tahun='.$tahun.'&jenis='.$jenis)) ?>" class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong bg-card font-label"><span class="material-symbols-outlined text-title-lg">table_view</span>Export Excel</a>
    <a href="<?= e(url('/rekap/cetak?bulan='.$bulan.'&tahun='.$tahun.'&jenis='.$jenis)) ?>" target="_blank" class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong bg-card font-label"><span class="material-symbols-outlined text-title-lg">picture_as_pdf</span>Export PDF</a>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong bg-card font-label"><span class="material-symbols-outlined text-title-lg">print</span>Cetak</button>
  </form>

  <div class="bg-card border border-border rounded-md p-5 lg:p-8 flex flex-col gap-6">
    <div class="text-center border-b-2 border-on-surface pb-4">
      <p class="text-body-sm">Pemerintah Daerah Provinsi Jawa Barat • Dinas Pendidikan</p>
      <p class="font-display text-headline-lg">SMK NEGERI 1 GARUT</p>
      <p class="text-body-sm text-muted">Jl. Cimanuk No. 309A, Garut 44151 • Laporan Rekapitulasi Surat <?= e(BULAN_ID[$bulan]) ?> <?= (int)$tahun ?></p>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ([['Total Surat Masuk',$totalMasuk],['Total Surat Keluar',$totalKeluar],['Selesai Ditindaklanjuti',$totalSelesai],['Belum Selesai',$totalBelum]] as [$label,$angka]): ?>
      <div class="border border-border rounded-md p-4">
        <p class="text-label-md text-muted"><?= $label ?></p>
        <p class="font-display text-display-lg-mobile tabular-nums"><?= (int)$angka ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <div>
      <h3 class="font-headline text-title-lg mb-3">Distribusi Surat per Kategori</h3>
      <?php if (!$distribusi): ?><p class="text-body-md text-muted">Tidak ada data pada periode ini.</p>
      <?php else: $max=max(array_column($distribusi,'jumlah')); ?>
      <div class="flex flex-col gap-2.5">
        <?php foreach ($distribusi as $d): ?>
        <div class="flex items-center gap-3">
          <span class="w-36 shrink-0 text-body-md"><?= e($d['nama_kategori']) ?></span>
          <span class="flex-1 h-4 bg-surface-subtle rounded-full overflow-hidden"><span class="block h-full bg-primary rounded-full" style="width:<?= max(4,(int)round($d['jumlah']/$max*100)) ?>%"></span></span>
          <span class="text-body-sm text-muted tabular-nums shrink-0"><?= (int)$d['jumlah'] ?> surat</span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <h3 class="font-headline text-title-lg mb-3">Daftar Surat Bulan Ini</h3>
      <?php if (!$suratList): ?><p class="text-body-md text-muted">Tidak ada surat pada periode ini.</p>
      <?php else: ?>
      <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-body-md">
          <thead><tr class="text-left text-label-md text-muted border-b border-border">
            <th class="py-2.5 pr-4 font-label">No. Agenda</th><th class="py-2.5 pr-4 font-label">Tgl</th>
            <th class="py-2.5 pr-4 font-label">Asal / Tujuan</th><th class="py-2.5 pr-4 font-label">Perihal</th><th class="py-2.5 font-label">Status</th></tr></thead>
          <tbody>
          <?php foreach ($suratList as $s): ?>
            <tr class="border-b border-border last:border-0">
              <td class="py-3 pr-4 tabular-nums whitespace-nowrap font-label"><?= e($s['no_agenda']) ?></td>
              <td class="py-3 pr-4 whitespace-nowrap"><?= e(tgl_id($s['tgl_agenda'])) ?></td>
              <td class="py-3 pr-4 text-muted"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?></td>
              <td class="py-3 pr-4"><?= e($s['perihal']) ?></td>
              <td class="py-3"><?= badge_status($s['status_surat']) ?></td>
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
          <span class="text-body-sm text-muted"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?> • <?= e(tgl_id($s['tgl_agenda'])) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
