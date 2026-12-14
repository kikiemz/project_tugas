<?php
$inputCls='min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:outline-none';
$tabCls=fn($t)=>$tab===$t?'px-4 min-h-11 inline-flex items-center rounded-full bg-primary text-on-primary font-label text-label-lg':'px-4 min-h-11 inline-flex items-center rounded-full bg-card border border-border text-muted hover:bg-surface-subtle font-label text-label-lg';
?>
<section class="flex flex-col gap-4">
  <div class="flex flex-col lg:flex-row gap-3 lg:items-center">
    <div class="flex flex-wrap gap-2">
      <a href="<?= e(url('/disposisi?tab=masuk')) ?>" class="<?= $tabCls('masuk') ?>">Masuk untuk Saya (<?= (int)$jumlahMasuk ?>)</a>
      <a href="<?= e(url('/disposisi?tab=diberikan')) ?>" class="<?= $tabCls('diberikan') ?>">Diberikan Oleh Saya</a>
      <a href="<?= e(url('/disposisi?tab=selesai')) ?>" class="<?= $tabCls('selesai') ?>">Selesai</a>
    </div>
    <span class="flex-1"></span>
    <form method="get" action="<?= e(url('/disposisi')) ?>" class="flex flex-wrap gap-2">
      <input type="hidden" name="tab" value="<?= e($tab) ?>">
      <label class="relative"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted">search</span>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari perihal…" class="<?= $inputCls ?> pl-11"></label>
      <select name="status" class="<?= $inputCls ?>" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="belum_dibaca" <?= $status==='belum_dibaca'?'selected':'' ?>>Belum dibaca</option>
        <option value="sedang_dikerjakan" <?= $status==='sedang_dikerjakan'?'selected':'' ?>>Sedang dikerjakan</option>
        <option value="selesai" <?= $status==='selesai'?'selected':'' ?>>Selesai</option>
      </select>
      <select name="batas" class="<?= $inputCls ?>" onchange="this.form.submit()">
        <option value="">Semua Batas Waktu</option>
        <option value="terlambat" <?= $batas==='terlambat'?'selected':'' ?>>Terlambat (Overdue)</option>
        <option value="minggu_ini" <?= $batas==='minggu_ini'?'selected':'' ?>>Minggu Ini</option>
      </select>
    </form>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 min-w-0 bg-card border border-border rounded-md p-5 lg:p-6">
      <?php if (!$disposisiList): ?>
      <div class="flex flex-col items-center gap-2 py-12 text-center">
        <span class="material-symbols-outlined text-display-lg text-muted">assignment_turned_in</span>
        <p class="font-label text-title-md">Tidak ada disposisi</p>
        <p class="text-body-sm text-muted">Disposisi pada tab ini akan tampil di sini.</p>
      </div>
      <?php else: ?>
      <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-body-md">
          <thead><tr class="text-left text-label-md text-muted border-b border-border">
            <th class="py-2.5 pr-4 font-label">Perihal Surat</th>
            <th class="py-2.5 pr-4 font-label"><?= $tab==='diberikan' ? 'Penerima' : 'Pemberi Disposisi' ?></th>
            <th class="py-2.5 pr-4 font-label">Instruksi</th><th class="py-2.5 pr-4 font-label">Batas Waktu</th>
            <th class="py-2.5 pr-4 font-label">Status</th><th class="py-2.5 font-label">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($disposisiList as $d): ?>
            <tr class="border-b border-border last:border-0 hover:bg-surface <?= ($detail && $detail['id_disposisi']==$d['id_disposisi'])?'bg-soft-teal/40':'' ?>">
              <td class="py-3 pr-4"><span class="font-label block"><?= e($d['perihal']) ?></span>
                <span class="text-body-sm text-muted tabular-nums"><?= e($d['no_agenda']) ?></span></td>
              <td class="py-3 pr-4"><?= e($tab==='diberikan' ? $d['nama_penerima'] : $d['nama_pemberi']) ?></td>
              <td class="py-3 pr-4"><?= e(LABEL_INSTRUKSI[$d['instruksi']] ?? $d['instruksi']) ?></td>
              <td class="py-3 pr-4 whitespace-nowrap <?= $d['batas_waktu'] && $d['batas_waktu']<date('Y-m-d') && $d['status_tindak_lanjut']!=='selesai' ? 'text-error font-label':'' ?>"><?= e(tgl_id($d['batas_waktu'])) ?></td>
              <td class="py-3 pr-4"><?= badge_tindak($d) ?></td>
              <td class="py-3"><a href="<?= e(url('/disposisi?tab='.$tab.'&detail='.$d['id_disposisi']).'#detail-disposisi') ?>" class="min-h-11 px-4 inline-flex items-center rounded border border-border-strong font-label">Buka</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="lg:hidden flex flex-col divide-y divide-border">
        <?php foreach ($disposisiList as $d): ?>
        <a href="<?= e(url('/disposisi?tab='.$tab.'&detail='.$d['id_disposisi']).'#detail-disposisi') ?>" class="py-3 flex items-start justify-between gap-3">
          <span class="flex flex-col gap-1 min-w-0">
            <span class="font-label text-title-md"><?= e($d['perihal']) ?></span>
            <?= badge_tindak($d) ?>
            <span class="text-body-sm text-muted"><?= $tab==='diberikan' ? 'Kepada: '.e($d['nama_penerima']) : 'Dari: '.e($d['nama_pemberi']) ?></span>
            <span class="text-body-sm text-muted">Instruksi: <?= e(LABEL_INSTRUKSI[$d['instruksi']] ?? $d['instruksi']) ?><?= $d['catatan'] ? ' — '.e($d['catatan']) : '' ?></span>
            <span class="text-body-sm <?= $d['batas_waktu'] && $d['batas_waktu']<date('Y-m-d') && $d['status_tindak_lanjut']!=='selesai' ? 'text-error font-label':'text-muted' ?>">
              Batas: <?= e(tgl_id($d['batas_waktu'])) ?><?= $d['batas_waktu'] && $d['batas_waktu']<date('Y-m-d') && $d['status_tindak_lanjut']!=='selesai' ? ' (Terlambat)':'' ?></span>
          </span>
          <span class="material-symbols-outlined text-muted">chevron_right</span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div id="detail-disposisi" class="lg:col-span-4 min-w-0 scroll-mt-24 bg-card border border-border rounded-md p-5 lg:p-6 flex flex-col gap-4">
      <?php if (!$detail): ?>
      <h3 class="font-headline text-title-lg">Detail Disposisi</h3>
      <p class="text-body-md text-muted">Pilih disposisi untuk melihat instruksi dan memperbarui status tindak lanjut.</p>
      <?php else: $d=$detail; ?>
      <div class="flex items-start justify-between gap-3">
        <h3 class="font-headline text-title-lg">Detail Disposisi</h3><?= badge_tindak($d) ?>
      </div>
      <div class="flex flex-col gap-1">
        <a href="<?= e(url('/surat/'.$d['id_surat'])) ?>" class="font-label text-title-md text-primary"><?= e($d['perihal']) ?></a>
        <p class="text-body-sm text-muted tabular-nums"><?= e($d['no_agenda']) ?></p>
        <p class="text-body-sm text-muted">Pengirim: <?= e($d['asal_surat'] ?: '-') ?></p>
        <p class="text-body-sm text-muted">Disposisi dari: <?= e($d['nama_pemberi']) ?> (<?= e(LABEL_ROLE[$d['role_pemberi']] ?? $d['role_pemberi']) ?>)</p>
        <p class="text-body-sm text-muted">Kepada: <?= e($d['nama_penerima']) ?></p>
        <p class="text-body-sm <?= $d['batas_waktu'] && $d['batas_waktu']<date('Y-m-d') && $d['status_tindak_lanjut']!=='selesai' ? 'text-error font-label':'text-muted' ?>">
          Batas Waktu: <?= e(tgl_id($d['batas_waktu'])) ?><?= $d['batas_waktu'] && $d['batas_waktu']<date('Y-m-d') && $d['status_tindak_lanjut']!=='selesai' ? ' (Terlambat)':'' ?></p>
      </div>
      <div class="border border-border rounded-md p-4 bg-surface">
        <p class="text-label-md text-muted mb-1">Instruksi</p>
        <p class="text-body-md"><span class="font-label"><?= e(LABEL_INSTRUKSI[$d['instruksi']] ?? $d['instruksi']) ?></span><?= $d['catatan'] ? ' — '.e($d['catatan']) : '' ?></p>
      </div>
      <?php if ((int)$d['id_penerima'] === (int)$u['id_user'] || can('disposisi', $u) || $u['nama_role']==='petugas_tu'): ?>
      <form method="post" action="<?= e(url('/disposisi/'.$d['id_disposisi'].'/status')) ?>" class="flex flex-col gap-3">
        <?= csrf_field() ?>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Status Tindak Lanjut</span>
          <select name="status_tindak_lanjut" class="<?= $inputCls ?> w-full">
            <?php foreach (LABEL_TINDAK as $k=>$v): ?><option value="<?= $k ?>" <?= $d['status_tindak_lanjut']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
          </select></label>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Catatan Tindak Lanjut</span>
          <textarea name="catatan" rows="3" class="<?= $inputCls ?> w-full" placeholder="Catatan hasil tindak lanjut…"></textarea></label>
        <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover">Update Status</button>
      </form>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
