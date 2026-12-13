<?php $maxBar = max(1, ...array_map(fn($m) => max($m['masuk'], $m['keluar']), $perMinggu)); ?>
<section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h2 class="font-headline text-headline-lg"><?= e(sapaan()) ?>, <?= e($u['nama_lengkap']) ?></h2>
    <p class="text-body-md text-muted">Ringkasan aktivitas surat masuk dan keluar bulan <?= e(BULAN_ID[(int)date('n')]) ?> <?= date('Y') ?>.</p>
  </div>
  <?php if (can('catat_surat', $u)): ?>
  <a href="<?= e(url('/surat/baru')) ?>" class="hidden sm:inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover shrink-0">
    <span class="material-symbols-outlined text-title-lg">add</span>Catat Surat
  </a>
  <?php endif; ?>
</section>

<section aria-label="Ringkasan statistik surat" class="grid grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
  <?php $kartu = [
    ['Surat masuk bulan ini','move_to_inbox','bg-soft-teal text-on-soft-teal',$masukBulanIni,'+'.$masukMingguIni.' minggu ini'],
    ['Surat keluar bulan ini','outbox','bg-surface-subtle text-on-surface',$keluarBulanIni,$keluarArsip.' arsip, '.$keluarBalasan.' balasan'],
    ['Belum ditindaklanjuti','pending_actions','bg-status-diteruskan-bg text-status-diteruskan-text',$belumTindak,$mendesak.' mendekati batas'],
    ['Disposisi aktif','assignment_turned_in','bg-status-disposisi-bg text-status-disposisi-text',$disposisiAktif,$disposisiDikerjakan.' sedang dikerjakan'],
  ]; foreach ($kartu as [$label,$icon,$cls,$angka,$sub]): ?>
  <article class="bg-card border border-border rounded-md p-4 lg:p-5 flex flex-col justify-between gap-3 h-full">
    <div class="flex items-center justify-between gap-2">
      <p class="text-label-md text-muted"><?= e($label) ?></p>
      <span class="w-9 h-9 rounded <?= $cls ?> inline-flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-title-lg"><?= $icon ?></span></span>
    </div>
    <div><p class="font-display text-display-lg-mobile tabular-nums"><?= (int)$angka ?></p>
    <p class="text-body-sm text-muted"><?= e($sub) ?></p></div>
  </article>
  <?php endforeach; ?>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-8 flex flex-col gap-6">
    <section class="bg-card border border-border rounded-md p-5 lg:p-6 flex flex-col gap-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div><h3 class="font-headline text-title-lg">Statistik Surat Per Minggu</h3>
        <p class="text-body-sm text-muted">Perbandingan surat masuk dan keluar 4 minggu terakhir</p></div>
        <div class="flex items-center gap-4">
          <span class="inline-flex items-center gap-1.5 text-label-md"><span class="w-3 h-3 rounded-sm bg-primary inline-block"></span>Masuk</span>
          <span class="inline-flex items-center gap-1.5 text-label-md"><span class="w-3 h-3 rounded-sm bg-soft-teal border border-primary inline-block"></span>Keluar</span>
        </div>
      </div>
      <div class="grid grid-cols-4 gap-4 pt-4 items-end h-48 border-b border-border pb-3">
        <?php foreach ($perMinggu as $i => $m): ?>
        <div class="flex flex-col items-center gap-2 h-full justify-end">
          <div class="flex items-end gap-1.5 h-full">
            <div class="w-6 lg:w-8 rounded-t bg-primary" style="height:<?= $m['masuk'] ? max(3, (int)round($m['masuk']/$maxBar*100)) : 0 ?>%" title="Masuk: <?= (int)$m['masuk'] ?>"></div>
            <div class="w-6 lg:w-8 rounded-t bg-soft-teal border border-primary" style="height:<?= $m['keluar'] ? max(3, (int)round($m['keluar']/$maxBar*100)) : 0 ?>%" title="Keluar: <?= (int)$m['keluar'] ?>"></div>
          </div>
          <p class="text-label-md text-muted">Minggu <?= $i+1 ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="bg-card border border-border rounded-md p-5 lg:p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h3 class="font-headline text-title-lg">Surat Terbaru</h3>
        <a href="<?= e(url('/surat')) ?>" class="text-label-lg font-label text-primary hover:text-primary-hover">Lihat semua</a>
      </div>
      <?php if (!$terbaru): ?>
      <div class="flex flex-col items-center gap-2 py-10 text-center">
        <span class="material-symbols-outlined text-display-lg text-muted">search_off</span>
        <p class="font-label text-title-md">Tidak ada surat ditemukan</p>
        <p class="text-body-sm text-muted">Surat yang dicatat akan tampil di sini.</p>
      </div>
      <?php else: ?>
      <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-body-md">
          <thead><tr class="text-left text-label-md text-muted border-b border-border">
            <th class="py-2.5 pr-4 font-label">No. Agenda</th><th class="py-2.5 pr-4 font-label">Perihal</th>
            <th class="py-2.5 pr-4 font-label">Asal / Tujuan</th><th class="py-2.5 font-label">Status</th></tr></thead>
          <tbody>
          <?php foreach ($terbaru as $s): ?>
            <tr class="border-b border-border last:border-0 hover:bg-surface">
              <td class="py-3 pr-4 tabular-nums whitespace-nowrap"><a class="text-primary font-label" href="<?= e(url('/surat/'.$s['id_surat'])) ?>"><?= e($s['no_agenda']) ?></a></td>
              <td class="py-3 pr-4"><?= e($s['perihal']) ?></td>
              <td class="py-3 pr-4 text-muted"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?></td>
              <td class="py-3"><?= badge_status($s['status_surat']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="lg:hidden flex flex-col divide-y divide-border">
        <?php foreach ($terbaru as $s): ?>
        <a href="<?= e(url('/surat/'.$s['id_surat'])) ?>" class="py-3 flex flex-col gap-1">
          <span class="flex items-center justify-between gap-2"><span class="text-label-md tabular-nums text-muted"><?= e($s['no_agenda']) ?></span><?= badge_status($s['status_surat']) ?></span>
          <span class="font-label text-title-md"><?= e($s['perihal']) ?></span>
          <span class="text-body-sm text-muted"><?= e($s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat']) ?> • <?= e(tgl_id($s['tgl_agenda'])) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </section>
  </div>

  <section class="lg:col-span-4 bg-card border border-border rounded-md p-5 lg:p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h3 class="font-headline text-title-lg">Perlu Tindak Lanjut</h3>
      <?php if ($mendesak > 0): ?><span class="inline-flex px-2.5 py-1 rounded-full bg-error-container text-on-error-container text-label-md font-label"><?= (int)$mendesak ?> Mendesak</span><?php endif; ?>
    </div>
    <?php if (!$perluTindak): ?>
    <p class="text-body-md text-muted">Tidak ada disposisi yang menunggu tindak lanjut.</p>
    <?php else: foreach ($perluTindak as $d): ?>
    <a href="<?= e(url('/surat/'.$d['id_surat'])) ?>" class="border border-border rounded-md p-4 flex flex-col gap-1.5 hover:bg-surface">
      <span class="text-label-md <?= $d['batas_waktu'] && $d['batas_waktu'] <= date('Y-m-d') ? 'text-error' : 'text-muted' ?>">
        <?= $d['batas_waktu'] ? 'Batas: ' . ($d['batas_waktu'] === date('Y-m-d') ? 'Hari ini' : e(tgl_id($d['batas_waktu']))) : 'Tanpa batas waktu' ?>
      </span>
      <span class="font-label text-title-md"><?= e($d['perihal']) ?></span>
      <span class="text-body-sm text-muted">Ditujukan ke: <?= e($d['nama_penerima']) ?></span>
      <?= badge_tindak($d) ?>
    </a>
    <?php endforeach; endif; ?>
  </section>
</div>
