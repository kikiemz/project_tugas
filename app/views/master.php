<?php
$inputCls='w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:outline-none';
$tabCls=fn($t)=>$tab===$t?'px-4 min-h-11 inline-flex items-center rounded-full bg-primary text-on-primary font-label text-label-lg':'px-4 min-h-11 inline-flex items-center rounded-full bg-card border border-border text-muted hover:bg-surface-subtle font-label text-label-lg';
$tabs=['pengguna'=>'Pengguna','role'=>'Role','unit'=>'Unit Kerja','kategori'=>'Kategori Surat'];
?>
<section class="flex flex-col gap-4">
  <div class="flex flex-wrap items-center gap-2">
    <?php foreach ($tabs as $t=>$label): ?><a href="<?= e(url('/master?tab='.$t)) ?>" class="<?= $tabCls($t) ?>"><?= $label ?></a><?php endforeach; ?>
    <span class="flex-1"></span>
    <form method="get" action="<?= e(url('/master')) ?>" class="relative">
      <input type="hidden" name="tab" value="<?= e($tab) ?>">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-muted">search</span>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari…" class="min-h-11 pl-11 pr-3.5 py-2.5 rounded bg-card border border-border-strong focus:border-primary focus:outline-none">
    </form>
    <button type="button" onclick="document.getElementById('form-tambah').classList.toggle('hidden')" class="inline-flex items-center gap-2 min-h-11 px-5 rounded bg-primary text-on-primary font-label">
      <span class="material-symbols-outlined text-title-lg">person_add</span>Tambah</button>
  </div>

  <div id="form-tambah" class="hidden bg-card border border-border rounded-md p-5 lg:p-6">
    <?php if ($tab==='pengguna'): ?>
    <h3 class="font-headline text-title-lg mb-4">Tambah Pengguna</h3>
    <form method="post" action="<?= e(url('/master/pengguna')) ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?= csrf_field() ?>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Nama Lengkap</span><input name="nama_lengkap" required class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Username</span><input name="username" required class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Password</span><input type="password" name="password" required minlength="6" class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Email</span><input type="email" name="email" class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">No. WhatsApp</span><input name="no_wa" placeholder="08…" class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Role</span>
        <select name="id_role" required class="<?= $inputCls ?>"><?php foreach($roleList as $r): ?><option value="<?= (int)$r['id_role'] ?>"><?= e(LABEL_ROLE[$r['nama_role']] ?? $r['nama_role']) ?></option><?php endforeach; ?></select></label>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Unit Kerja</span>
        <select name="id_unit" class="<?= $inputCls ?>"><option value="">-- Pilih unit --</option><?php foreach($unitList as $un): ?><option value="<?= (int)$un['id_unit'] ?>"><?= e($un['nama_unit']) ?></option><?php endforeach; ?></select></label>
      <label class="flex items-center gap-3 min-h-11"><input type="checkbox" name="status_aktif" value="1" checked class="w-5 h-5 rounded text-primary"><span class="font-label">Status aktif</span></label>
      <div class="flex items-end justify-end gap-2 sm:col-span-2 lg:col-span-1">
        <button type="button" onclick="document.getElementById('form-tambah').classList.add('hidden')" class="min-h-11 px-5 rounded border border-border-strong font-label">Batal</button>
        <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan Pengguna</button>
      </div>
    </form>
    <?php elseif ($tab==='role'): ?>
    <h3 class="font-headline text-title-lg mb-4">Tambah Role</h3>
    <form method="post" action="<?= e(url('/master/role')) ?>" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <?= csrf_field() ?>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Nama Role</span><input name="nama_role" required placeholder="huruf_kecil_tanpa_spasi" class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5 sm:col-span-2"><span class="text-label-lg font-label">Keterangan</span><input name="keterangan" class="<?= $inputCls ?>"></label>
      <div class="flex justify-end gap-2 sm:col-span-3"><button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan</button></div>
    </form>
    <?php elseif ($tab==='unit'): ?>
    <h3 class="font-headline text-title-lg mb-4">Tambah Unit Kerja</h3>
    <form method="post" action="<?= e(url('/master/unit')) ?>" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <?= csrf_field() ?>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Kode Unit</span><input name="kode_unit" required class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5 sm:col-span-2"><span class="text-label-lg font-label">Nama Unit</span><input name="nama_unit" required class="<?= $inputCls ?>"></label>
      <div class="flex justify-end gap-2 sm:col-span-3"><button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan</button></div>
    </form>
    <?php else: ?>
    <h3 class="font-headline text-title-lg mb-4">Tambah Kategori Surat</h3>
    <form method="post" action="<?= e(url('/master/kategori')) ?>" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <?= csrf_field() ?>
      <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Kode Klasifikasi</span><input name="kode_klasifikasi" required class="<?= $inputCls ?>"></label>
      <label class="flex flex-col gap-1.5 sm:col-span-2"><span class="text-label-lg font-label">Nama Kategori</span><input name="nama_kategori" required class="<?= $inputCls ?>"></label>
      <div class="flex justify-end gap-2 sm:col-span-3"><button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan</button></div>
    </form>
    <?php endif; ?>
  </div>

  <div class="bg-card border border-border rounded-md p-5 lg:p-6">
    <?php if ($tab==='pengguna'): ?>
      <?php if (!$penggunaList): ?><p class="text-body-md text-muted">Tidak ada pengguna ditemukan.</p><?php else: ?>
      <div class="hidden lg:block overflow-x-auto"><table class="w-full text-body-md">
        <thead><tr class="text-left text-label-md text-muted border-b border-border">
          <th class="py-2.5 pr-4 font-label">Nama &amp; Role</th><th class="py-2.5 pr-4 font-label">No. WhatsApp</th>
          <th class="py-2.5 pr-4 font-label">Status</th><th class="py-2.5 font-label">Aksi</th></tr></thead>
        <tbody><?php foreach($penggunaList as $p): ?>
          <tr class="border-b border-border last:border-0">
            <td class="py-3 pr-4"><span class="flex items-center gap-3">
              <span class="w-9 h-9 rounded-full bg-soft-teal text-on-soft-teal flex items-center justify-center font-label text-label-md"><?= e(inisial($p['nama_lengkap'])) ?></span>
              <span><span class="font-label block"><?= e($p['nama_lengkap']) ?></span>
              <span class="text-body-sm text-muted"><?= e(LABEL_ROLE[$p['nama_role']] ?? $p['nama_role']) ?><?= $p['nama_unit'] ? ' • '.e($p['nama_unit']) : '' ?> • @<?= e($p['username']) ?></span></span></span></td>
            <td class="py-3 pr-4 tabular-nums"><?= e($p['no_wa'] ?: '-') ?></td>
            <td class="py-3 pr-4"><?= $p['status_aktif'] ? '<span class="inline-flex px-2.5 py-1 rounded-full bg-status-selesai-bg text-status-selesai-text text-label-md font-label">Aktif</span>' : '<span class="inline-flex px-2.5 py-1 rounded-full bg-surface-subtle text-muted text-label-md font-label">Nonaktif</span>' ?></td>
            <td class="py-3"><span class="flex gap-2">
              <button type="button" onclick="document.getElementById('edit-<?= (int)$p['id_user'] ?>').classList.toggle('hidden')" class="min-h-11 px-4 rounded border border-border-strong font-label">Edit</button>
              <form method="post" action="<?= e(url('/master/pengguna/'.$p['id_user'].'/toggle-aktif')) ?>"><?= csrf_field() ?>
                <button class="min-h-11 px-4 rounded border border-border-strong font-label"><?= $p['status_aktif']?'Nonaktifkan':'Aktifkan' ?></button></form>
            </span></td>
          </tr>
          <tr id="edit-<?= (int)$p['id_user'] ?>" class="hidden border-b border-border bg-surface"><td colspan="4" class="p-4">
            <form method="post" action="<?= e(url('/master/pengguna/'.$p['id_user'])) ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
              <?= csrf_field() ?>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Nama Lengkap</span><input name="nama_lengkap" required value="<?= e($p['nama_lengkap']) ?>" class="<?= $inputCls ?>"></label>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Email</span><input type="email" name="email" value="<?= e($p['email']) ?>" class="<?= $inputCls ?>"></label>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">No. WhatsApp</span><input name="no_wa" value="<?= e($p['no_wa']) ?>" class="<?= $inputCls ?>"></label>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Role</span>
                <select name="id_role" class="<?= $inputCls ?>"><?php foreach($roleList as $r): ?><option value="<?= (int)$r['id_role'] ?>" <?= $p['id_role']==$r['id_role']?'selected':'' ?>><?= e(LABEL_ROLE[$r['nama_role']] ?? $r['nama_role']) ?></option><?php endforeach; ?></select></label>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Unit Kerja</span>
                <select name="id_unit" class="<?= $inputCls ?>"><option value="">-- Pilih unit --</option><?php foreach($unitList as $un): ?><option value="<?= (int)$un['id_unit'] ?>" <?= $p['id_unit']==$un['id_unit']?'selected':'' ?>><?= e($un['nama_unit']) ?></option><?php endforeach; ?></select></label>
              <label class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Password Baru (kosongkan jika tetap)</span><input type="password" name="password" minlength="6" class="<?= $inputCls ?>"></label>
              <div class="flex justify-end"><button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan</button></div>
            </form></td></tr>
        <?php endforeach; ?></tbody></table></div>
      <div class="lg:hidden flex flex-col divide-y divide-border">
        <?php foreach($penggunaList as $p): ?>
        <div class="py-3 flex flex-col gap-1">
          <span class="flex items-center justify-between gap-2"><span class="font-label text-title-md"><?= e($p['nama_lengkap']) ?></span>
          <?= $p['status_aktif'] ? '<span class="inline-flex px-2.5 py-1 rounded-full bg-status-selesai-bg text-status-selesai-text text-label-md font-label">Aktif</span>' : '<span class="inline-flex px-2.5 py-1 rounded-full bg-surface-subtle text-muted text-label-md font-label">Nonaktif</span>' ?></span>
          <span class="text-body-sm text-muted"><?= e(LABEL_ROLE[$p['nama_role']] ?? $p['nama_role']) ?><?= $p['nama_unit'] ? ' • '.e($p['nama_unit']) : '' ?></span>
          <span class="text-body-sm text-muted">WhatsApp: <?= e($p['no_wa'] ?: '-') ?></span>
          <span class="flex gap-2 mt-1">
            <button type="button" onclick="document.getElementById('editm-<?= (int)$p['id_user'] ?>').classList.toggle('hidden')" class="min-h-11 px-4 rounded border border-border-strong font-label">Edit</button>
            <form method="post" action="<?= e(url('/master/pengguna/'.$p['id_user'].'/toggle-aktif')) ?>"><?= csrf_field() ?>
              <button class="min-h-11 px-4 rounded border border-border-strong font-label"><?= $p['status_aktif']?'Nonaktifkan':'Aktifkan' ?></button></form>
          </span>
          <form id="editm-<?= (int)$p['id_user'] ?>" method="post" action="<?= e(url('/master/pengguna/'.$p['id_user'])) ?>" class="hidden flex-col gap-3 mt-2">
            <?= csrf_field() ?>
            <input name="nama_lengkap" required value="<?= e($p['nama_lengkap']) ?>" class="<?= $inputCls ?>" aria-label="Nama lengkap">
            <input type="email" name="email" value="<?= e($p['email']) ?>" class="<?= $inputCls ?>" aria-label="Email">
            <input name="no_wa" value="<?= e($p['no_wa']) ?>" class="<?= $inputCls ?>" aria-label="No WhatsApp">
            <select name="id_role" class="<?= $inputCls ?>"><?php foreach($roleList as $r): ?><option value="<?= (int)$r['id_role'] ?>" <?= $p['id_role']==$r['id_role']?'selected':'' ?>><?= e(LABEL_ROLE[$r['nama_role']] ?? $r['nama_role']) ?></option><?php endforeach; ?></select>
            <select name="id_unit" class="<?= $inputCls ?>"><option value="">-- Pilih unit --</option><?php foreach($unitList as $un): ?><option value="<?= (int)$un['id_unit'] ?>" <?= $p['id_unit']==$un['id_unit']?'selected':'' ?>><?= e($un['nama_unit']) ?></option><?php endforeach; ?></select>
            <input type="password" name="password" minlength="6" placeholder="Password baru (opsional)" class="<?= $inputCls ?>">
            <button class="min-h-11 px-5 rounded bg-primary text-on-primary font-label">Simpan</button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    <?php elseif ($tab==='role'): ?>
      <div class="flex flex-col divide-y divide-border">
      <?php foreach($roleList as $r): ?>
        <div class="py-3 flex flex-col sm:flex-row sm:items-center gap-2">
          <span class="flex-1"><span class="font-label block"><?= e(LABEL_ROLE[$r['nama_role']] ?? $r['nama_role']) ?></span>
          <span class="text-body-sm text-muted"><?= e($r['nama_role']) ?><?= $r['keterangan'] ? ' • '.e($r['keterangan']) : '' ?> • <?= (int)$r['jumlah_pengguna'] ?> pengguna</span></span>
          <form method="post" action="<?= e(url('/master/role/'.$r['id_role'])) ?>" class="flex gap-2"><?= csrf_field() ?>
            <input name="keterangan" value="<?= e($r['keterangan']) ?>" placeholder="Keterangan" class="min-h-11 px-3.5 rounded border border-border-strong">
            <button class="min-h-11 px-4 rounded border border-border-strong font-label">Edit</button></form>
        </div>
      <?php endforeach; ?></div>

    <?php elseif ($tab==='unit'): ?>
      <div class="flex flex-col divide-y divide-border">
      <?php foreach($unitList as $un): ?>
        <div class="py-3 flex flex-col sm:flex-row sm:items-center gap-2">
          <span class="flex-1"><span class="font-label block"><?= e($un['nama_unit']) ?></span>
          <span class="text-body-sm text-muted tabular-nums"><?= e($un['kode_unit']) ?></span></span>
          <form method="post" action="<?= e(url('/master/unit/'.$un['id_unit'])) ?>" class="flex gap-2"><?= csrf_field() ?>
            <input name="kode_unit" required value="<?= e($un['kode_unit']) ?>" class="min-h-11 px-3.5 rounded border border-border-strong w-28">
            <input name="nama_unit" required value="<?= e($un['nama_unit']) ?>" class="min-h-11 px-3.5 rounded border border-border-strong">
            <button class="min-h-11 px-4 rounded border border-border-strong font-label">Edit</button></form>
          <form method="post" action="<?= e(url('/master/unit/'.$un['id_unit'].'/hapus')) ?>" onsubmit="return confirm('Hapus unit kerja ini?')"><?= csrf_field() ?>
            <button class="min-h-11 px-4 rounded border border-error text-error font-label">Hapus</button></form>
        </div>
      <?php endforeach; ?></div>

    <?php else: ?>
      <div class="flex flex-col divide-y divide-border">
      <?php foreach($kategoriList as $k): ?>
        <div class="py-3 flex flex-col sm:flex-row sm:items-center gap-2">
          <span class="flex-1"><span class="font-label block"><?= e($k['nama_kategori']) ?></span>
          <span class="text-body-sm text-muted tabular-nums"><?= e($k['kode_klasifikasi']) ?></span></span>
          <form method="post" action="<?= e(url('/master/kategori/'.$k['id_kategori'])) ?>" class="flex gap-2"><?= csrf_field() ?>
            <input name="kode_klasifikasi" required value="<?= e($k['kode_klasifikasi']) ?>" class="min-h-11 px-3.5 rounded border border-border-strong w-28">
            <input name="nama_kategori" required value="<?= e($k['nama_kategori']) ?>" class="min-h-11 px-3.5 rounded border border-border-strong">
            <button class="min-h-11 px-4 rounded border border-border-strong font-label">Edit</button></form>
          <form method="post" action="<?= e(url('/master/kategori/'.$k['id_kategori'].'/hapus')) ?>" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?>
            <button class="min-h-11 px-4 rounded border border-error text-error font-label">Hapus</button></form>
        </div>
      <?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
