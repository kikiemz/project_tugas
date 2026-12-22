<?php $s = $surat; ?>
<section class="flex flex-col gap-4">
  <a href="<?= e(url('/surat')) ?>" class="inline-flex items-center gap-2 text-label-lg font-label text-primary w-fit">
    <span class="material-symbols-outlined">arrow_back</span>Daftar Surat
  </a>

  <div class="bg-card border border-border rounded-md p-5 lg:p-8 flex flex-col gap-5">
    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
      <div class="flex flex-col gap-2 min-w-0">
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-label-lg font-label tabular-nums text-muted"><?= e($s['no_agenda']) ?></span>
          <?= badge_status($s['status_surat']) ?>
          <?php if ($s['sifat_surat'] !== 'biasa'): ?>
          <span class="inline-flex px-2.5 py-1 rounded-full bg-error-container text-on-error-container text-label-md font-label"><?= e(LABEL_SIFAT[$s['sifat_surat']]) ?></span>
          <?php endif; ?>
        </div>
        <h2 class="font-headline text-headline-lg"><?= e($s['perihal']) ?></h2>
      </div>
      <div class="flex flex-wrap gap-2 no-print">
        <?php if (can('teruskan', $u)): ?>
        <button type="button" onclick="document.getElementById('panel-teruskan').classList.toggle('hidden')" class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong font-label hover:bg-surface-subtle">
          <span class="material-symbols-outlined text-title-lg">forward_to_inbox</span>Teruskan</button>
        <?php endif; ?>
        <?php if (can('disposisi', $u)): ?>
        <a href="<?= e(url('/surat/'.$s['id_surat'].'/disposisi')) ?>" class="inline-flex items-center gap-2 min-h-11 px-4 rounded bg-primary text-on-primary font-label hover:bg-primary-hover">
          <span class="material-symbols-outlined text-title-lg">assignment_add</span>Beri Disposisi</a>
        <?php endif; ?>
        <?php if ($s['status_surat'] !== 'selesai'): ?>
        <form method="post" action="<?= e(url('/surat/'.$s['id_surat'].'/selesai')) ?>"><?= csrf_field() ?>
          <button class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong font-label hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-title-lg">check_circle</span>Tandai Selesai</button>
        </form>
        <?php endif; ?>
        <a href="<?= e(url('/surat/'.$s['id_surat'].'/cetak')) ?>" target="_blank" aria-label="Cetak" class="inline-flex w-11 h-11 items-center justify-center rounded border border-border-strong hover:bg-surface-subtle">
          <span class="material-symbols-outlined">print</span></a>
      </div>
    </div>

    <?php if (can('teruskan', $u)): ?>
    <form id="panel-teruskan" method="post" action="<?= e(url('/surat/'.$s['id_surat'].'/teruskan')) ?>" class="hidden border border-border rounded-md p-4 bg-surface flex flex-col gap-4 no-print">
      <?= csrf_field() ?>
      <p class="font-label text-title-md">Teruskan Surat</p>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Pilih Penerima</span>
          <select name="id_penerima" required class="w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong focus:border-primary focus:outline-none">
            <option value="">-- Pilih penerima --</option>
            <?php foreach ($penerimaList as $p): ?><option value="<?= (int)$p['id_user'] ?>"><?= e($p['nama_lengkap']) ?> (<?= e(LABEL_ROLE[$p['nama_role']] ?? $p['nama_role']) ?>)</option><?php endforeach; ?>
          </select></label>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Kanal Notifikasi</span>
          <select name="channel" class="w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong focus:border-primary focus:outline-none">
            <option value="whatsapp">WhatsApp</option><option value="email">Email</option>
          </select></label>
        <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Catatan</span>
          <input name="catatan" class="w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong focus:border-primary focus:outline-none" placeholder="Catatan penerusan (opsional)"></label>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="document.getElementById('panel-teruskan').classList.add('hidden')" class="min-h-11 px-5 rounded border border-border-strong font-label">Batal</button>
        <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label hover:bg-primary-hover">Teruskan</button>
      </div>
    </form>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-7 flex flex-col gap-6">
        <div>
          <h3 class="font-headline text-title-lg mb-3">Informasi Surat</h3>
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-body-md">
            <div><dt class="text-label-md text-muted">Jenis Surat</dt><dd>Surat <?= $s['jenis_surat']==='masuk'?'Masuk':'Keluar' ?></dd></div>
            <div><dt class="text-label-md text-muted">Kategori</dt><dd><?= e($s['nama_kategori'] ?? '-') ?></dd></div>
            <div><dt class="text-label-md text-muted">No. Surat Asli</dt><dd class="tabular-nums"><?= e($s['no_surat'] ?: '-') ?></dd></div>
            <div><dt class="text-label-md text-muted">Tgl Surat / Tgl Terima</dt><dd><?= e(tgl_id($s['tgl_surat'])) ?> / <?= e(tgl_id($s['tgl_terima'])) ?></dd></div>
            <div><dt class="text-label-md text-muted">Asal Surat</dt><dd><?= e($s['asal_surat'] ?: '-') ?></dd></div>
            <div><dt class="text-label-md text-muted">Unit Tujuan</dt><dd><?= e($s['nama_unit'] ?: ($s['tujuan_surat'] ?: '-')) ?></dd></div>
            <div><dt class="text-label-md text-muted">Dicatat Oleh</dt><dd><?= e($s['nama_penginput']) ?></dd></div>
            <?php if (!empty($s['no_agenda_asal'])): ?>
            <div><dt class="text-label-md text-muted">Membalas Surat</dt>
              <dd><a class="text-primary font-label" href="<?= e(url('/surat/'.$s['id_surat_asal'])) ?>"><?= e($s['no_agenda_asal']) ?></a></dd></div>
            <?php endif; ?>
            <?php if ($balasanList): ?>
            <div><dt class="text-label-md text-muted">Surat Balasan</dt>
              <dd><?php foreach ($balasanList as $b): ?><a class="text-primary font-label block" href="<?= e(url('/surat/'.$b['id_surat'])) ?>"><?= e($b['no_agenda']) ?> — <?= e($b['perihal']) ?></a><?php endforeach; ?></dd></div>
            <?php endif; ?>
          </dl>
        </div>

        <div>
          <h3 class="font-headline text-title-lg mb-3">Lampiran Scan Dokumen</h3>
          <?php if (!$lampiranList): ?><p class="text-body-md text-muted">Tidak ada lampiran scan.</p>
          <?php else: ?>
          <ul class="flex flex-col gap-2">
            <?php foreach ($lampiranList as $l): ?>
            <li class="border border-border rounded-md p-3 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-3">
                <span class="flex items-center gap-3 min-w-0"><span class="material-symbols-outlined text-primary">description</span>
                  <span class="min-w-0"><span class="block truncate text-body-md"><?= e($l['nama_file']) ?></span>
                  <span class="text-body-sm text-muted"><?= number_format($l['ukuran_kb']/1024,1,',','.') ?> MB • <?= e(tgl_waktu_id($l['tgl_upload'])) ?></span></span></span>
                <span class="flex gap-2 shrink-0">
                  <a href="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh?inline=1')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 min-h-11 px-4 rounded bg-primary text-on-primary font-label">
                    <span class="material-symbols-outlined text-title-lg">visibility</span>Lihat</a>
                  <a href="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh')) ?>" class="inline-flex items-center gap-2 min-h-11 px-4 rounded border border-border-strong font-label">
                    <span class="material-symbols-outlined text-title-lg">download</span>Unduh</a>
                </span>
              </div>
              <?php if (str_starts_with($l['tipe_file'], 'image/')): ?>
              <a href="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh?inline=1')) ?>" target="_blank" rel="noopener" class="block">
                <img src="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh?inline=1')) ?>" alt="Scan dokumen <?= e($l['nama_file']) ?>" class="w-full max-h-[32rem] object-contain rounded border border-border bg-surface">
              </a>
              <?php elseif ($l['tipe_file'] === 'application/pdf'): ?>
              <iframe src="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh?inline=1')) ?>" title="Scan dokumen <?= e($l['nama_file']) ?>" class="w-full h-[32rem] rounded border border-border bg-surface"></iframe>
              <?php endif; ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>

        <div>
          <h3 class="font-headline text-title-lg mb-3">Linimasa Riwayat Surat</h3>
          <ol class="relative border-l-2 border-border ml-2 flex flex-col gap-5">
            <?php foreach ($linimasa as $ev): ?>
            <li class="pl-5 relative">
              <span class="absolute -left-[7px] top-1 w-3 h-3 rounded-full bg-primary border-2 border-card"></span>
              <p class="font-label text-title-md"><?= e($ev['judul']) ?></p>
              <p class="text-body-sm text-muted"><?= e($ev['keterangan']) ?> • <?= e(tgl_waktu_id($ev['waktu'])) ?></p>
            </li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>

      <div class="lg:col-span-5 flex flex-col gap-6">
        <div>
          <h3 class="font-headline text-title-lg mb-3">Disposisi Aktif</h3>
          <?php $aktifDisp = array_filter($disposisiList, fn($d) => $d['status_tindak_lanjut'] !== 'selesai'); ?>
          <?php if (!$aktifDisp): ?><p class="text-body-md text-muted">Tidak ada disposisi aktif.</p>
          <?php else: foreach ($aktifDisp as $d): ?>
          <div class="border border-border rounded-md p-4 flex flex-col gap-2 mb-3">
            <p class="text-body-md">Kepada: <span class="font-label"><?= e($d['nama_penerima']) ?></span></p>
            <?= badge_tindak($d) ?>
            <p class="text-body-md"><span class="text-muted">Instruksi:</span> <span class="font-label"><?= e(LABEL_INSTRUKSI[$d['instruksi']] ?? $d['instruksi']) ?></span>
            <?php if ($d['catatan']): ?> — <?= e($d['catatan']) ?><?php endif; ?></p>
            <p class="text-body-sm text-muted">Dari <?= e($d['nama_pemberi']) ?> • Batas waktu: <?= e(tgl_id($d['batas_waktu'])) ?></p>
          </div>
          <?php endforeach; endif; ?>
        </div>

        <div>
          <h3 class="font-headline text-title-lg mb-3">Riwayat Notifikasi</h3>
          <?php if (!$notifikasiList): ?><p class="text-body-md text-muted">Belum ada notifikasi terkirim.</p>
          <?php else: ?>
          <ul class="flex flex-col gap-2">
            <?php foreach ($notifikasiList as $n): ?>
            <li class="flex items-center justify-between gap-3 border border-border rounded-md p-3">
              <span class="flex items-center gap-3 min-w-0">
                <span class="material-symbols-outlined text-primary"><?= $n['channel']==='whatsapp' ? 'chat' : 'mail' ?></span>
                <span class="min-w-0"><span class="block text-body-md truncate"><?= $n['channel']==='whatsapp'?'WhatsApp':'Email' ?> ke <?= e($n['tujuan_kontak']) ?></span>
                <span class="text-body-sm text-muted"><?= e(tgl_waktu_id($n['tgl_kirim'])) ?></span></span>
              </span>
              <span class="flex items-center gap-2 shrink-0">
                <?php if ($n['status_kirim']==='terkirim'): ?><span class="inline-flex px-2.5 py-1 rounded-full bg-status-selesai-bg text-status-selesai-text text-label-md font-label">Terkirim</span>
                <?php elseif ($n['status_kirim']==='gagal'): ?><span class="inline-flex px-2.5 py-1 rounded-full bg-error-container text-on-error-container text-label-md font-label">Gagal</span>
                  <form method="post" action="<?= e(url('/notifikasi/'.$n['id_notifikasi'].'/kirim-ulang')) ?>" class="no-print"><?= csrf_field() ?>
                    <button class="text-primary font-label text-label-lg min-h-11 px-2">Kirim Ulang</button></form>
                <?php else: ?><span class="inline-flex px-2.5 py-1 rounded-full bg-status-diteruskan-bg text-status-diteruskan-text text-label-md font-label">Pending</span><?php endif; ?>
              </span>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>

        <?php if (can('catat_surat', $u)): ?>
        <div class="flex gap-2 no-print">
          <a href="<?= e(url('/surat/'.$s['id_surat'].'/edit')) ?>" class="flex-1 min-h-11 inline-flex items-center justify-center gap-2 rounded border border-border-strong font-label">
            <span class="material-symbols-outlined text-title-lg">edit</span>Edit Surat</a>
          <button type="button" onclick="document.getElementById('dialog-hapus').showModal()" class="flex-1 min-h-11 inline-flex items-center justify-center gap-2 rounded border border-error text-error font-label">
            <span class="material-symbols-outlined text-title-lg">delete</span>Hapus</button>
        </div>
        <dialog id="dialog-hapus" class="rounded-md p-0 max-w-md w-[calc(100%-2rem)] backdrop:bg-black/40">
          <form method="post" action="<?= e(url('/surat/'.$s['id_surat'].'/hapus')) ?>" class="p-6 flex flex-col gap-4">
            <?= csrf_field() ?>
            <span class="material-symbols-outlined text-display-lg text-error">delete_forever</span>
            <h3 class="font-headline text-headline-md">Hapus Data Surat?</h3>
            <p class="text-body-md text-muted">Surat dengan No. Agenda <?= e($s['no_agenda']) ?> dan lampiran scan akan dihapus permanen dari arsip.</p>
            <div class="flex justify-end gap-2">
              <button type="button" onclick="document.getElementById('dialog-hapus').close()" class="min-h-11 px-5 rounded border border-border-strong font-label">Batal</button>
              <button class="min-h-11 px-5 rounded bg-error text-on-error font-label">Ya, Hapus</button>
            </div>
          </form>
        </dialog>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
