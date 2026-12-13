<?php $s = $surat; $inputCls='w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none'; ?>
<section class="flex flex-col gap-4 max-w-3xl w-full mx-auto">
  <a href="<?= e(url('/surat/'.$s['id_surat'])) ?>" class="inline-flex items-center gap-2 text-label-lg font-label text-primary w-fit">
    <span class="material-symbols-outlined">arrow_back</span>Detail Surat</a>
  <div class="bg-card border border-border rounded-md p-5 lg:p-8 flex flex-col gap-5">
    <div class="flex flex-col gap-1">
      <span class="text-label-md tabular-nums text-muted"><?= e($s['no_agenda']) ?></span>
      <h2 class="font-headline text-headline-md"><?= e($s['perihal']) ?></h2>
      <p class="text-body-sm text-muted">Asal: <?= e($s['asal_surat'] ?: '-') ?> • <?= e(tgl_id($s['tgl_terima'] ?: $s['tgl_agenda'])) ?></p>
    </div>
    <form method="post" action="<?= e(url('/disposisi')) ?>" class="flex flex-col gap-5">
      <?= csrf_field() ?>
      <input type="hidden" name="id_surat" value="<?= (int)$s['id_surat'] ?>">
      <div class="flex flex-col gap-2">
        <span class="text-label-lg font-label">Penerima Disposisi</span>
        <div class="flex flex-col gap-2 max-h-64 overflow-y-auto border border-border rounded-md p-2">
          <?php foreach ($penerimaList as $p): ?>
          <label class="flex items-center gap-3 min-h-11 px-3 rounded hover:bg-surface cursor-pointer">
            <input type="checkbox" name="id_penerima[]" value="<?= (int)$p['id_user'] ?>" class="w-5 h-5 rounded text-primary focus:ring-primary">
            <span class="w-8 h-8 rounded-full bg-soft-teal text-on-soft-teal flex items-center justify-center font-label text-label-md"><?= e(inisial($p['nama_lengkap'])) ?></span>
            <span class="text-body-md"><?= e($p['nama_lengkap']) ?> <span class="text-muted">(<?= e(LABEL_ROLE[$p['nama_role']] ?? $p['nama_role']) ?><?= $p['nama_unit'] ? ' • '.e($p['nama_unit']) : '' ?>)</span></span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="flex flex-col gap-2">
        <span class="text-label-lg font-label">Instruksi</span>
        <div class="flex flex-wrap gap-2">
          <?php foreach (LABEL_INSTRUKSI as $k=>$v): ?>
          <label class="cursor-pointer">
            <input type="radio" name="instruksi" value="<?= $k ?>" class="peer sr-only" <?= old('instruksi','segera_tindak_lanjuti')===$k?'checked':'' ?>>
            <span class="min-h-11 px-4 inline-flex items-center rounded-full border border-border-strong font-label text-label-lg text-muted peer-checked:bg-soft-teal peer-checked:text-on-soft-teal peer-checked:border-primary"><?= $v ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Catatan Pimpinan</span>
        <textarea name="catatan" rows="3" class="<?= $inputCls ?>" placeholder="Contoh: Mohon koordinasikan dengan seluruh Ketua Jurusan sebelum rapat hari Jumat."><?= e(old('catatan')) ?></textarea></label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Batas Waktu</span>
          <input type="date" name="batas_waktu" value="<?= e(old('batas_waktu')) ?>" class="<?= $inputCls ?>"></label>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Kanal Notifikasi</span>
          <select name="channel" class="<?= $inputCls ?>"><option value="whatsapp">WhatsApp</option><option value="email">Email</option></select></label>
      </div>
      <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-2 border-t border-border">
        <a href="<?= e(url('/surat/'.$s['id_surat'])) ?>" class="min-h-11 px-5 inline-flex items-center justify-center rounded border border-border-strong font-label">Batal</a>
        <button class="min-h-11 px-6 inline-flex items-center justify-center rounded bg-primary text-on-primary font-label hover:bg-primary-hover">Kirim Disposisi</button>
      </div>
    </form>
  </div>
</section>
