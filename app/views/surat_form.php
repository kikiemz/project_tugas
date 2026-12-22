<?php
$inputCls = 'w-full min-h-11 px-3.5 py-2.5 rounded bg-card border border-border-strong text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none';
$labelCls = 'flex flex-col gap-1.5';
$edit = !empty($surat);
$val = fn($k, $d='') => e(old($k, $surat[$k] ?? $d));
?>
<section class="flex flex-col gap-4">
  <a href="<?= e(url($edit ? '/surat/'.$surat['id_surat'] : '/surat')) ?>" class="inline-flex items-center gap-2 text-label-lg font-label text-primary w-fit">
    <span class="material-symbols-outlined">arrow_back</span><?= $edit ? 'Detail Surat' : 'Daftar Surat' ?>
  </a>
  <form method="post" enctype="multipart/form-data" action="<?= e(url($edit ? '/surat/'.$surat['id_surat'].'/update' : '/surat')) ?>"
        class="bg-card border border-border rounded-md p-5 lg:p-8 flex flex-col gap-6">
    <?= csrf_field() ?>
    <div class="grid grid-cols-2 gap-2 p-1 bg-surface-subtle rounded-md" role="tablist" aria-label="Jenis surat">
      <?php foreach (['masuk'=>'Surat Masuk','keluar'=>'Surat Keluar'] as $j=>$label): ?>
      <label class="cursor-pointer">
        <input type="radio" name="jenis_surat" value="<?= $j ?>" class="peer sr-only" <?= ($val('jenis_surat','masuk')===$j)?'checked':'' ?> <?= $edit?'disabled':'' ?>>
        <span class="min-h-11 flex items-center justify-center rounded font-label text-label-lg text-muted peer-checked:bg-card peer-checked:text-primary peer-checked:shadow-sm"><?= $label ?></span>
      </label>
      <?php endforeach; ?>
    </div>
    <?php if ($edit): ?><input type="hidden" name="jenis_surat" value="<?= e($surat['jenis_surat']) ?>"><?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">No. Agenda (Otomatis)</span>
        <input readonly value="<?= e($surat['no_agenda'] ?? 'Otomatis saat disimpan') ?>" class="<?= $inputCls ?> bg-surface-subtle text-muted tabular-nums"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Tgl Agenda</span>
        <input type="date" name="tgl_agenda" required value="<?= $val('tgl_agenda', date('Y-m-d')) ?>" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">No. Surat</span>
        <input name="no_surat" value="<?= $val('no_surat') ?>" placeholder="Contoh: 421.5/1790-Disdik/2026" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Tgl Surat</span>
        <input type="date" name="tgl_surat" value="<?= $val('tgl_surat') ?>" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Tgl Terima</span>
        <input type="date" name="tgl_terima" value="<?= $val('tgl_terima', date('Y-m-d')) ?>" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Asal Surat</span>
        <input name="asal_surat" value="<?= $val('asal_surat') ?>" placeholder="Instansi pengirim" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Tujuan Surat</span>
        <input name="tujuan_surat" value="<?= $val('tujuan_surat') ?>" placeholder="Instansi / pihak tujuan" class="<?= $inputCls ?>"></label>
      <label class="<?= $labelCls ?> sm:col-span-2"><span class="text-label-lg font-label">Membalas Surat (Opsional)</span>
        <select name="id_surat_asal" class="<?= $inputCls ?>">
          <option value="">-- Pilih surat masuk yang dibalas --</option>
          <?php foreach ($suratMasukList as $sm): ?>
          <option value="<?= (int)$sm['id_surat'] ?>" <?= (string)$val('id_surat_asal')===(string)$sm['id_surat']?'selected':'' ?>><?= e($sm['no_agenda']) ?> — <?= e($sm['perihal']) ?></option>
          <?php endforeach; ?>
        </select></label>
    </div>

    <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Perihal</span>
      <input name="perihal" required value="<?= $val('perihal') ?>" placeholder="Perihal surat" class="<?= $inputCls ?>"></label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Sifat Surat</span>
        <select name="sifat_surat" class="<?= $inputCls ?>">
          <?php foreach (LABEL_SIFAT as $k=>$v): ?><option value="<?= $k ?>" <?= $val('sifat_surat','biasa')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
        </select></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Kategori</span>
        <select name="id_kategori" class="<?= $inputCls ?>">
          <option value="">-- Pilih kategori --</option>
          <?php foreach ($kategoriList as $k): ?><option value="<?= (int)$k['id_kategori'] ?>" <?= (string)$val('id_kategori')===(string)$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
        </select></label>
      <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Unit Tujuan</span>
        <select name="id_unit" class="<?= $inputCls ?>">
          <option value="">-- Pilih unit tujuan --</option>
          <?php foreach ($unitList as $un): ?><option value="<?= (int)$un['id_unit'] ?>" <?= (string)$val('id_unit')===(string)$un['id_unit']?'selected':'' ?>><?= e($un['nama_unit']) ?></option><?php endforeach; ?>
        </select></label>
    </div>

    <div class="flex flex-col gap-2">
      <span class="text-label-lg font-label">Lampiran Scan Surat (PDF / Foto)</span>
      <label id="dropzone" class="border-2 border-dashed border-border-strong rounded-md p-6 flex flex-col items-center gap-2 text-center cursor-pointer hover:border-primary">
        <span class="material-symbols-outlined text-display-lg text-primary">upload_file</span>
        <span class="font-label text-title-md">Seret &amp; lepas file scan di sini</span>
        <span class="text-body-sm text-muted">Format PDF, JPG, atau PNG (maks. 5 MB)</span>
        <span class="flex gap-2 mt-1">
          <span class="min-h-11 px-4 inline-flex items-center rounded bg-primary text-on-primary font-label">Pilih File</span>
          <span class="min-h-11 px-4 inline-flex items-center gap-2 rounded border border-border-strong font-label"><span class="material-symbols-outlined">photo_camera</span>Ambil Foto</span>
        </span>
        <input id="lampiran-input" type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="sr-only">
      </label>
      <ul id="lampiran-list" class="flex flex-col gap-2"></ul>
      <?php if (!empty($lampiranList)): ?>
      <ul class="flex flex-col gap-2">
        <?php foreach ($lampiranList as $l): ?>
        <li class="flex items-center justify-between gap-3 border border-border rounded p-3">
          <span class="text-body-md"><?= e($l['nama_file']) ?> <span class="text-muted text-body-sm"><?= number_format($l['ukuran_kb']/1024,1,',','.') ?> MB</span></span>
          <a href="<?= e(url('/lampiran/'.$l['id_lampiran'].'/unduh')) ?>" class="text-primary font-label text-label-lg">Unduh</a>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>

    <?php if (!$edit): ?>
    <div class="border border-border rounded-md p-4 flex flex-col gap-4 bg-surface">
      <label class="flex items-center justify-between gap-3 cursor-pointer">
        <span class="font-label text-title-md">Teruskan sekarang ke penerima</span>
        <input type="checkbox" name="teruskan" value="1" id="teruskan-toggle" class="w-6 h-6 rounded text-primary focus:ring-primary" <?= old('teruskan')?'checked':'' ?>>
      </label>
      <div id="teruskan-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 <?= old('teruskan')?'':'hidden' ?>">
        <div class="flex flex-col gap-1.5"><span class="text-label-lg font-label">Kanal Notifikasi</span>
          <div class="flex gap-2">
            <?php foreach (['whatsapp'=>'WhatsApp','email'=>'Email'] as $ch=>$label): ?>
            <label class="cursor-pointer flex-1">
              <input type="radio" name="channel" value="<?= $ch ?>" class="peer sr-only" <?= old('channel','whatsapp')===$ch?'checked':'' ?>>
              <span class="min-h-11 flex items-center justify-center rounded border border-border-strong font-label peer-checked:bg-soft-teal peer-checked:text-on-soft-teal peer-checked:border-primary"><?= $label ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <label class="<?= $labelCls ?>"><span class="text-label-lg font-label">Pilih Penerima</span>
          <select name="id_penerima" class="<?= $inputCls ?>">
            <option value="">-- Pilih penerima --</option>
            <?php foreach ($penerimaList as $p): ?>
            <option value="<?= (int)$p['id_user'] ?>" <?= (string)old('id_penerima')===(string)$p['id_user']?'selected':'' ?>><?= e($p['nama_lengkap']) ?> (<?= e(LABEL_ROLE[$p['nama_role']] ?? $p['nama_role']) ?>)</option>
            <?php endforeach; ?>
          </select></label>
      </div>
    </div>
    <?php endif; ?>

    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-2 border-t border-border">
      <a href="<?= e(url($edit ? '/surat/'.$surat['id_surat'] : '/surat')) ?>" class="min-h-11 px-5 inline-flex items-center justify-center rounded border border-border-strong font-label">Batal</a>
      <button class="min-h-11 px-6 inline-flex items-center justify-center rounded bg-primary text-on-primary font-label hover:bg-primary-hover">Simpan</button>
    </div>
  </form>
</section>
<script>
const toggle=document.getElementById('teruskan-toggle');
toggle?.addEventListener('change',()=>document.getElementById('teruskan-fields').classList.toggle('hidden',!toggle.checked));
const input=document.getElementById('lampiran-input'),list=document.getElementById('lampiran-list'),dz=document.getElementById('dropzone');
function tampilFile(){list.innerHTML='';[...input.files].forEach(f=>{const li=document.createElement('li');
  li.className='border border-border rounded p-3 flex flex-col gap-3';
  const head=document.createElement('div');
  head.className='flex items-center justify-between gap-3';
  head.innerHTML='<span class="text-body-md"></span><span class="text-body-sm text-muted"></span>';
  head.children[0].textContent=f.name;
  head.children[1].textContent=(f.size/1048576).toFixed(1).replace('.',',')+' MB • Siap diunggah';
  li.appendChild(head);
  const url=URL.createObjectURL(f);
  if(f.type.startsWith('image/')){const img=document.createElement('img');
    img.src=url;img.alt='Pratinjau scan '+f.name;
    img.className='w-full max-h-96 object-contain rounded border border-border bg-surface';
    li.appendChild(img);}
  else if(f.type==='application/pdf'){const frame=document.createElement('iframe');
    frame.src=url;frame.title='Pratinjau scan '+f.name;
    frame.className='w-full h-96 rounded border border-border bg-surface';
    li.appendChild(frame);}
  list.appendChild(li);});}
input?.addEventListener('change',tampilFile);
['dragover','dragleave','drop'].forEach(ev=>dz?.addEventListener(ev,e=>{e.preventDefault();dz.classList.toggle('border-primary',ev==='dragover');
  if(ev==='drop'&&e.dataTransfer.files.length){input.files=e.dataTransfer.files;tampilFile();}}));
</script>
