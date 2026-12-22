<?php
declare(strict_types=1);

// ---------- Auth ----------
function c_login_form(): void
{
    if (user()) redirect('/');
    view('login', [], 'Masuk');
}
function c_login(): void
{
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $row = q1('SELECT * FROM users WHERE username = ?', [$username]);
    if (!$row || !$row['status_aktif'] || !password_verify($_POST['password'] ?? '', $row['password_hash'])) {
        keep_old(['username' => $username]);
        flash('gagal', 'Username atau password salah, atau akun nonaktif. Hubungi admin TU bila lupa password.');
        redirect('/login');
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$row['id_user'];
    clear_old();
    redirect('/');
}
function c_logout(): void
{
    csrf_check();
    $_SESSION = [];
    session_destroy();
    redirect('/login');
}
function c_akun(): void { $u = require_login(); view('akun', compact('u'), 'Akun Saya', 'akun'); }
function c_akun_update(): void
{
    $u = require_login(); csrf_check();
    $email = trim($_POST['email'] ?? '') ?: null;
    $noWa = trim($_POST['no_wa'] ?? '') ?: null;
    if ($email && qv('SELECT COUNT(*) FROM users WHERE email = ? AND id_user <> ?', [$email, $u['id_user']])) {
        flash('gagal', 'Email sudah dipakai pengguna lain.'); redirect('/akun');
    }
    run('UPDATE users SET email = ?, no_wa = ? WHERE id_user = ?', [$email, $noWa, $u['id_user']]);
    if (!empty($_POST['password_baru'])) {
        $row = q1('SELECT password_hash FROM users WHERE id_user = ?', [$u['id_user']]);
        if (!password_verify($_POST['password_lama'] ?? '', $row['password_hash'])) {
            flash('gagal', 'Password saat ini salah.'); redirect('/akun');
        }
        run('UPDATE users SET password_hash = ? WHERE id_user = ?',
            [password_hash($_POST['password_baru'], PASSWORD_DEFAULT), $u['id_user']]);
    }
    flash('sukses', 'Akun berhasil diperbarui.');
    redirect('/akun');
}

// ---------- Dashboard ----------
function c_dashboard(): void
{
    $u = require_login();
    $bulanIni = "YEAR(tgl_agenda)=YEAR(CURDATE()) AND MONTH(tgl_agenda)=MONTH(CURDATE())";
    $masukBulanIni = (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='masuk' AND $bulanIni");
    $keluarBulanIni = (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='keluar' AND $bulanIni");
    $masukMingguIni = (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='masuk' AND tgl_agenda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $keluarBalasan = (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='keluar' AND id_surat_asal IS NOT NULL AND $bulanIni");
    $keluarArsip = $keluarBulanIni - $keluarBalasan;
    $belumTindak = (int)qv("SELECT COUNT(*) FROM disposisi WHERE status_tindak_lanjut <> 'selesai'");
    $mendesak = (int)qv("SELECT COUNT(*) FROM disposisi WHERE status_tindak_lanjut <> 'selesai' AND batas_waktu IS NOT NULL AND batas_waktu <= DATE_ADD(CURDATE(), INTERVAL 2 DAY)");
    $disposisiAktif = $belumTindak;
    $disposisiDikerjakan = (int)qv("SELECT COUNT(*) FROM disposisi WHERE status_tindak_lanjut='sedang_dikerjakan'");
    $perMinggu = [];
    for ($i = 3; $i >= 0; $i--) {
        $perMinggu[] = [
            'masuk' => (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='masuk' AND tgl_agenda BETWEEN DATE_SUB(CURDATE(), INTERVAL ? DAY) AND DATE_SUB(CURDATE(), INTERVAL ? DAY)", [$i*7+6, $i*7]),
            'keluar' => (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='keluar' AND tgl_agenda BETWEEN DATE_SUB(CURDATE(), INTERVAL ? DAY) AND DATE_SUB(CURDATE(), INTERVAL ? DAY)", [$i*7+6, $i*7]),
        ];
    }
    $terbaru = q('SELECT * FROM surat ORDER BY tgl_agenda DESC, id_surat DESC LIMIT 5');
    $perluTindak = q("SELECT d.*, s.perihal, s.no_agenda, p.nama_lengkap AS nama_penerima
                      FROM disposisi d JOIN surat s ON s.id_surat=d.id_surat JOIN users p ON p.id_user=d.id_penerima
                      WHERE d.status_tindak_lanjut <> 'selesai'
                      ORDER BY (d.batas_waktu IS NULL), d.batas_waktu ASC LIMIT 5");
    view('dashboard', compact('u','masukBulanIni','keluarBulanIni','masukMingguIni','keluarArsip','keluarBalasan',
        'belumTindak','mendesak','disposisiAktif','disposisiDikerjakan','perMinggu','terbaru','perluTindak'), 'Dashboard', 'dashboard');
}

// ---------- Surat ----------
function filter_surat(): array
{
    $q = trim($_GET['q'] ?? ''); $jenis = $_GET['jenis'] ?? ''; $status = $_GET['status'] ?? '';
    $kategori = $_GET['kategori'] ?? ''; $tab = $_GET['tab'] ?? 'semua';
    $where = []; $params = [];
    if ($q !== '') {
        $where[] = '(s.no_agenda LIKE ? OR s.no_surat LIKE ? OR s.perihal LIKE ? OR s.asal_surat LIKE ? OR s.tujuan_surat LIKE ?)';
        array_push($params, ...array_fill(0, 5, "%$q%"));
    }
    if (in_array($jenis, ['masuk','keluar'], true)) { $where[] = 's.jenis_surat = ?'; $params[] = $jenis; }
    if (isset(LABEL_STATUS[$status])) { $where[] = 's.status_surat = ?'; $params[] = $status; }
    if ($kategori !== '') { $where[] = 's.id_kategori = ?'; $params[] = (int)$kategori; }
    if ($tab === 'masuk') $where[] = "s.jenis_surat='masuk'";
    if ($tab === 'keluar') $where[] = "s.jenis_surat='keluar'";
    if ($tab === 'belum') $where[] = "s.status_surat <> 'selesai'";
    return [$q, $jenis, $status, $kategori, $tab, $where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
}
function c_surat_list(): void
{
    $u = require_login();
    [$q, $jenis, $status, $kategori, $tab, $whereSql, $params] = filter_surat();
    $perHalaman = 10;
    $halaman = max(1, (int)($_GET['halaman'] ?? 1));
    $total = (int)qv("SELECT COUNT(*) FROM surat s $whereSql", $params);
    $suratList = q("SELECT s.* FROM surat s $whereSql ORDER BY s.tgl_agenda DESC, s.id_surat DESC LIMIT $perHalaman OFFSET " . (($halaman-1)*$perHalaman), $params);
    $kategoriList = q('SELECT * FROM kategori_surat ORDER BY nama_kategori');
    view('surat_list', compact('u','q','jenis','status','kategori','tab','suratList','kategoriList','total','halaman','perHalaman'), 'Daftar Surat', 'surat');
}
function c_surat_export(): void
{
    require_login();
    [, , , , , $whereSql, $params] = filter_surat();
    $rows = q("SELECT s.no_agenda, s.tgl_agenda, s.jenis_surat, s.asal_surat, s.tujuan_surat, s.perihal, s.status_surat
               FROM surat s $whereSql ORDER BY s.tgl_agenda DESC", $params);
    $data = array_map(fn($s) => [$s['no_agenda'], tgl_id($s['tgl_agenda']), $s['jenis_surat'],
        $s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat'], $s['perihal'], LABEL_STATUS[$s['status_surat']]], $rows);
    export_xlsx('daftar-surat.xlsx', ['No. Agenda','Tanggal','Jenis','Asal / Tujuan','Perihal','Status'], $data);
}
function data_form_surat(): array
{
    return [
        'kategoriList' => q('SELECT * FROM kategori_surat ORDER BY nama_kategori'),
        'unitList' => q('SELECT * FROM unit_kerja ORDER BY nama_unit'),
        'suratMasukList' => q("SELECT id_surat, no_agenda, perihal FROM surat WHERE jenis_surat='masuk' ORDER BY tgl_agenda DESC LIMIT 100"),
        'penerimaList' => q("SELECT u.id_user, u.nama_lengkap, r.nama_role FROM users u JOIN roles r ON r.id_role=u.id_role WHERE u.status_aktif=1 ORDER BY u.nama_lengkap"),
    ];
}
function c_surat_baru(): void
{
    $u = require_can('catat_surat');
    view('surat_form', array_merge(compact('u'), data_form_surat(), ['surat'=>null,'lampiranList'=>[]]), 'Catat Surat', 'surat');
}
function validasi_surat(array $in): array
{
    $errors = [];
    if (!in_array($in['jenis_surat'] ?? '', ['masuk','keluar'], true)) $errors[] = 'Jenis surat tidak valid.';
    if (trim($in['perihal'] ?? '') === '') $errors[] = 'Perihal wajib diisi.';
    if (empty($in['tgl_agenda']) || !strtotime($in['tgl_agenda'])) $errors[] = 'Tanggal agenda wajib diisi.';
    return $errors;
}
function c_surat_simpan(): void
{
    $u = require_can('catat_surat'); csrf_check();
    $errors = validasi_surat($_POST);
    if ($errors) { keep_old($_POST); flash('gagal', implode(' ', $errors)); redirect('/surat/baru'); }
    db()->beginTransaction();
    try {
        $noAgenda = buat_no_agenda($_POST['jenis_surat'], $_POST['tgl_agenda']);
        run('INSERT INTO surat (jenis_surat,id_kategori,id_unit,id_penginput,id_surat_asal,no_agenda,tgl_agenda,no_surat,tgl_surat,tgl_terima,asal_surat,tujuan_surat,perihal,sifat_surat,status_surat)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $_POST['jenis_surat'], $_POST['id_kategori'] ?: null, $_POST['id_unit'] ?: null, $u['id_user'],
            $_POST['id_surat_asal'] ?: null, $noAgenda, $_POST['tgl_agenda'], trim($_POST['no_surat'] ?? '') ?: null,
            $_POST['tgl_surat'] ?: null, $_POST['tgl_terima'] ?: null,
            trim($_POST['asal_surat'] ?? '') ?: null, trim($_POST['tujuan_surat'] ?? '') ?: null,
            trim($_POST['perihal']), $_POST['sifat_surat'] ?? 'biasa', 'baru',
        ]);
        $idSurat = (int)db()->lastInsertId();
        $uploadErrors = simpan_lampiran($idSurat, $_FILES['lampiran'] ?? []);
        db()->commit();
        lepas_kunci_agenda($_POST['jenis_surat'], $_POST['tgl_agenda']);
    } catch (Throwable $ex) {
        db()->rollBack();
        lepas_kunci_agenda($_POST['jenis_surat'], $_POST['tgl_agenda']);
        keep_old($_POST); flash('gagal', 'Gagal menyimpan surat: ' . $ex->getMessage()); redirect('/surat/baru');
    }
    clear_old();
    $pesan = "Surat berhasil disimpan. No. Agenda $noAgenda telah dicatat";
    if (!empty($_POST['teruskan']) && !empty($_POST['id_penerima'])) {
        teruskan_surat($idSurat, (int)$_POST['id_penerima'], $_POST['channel'] ?? 'whatsapp', null, $u);
        $pesan .= ' dan notifikasi dikirim ke penerima.';
    } else $pesan .= '.';
    flash($uploadErrors ? 'gagal' : 'sukses', $pesan . ($uploadErrors ? ' ' . implode(' ', $uploadErrors) : ''));
    redirect('/surat/' . $idSurat);
}
function ambil_surat(int $id): array
{
    $s = q1('SELECT s.*, k.nama_kategori, un.nama_unit, p.nama_lengkap AS nama_penginput, asal.no_agenda AS no_agenda_asal
             FROM surat s LEFT JOIN kategori_surat k ON k.id_kategori=s.id_kategori
             LEFT JOIN unit_kerja un ON un.id_unit=s.id_unit
             JOIN users p ON p.id_user=s.id_penginput
             LEFT JOIN surat asal ON asal.id_surat=s.id_surat_asal WHERE s.id_surat = ?', [$id]);
    if (!$s) { http_response_code(404); view('error', ['judul'=>'Surat tidak ditemukan','pesan'=>'Data surat yang dicari tidak ada.'], 'Tidak Ditemukan'); exit; }
    return $s;
}
function c_surat_detail(int $id): void
{
    $u = require_login();
    $surat = ambil_surat($id);
    $lampiranList = q('SELECT * FROM lampiran WHERE id_surat = ? ORDER BY tgl_upload', [$id]);
    $disposisiList = q('SELECT d.*, pb.nama_lengkap AS nama_pemberi, pn.nama_lengkap AS nama_penerima
                        FROM disposisi d JOIN users pb ON pb.id_user=d.id_pemberi JOIN users pn ON pn.id_user=d.id_penerima
                        WHERE d.id_surat = ? ORDER BY d.tgl_disposisi DESC', [$id]);
    $notifikasiList = q('SELECT * FROM notifikasi WHERE id_surat = ? ORDER BY id_notifikasi DESC', [$id]);
    $balasanList = q('SELECT id_surat, no_agenda, perihal FROM surat WHERE id_surat_asal = ?', [$id]);
    $penerimaList = data_form_surat()['penerimaList'];
    $linimasa = [];
    foreach (array_reverse($disposisiList) as $d) {
        $linimasa[] = ['judul' => $d['instruksi'] === 'untuk_diketahui' ? 'Diteruskan ke ' . $d['nama_penerima'] : 'Disposisi Diberikan',
            'keterangan' => $d['nama_pemberi'], 'waktu' => $d['tgl_disposisi']];
        if ($d['tgl_selesai']) $linimasa[] = ['judul'=>'Tindak Lanjut Selesai','keterangan'=>$d['nama_penerima'],'waktu'=>$d['tgl_selesai']];
    }
    $linimasa[] = ['judul'=>'Dicatat di Sistem Arsip','keterangan'=>$surat['nama_penginput'] . ' (Petugas TU)','waktu'=>$surat['tgl_agenda'] . ' 09:30:00'];
    if ($surat['tgl_terima']) $linimasa[] = ['judul'=>'Surat Diterima Fisik','keterangan'=>'Loket Tata Usaha','waktu'=>$surat['tgl_terima'] . ' 09:15:00'];
    usort($linimasa, fn($a,$b) => strcmp($b['waktu'], $a['waktu']));
    view('surat_detail', compact('u','surat','lampiranList','disposisiList','notifikasiList','balasanList','penerimaList','linimasa'), 'Detail Surat', 'surat');
}
function c_surat_edit(int $id): void
{
    $u = require_can('catat_surat');
    $surat = ambil_surat($id);
    $lampiranList = q('SELECT * FROM lampiran WHERE id_surat = ?', [$id]);
    view('surat_form', array_merge(compact('u','surat','lampiranList'), data_form_surat()), 'Edit Surat', 'surat');
}
function c_surat_update(int $id): void
{
    require_can('catat_surat'); csrf_check();
    ambil_surat($id);
    $errors = validasi_surat($_POST);
    if ($errors) { keep_old($_POST); flash('gagal', implode(' ', $errors)); redirect('/surat/'.$id.'/edit'); }
    run('UPDATE surat SET id_kategori=?,id_unit=?,id_surat_asal=?,tgl_agenda=?,no_surat=?,tgl_surat=?,tgl_terima=?,asal_surat=?,tujuan_surat=?,perihal=?,sifat_surat=? WHERE id_surat=?', [
        $_POST['id_kategori'] ?: null, $_POST['id_unit'] ?: null, $_POST['id_surat_asal'] ?: null, $_POST['tgl_agenda'],
        trim($_POST['no_surat'] ?? '') ?: null, $_POST['tgl_surat'] ?: null, $_POST['tgl_terima'] ?: null,
        trim($_POST['asal_surat'] ?? '') ?: null, trim($_POST['tujuan_surat'] ?? '') ?: null,
        trim($_POST['perihal']), $_POST['sifat_surat'] ?? 'biasa', $id,
    ]);
    $uploadErrors = simpan_lampiran($id, $_FILES['lampiran'] ?? []);
    clear_old();
    flash($uploadErrors ? 'gagal' : 'sukses', 'Surat berhasil diperbarui.' . ($uploadErrors ? ' ' . implode(' ', $uploadErrors) : ''));
    redirect('/surat/' . $id);
}
function c_surat_hapus(int $id): void
{
    require_can('catat_surat'); csrf_check();
    $s = ambil_surat($id);
    foreach (q('SELECT path_file FROM lampiran WHERE id_surat = ?', [$id]) as $l) {
        @unlink(BASE_PATH . '/storage/uploads/' . basename($l['path_file']));
    }
    run('DELETE FROM surat WHERE id_surat = ?', [$id]);
    flash('sukses', 'Surat ' . $s['no_agenda'] . ' berhasil dihapus.');
    redirect('/surat');
}
function c_surat_selesai(int $id): void
{
    require_login(); csrf_check();
    ambil_surat($id);
    run("UPDATE surat SET status_surat='selesai' WHERE id_surat = ?", [$id]);
    run("UPDATE disposisi SET status_tindak_lanjut='selesai', tgl_selesai=NOW() WHERE id_surat = ? AND status_tindak_lanjut <> 'selesai'", [$id]);
    flash('sukses', 'Surat ditandai selesai.');
    redirect('/surat/' . $id);
}
function teruskan_surat(int $idSurat, int $idPenerima, string $channel, ?string $catatan, array $pemberi): void
{
    $surat = ambil_surat($idSurat);
    $penerima = q1('SELECT * FROM users WHERE id_user = ? AND status_aktif = 1', [$idPenerima]);
    if (!$penerima) return;
    run("INSERT INTO disposisi (id_surat,id_pemberi,id_penerima,instruksi,catatan) VALUES (?,?,?,'untuk_diketahui',?)",
        [$idSurat, $pemberi['id_user'], $idPenerima, $catatan]);
    if ($surat['status_surat'] === 'baru') run("UPDATE surat SET status_surat='diteruskan' WHERE id_surat = ?", [$idSurat]);
    kirim_notifikasi($idSurat, $penerima, $channel, pesan_surat($surat, 'teruskan'));
}
function c_surat_teruskan(int $id): void
{
    $u = require_can('teruskan'); csrf_check();
    if (empty($_POST['id_penerima'])) { flash('gagal', 'Pilih penerima terlebih dahulu.'); redirect('/surat/'.$id); }
    teruskan_surat($id, (int)$_POST['id_penerima'], $_POST['channel'] ?? 'whatsapp', trim($_POST['catatan'] ?? '') ?: null, $u);
    flash('sukses', 'Surat berhasil diteruskan dan notifikasi dikirim ke penerima.');
    redirect('/surat/' . $id);
}
function c_surat_cetak(int $id): void
{
    require_login();
    $surat = ambil_surat($id);
    $disposisiList = q('SELECT d.*, pb.nama_lengkap AS nama_pemberi, pn.nama_lengkap AS nama_penerima
                        FROM disposisi d JOIN users pb ON pb.id_user=d.id_pemberi JOIN users pn ON pn.id_user=d.id_penerima
                        WHERE d.id_surat = ? ORDER BY d.tgl_disposisi', [$id]);
    view('print_surat', compact('surat','disposisiList'), 'Cetak Surat');
}
function c_lampiran_unduh(int $id): void
{
    require_login();
    $l = q1('SELECT * FROM lampiran WHERE id_lampiran = ?', [$id]);
    $path = null;
    if ($l) {
        $dirs = array_filter([env('UPLOAD_DIR'), BASE_PATH . '/storage/uploads', sys_get_temp_dir() . '/arsip-uploads']);
        foreach ($dirs as $dir) {
            $candidate = rtrim($dir, '/') . '/' . basename($l['path_file']);
            if (is_file($candidate)) { $path = $candidate; break; }
        }
    }
    if (!$l || !$path) { http_response_code(404); exit('Lampiran tidak ditemukan.'); }
    $inline = isset($_GET['inline']);
    header('Content-Type: ' . $l['tipe_file']);
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . basename($l['nama_file']) . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path); exit;
}

// ---------- Disposisi ----------
function c_disposisi_form(int $idSurat): void
{
    $u = require_can('disposisi');
    $surat = ambil_surat($idSurat);
    $penerimaList = q("SELECT u.id_user, u.nama_lengkap, r.nama_role, un.nama_unit FROM users u
                       JOIN roles r ON r.id_role=u.id_role LEFT JOIN unit_kerja un ON un.id_unit=u.id_unit
                       WHERE u.status_aktif=1 AND u.id_user <> ? ORDER BY u.nama_lengkap", [$u['id_user']]);
    view('disposisi_form', compact('u','surat','penerimaList'), 'Beri Disposisi', 'disposisi');
}
function c_disposisi_simpan(): void
{
    $u = require_can('disposisi'); csrf_check();
    $idSurat = (int)($_POST['id_surat'] ?? 0);
    $surat = ambil_surat($idSurat);
    $penerimaIds = array_filter(array_map('intval', $_POST['id_penerima'] ?? []));
    if (!$penerimaIds) { keep_old($_POST); flash('gagal', 'Pilih minimal satu penerima disposisi.'); redirect('/surat/'.$idSurat.'/disposisi'); }
    $instruksi = isset(LABEL_INSTRUKSI[$_POST['instruksi'] ?? '']) ? $_POST['instruksi'] : 'untuk_diketahui';
    foreach ($penerimaIds as $idPenerima) {
        run('INSERT INTO disposisi (id_surat,id_pemberi,id_penerima,instruksi,catatan,batas_waktu) VALUES (?,?,?,?,?,?)',
            [$idSurat, $u['id_user'], $idPenerima, $instruksi, trim($_POST['catatan'] ?? '') ?: null, $_POST['batas_waktu'] ?: null]);
        $penerima = q1('SELECT * FROM users WHERE id_user = ?', [$idPenerima]);
        if ($penerima) kirim_notifikasi($idSurat, $penerima, $_POST['channel'] ?? 'whatsapp',
            pesan_surat($surat, 'disposisi', $_POST['batas_waktu'] ?: null));
    }
    run("UPDATE surat SET status_surat='disposisi' WHERE id_surat = ? AND status_surat <> 'selesai'", [$idSurat]);
    clear_old();
    flash('sukses', 'Disposisi berhasil dikirim ke ' . count($penerimaIds) . ' penerima.');
    redirect('/surat/' . $idSurat);
}
function c_disposisi_list(): void
{
    $u = require_login();
    $tab = in_array($_GET['tab'] ?? '', ['masuk','diberikan','selesai'], true) ? $_GET['tab'] : 'masuk';
    $q = trim($_GET['q'] ?? ''); $status = $_GET['status'] ?? ''; $batas = $_GET['batas'] ?? '';
    $where = []; $params = [];
    if ($tab === 'masuk') { $where[] = "d.id_penerima = ? AND d.status_tindak_lanjut <> 'selesai'"; $params[] = $u['id_user']; }
    if ($tab === 'diberikan') { $where[] = 'd.id_pemberi = ?'; $params[] = $u['id_user']; }
    if ($tab === 'selesai') { $where[] = "(d.id_penerima = ? OR d.id_pemberi = ?) AND d.status_tindak_lanjut = 'selesai'"; array_push($params, $u['id_user'], $u['id_user']); }
    if ($q !== '') { $where[] = 's.perihal LIKE ?'; $params[] = "%$q%"; }
    if (isset(LABEL_TINDAK[$status])) { $where[] = 'd.status_tindak_lanjut = ?'; $params[] = $status; }
    if ($batas === 'terlambat') $where[] = "d.batas_waktu < CURDATE() AND d.status_tindak_lanjut <> 'selesai'";
    if ($batas === 'minggu_ini') $where[] = 'd.batas_waktu BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)';
    $disposisiList = q('SELECT d.*, s.perihal, s.no_agenda, s.asal_surat, pb.nama_lengkap AS nama_pemberi, pn.nama_lengkap AS nama_penerima
                        FROM disposisi d JOIN surat s ON s.id_surat=d.id_surat
                        JOIN users pb ON pb.id_user=d.id_pemberi JOIN users pn ON pn.id_user=d.id_penerima
                        WHERE ' . implode(' AND ', $where) . ' ORDER BY (d.batas_waktu IS NULL), d.batas_waktu ASC, d.tgl_disposisi DESC', $params);
    $jumlahMasuk = (int)qv("SELECT COUNT(*) FROM disposisi WHERE id_penerima = ? AND status_tindak_lanjut <> 'selesai'", [$u['id_user']]);
    $detail = null;
    $detailId = (int)($_GET['detail'] ?? ($disposisiList[0]['id_disposisi'] ?? 0));
    if ($detailId) {
        $detail = q1('SELECT d.*, s.perihal, s.no_agenda, s.asal_surat, pb.nama_lengkap AS nama_pemberi, pn.nama_lengkap AS nama_penerima, r.nama_role AS role_pemberi
                      FROM disposisi d JOIN surat s ON s.id_surat=d.id_surat
                      JOIN users pb ON pb.id_user=d.id_pemberi JOIN users pn ON pn.id_user=d.id_penerima
                      JOIN roles r ON r.id_role=pb.id_role WHERE d.id_disposisi = ?', [$detailId]);
        // Membuka detail = sudah dibaca
        if ($detail && isset($_GET['detail']) && (int)$detail['id_penerima'] === (int)$u['id_user'] && $detail['status_tindak_lanjut'] === 'belum_dibaca') {
            run("UPDATE disposisi SET status_tindak_lanjut='sedang_dikerjakan' WHERE id_disposisi = ?", [$detailId]);
            $detail['status_tindak_lanjut'] = 'sedang_dikerjakan';
        }
    }
    view('disposisi_list', compact('u','tab','q','status','batas','disposisiList','jumlahMasuk','detail'), 'Disposisi', 'disposisi');
}
function c_disposisi_status(int $id): void
{
    $u = require_login(); csrf_check();
    $d = q1('SELECT * FROM disposisi WHERE id_disposisi = ?', [$id]);
    if (!$d) { flash('gagal', 'Disposisi tidak ditemukan.'); redirect('/disposisi'); }
    if ((int)$d['id_penerima'] !== (int)$u['id_user'] && !can('disposisi', $u) && $u['nama_role'] !== 'petugas_tu') {
        flash('gagal', 'Anda tidak berhak memperbarui disposisi ini.'); redirect('/disposisi');
    }
    $status = $_POST['status_tindak_lanjut'] ?? '';
    if (!isset(LABEL_TINDAK[$status])) { flash('gagal', 'Status tidak valid.'); redirect('/disposisi'); }
    $catatanBaru = trim($_POST['catatan'] ?? '');
    $catatan = $catatanBaru === '' ? $d['catatan']
        : trim(($d['catatan'] ? $d['catatan'] . "\n" : '') . 'Tindak lanjut: ' . $catatanBaru);
    run('UPDATE disposisi SET status_tindak_lanjut = ?, catatan = ?, tgl_selesai = ? WHERE id_disposisi = ?',
        [$status, $catatan, $status === 'selesai' ? date('Y-m-d H:i:s') : null, $id]);
    if ($status === 'selesai' && !(int)qv("SELECT COUNT(*) FROM disposisi WHERE id_surat = ? AND status_tindak_lanjut <> 'selesai'", [$d['id_surat']])) {
        run("UPDATE surat SET status_surat='selesai' WHERE id_surat = ?", [$d['id_surat']]);
    }
    flash('sukses', 'Status tindak lanjut berhasil diperbarui.');
    redirect('/disposisi?tab=masuk&detail=' . $id);
}
function c_notifikasi_kirim_ulang(int $id): void
{
    require_login(); csrf_check();
    $n = q1('SELECT n.*, s.* FROM notifikasi n JOIN surat s ON s.id_surat=n.id_surat WHERE n.id_notifikasi = ?', [$id]);
    if (!$n) { flash('gagal', 'Notifikasi tidak ditemukan.'); redirect('/surat'); }
    $pesan = pesan_surat($n, 'teruskan');
    $ok = $n['channel'] === 'whatsapp' ? kirim_wa($n['tujuan_kontak'], $pesan) : kirim_email($n['tujuan_kontak'], $pesan);
    run('UPDATE notifikasi SET status_kirim = ?, tgl_kirim = NOW() WHERE id_notifikasi = ?', [$ok ? 'terkirim' : 'gagal', $id]);
    flash($ok ? 'sukses' : 'gagal', $ok ? 'Notifikasi berhasil dikirim ulang.' : 'Notifikasi masih gagal. Periksa konfigurasi gateway WhatsApp/SMTP di .env.');
    redirect('/surat/' . $n['id_surat']);
}

// ---------- Rekap ----------
function data_rekap(): array
{
    $bulan = min(12, max(1, (int)($_GET['bulan'] ?? date('n'))));
    $tahun = (int)($_GET['tahun'] ?? date('Y'));
    $jenis = in_array($_GET['jenis'] ?? '', ['masuk','keluar'], true) ? $_GET['jenis'] : '';
    $where = 'MONTH(tgl_agenda) = ? AND YEAR(tgl_agenda) = ?'; $params = [$bulan, $tahun];
    if ($jenis) { $where .= ' AND jenis_surat = ?'; $params[] = $jenis; }
    return [
        'bulan' => $bulan, 'tahun' => $tahun, 'jenis' => $jenis,
        'totalMasuk' => (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='masuk' AND MONTH(tgl_agenda)=? AND YEAR(tgl_agenda)=?", [$bulan,$tahun]),
        'totalKeluar' => (int)qv("SELECT COUNT(*) FROM surat WHERE jenis_surat='keluar' AND MONTH(tgl_agenda)=? AND YEAR(tgl_agenda)=?", [$bulan,$tahun]),
        'totalSelesai' => (int)qv("SELECT COUNT(*) FROM surat WHERE status_surat='selesai' AND $where", $params),
        'totalBelum' => (int)qv("SELECT COUNT(*) FROM surat WHERE status_surat <> 'selesai' AND $where", $params),
        'distribusi' => q("SELECT COALESCE(k.nama_kategori,'Tanpa Kategori') AS nama_kategori, COUNT(*) AS jumlah
                           FROM surat s LEFT JOIN kategori_surat k ON k.id_kategori=s.id_kategori
                           WHERE MONTH(s.tgl_agenda)=? AND YEAR(s.tgl_agenda)=? " . ($jenis ? 'AND s.jenis_surat=?' : '') . '
                           GROUP BY nama_kategori ORDER BY jumlah DESC', $params),
        'suratList' => q("SELECT * FROM surat WHERE $where ORDER BY tgl_agenda DESC, id_surat DESC", $params),
    ];
}
function c_rekap(): void
{
    $u = require_can('rekap');
    view('rekap', array_merge(compact('u'), data_rekap()), 'Rekap Bulanan', 'rekap');
}
function c_rekap_export(): void
{
    require_can('rekap');
    $d = data_rekap();
    $rows = array_map(fn($s) => [$s['no_agenda'], tgl_id($s['tgl_agenda']), $s['jenis_surat'],
        $s['jenis_surat']==='masuk' ? $s['asal_surat'] : $s['tujuan_surat'], $s['perihal'], LABEL_STATUS[$s['status_surat']]], $d['suratList']);
    export_xlsx('rekap-surat-' . $d['tahun'] . '-' . sprintf('%02d', $d['bulan']) . '.xlsx',
        ['No. Agenda','Tanggal','Jenis','Asal / Tujuan','Perihal','Status'], $rows);
}
function c_rekap_cetak(): void
{
    require_can('rekap');
    view('print_rekap', data_rekap(), 'Rekap Bulanan');
}

// ---------- Data Master ----------
function c_master(): void
{
    $u = require_can('master');
    $tab = in_array($_GET['tab'] ?? '', ['pengguna','role','unit','kategori'], true) ? $_GET['tab'] : 'pengguna';
    $q = trim($_GET['q'] ?? '');
    $penggunaList = q("SELECT u.*, r.nama_role, un.nama_unit FROM users u JOIN roles r ON r.id_role=u.id_role
                       LEFT JOIN unit_kerja un ON un.id_unit=u.id_unit
                       WHERE u.nama_lengkap LIKE ? OR u.username LIKE ? ORDER BY u.nama_lengkap", ["%$q%","%$q%"]);
    $roleList = q('SELECT r.*, COUNT(u.id_user) AS jumlah_pengguna FROM roles r LEFT JOIN users u ON u.id_role=r.id_role GROUP BY r.id_role ORDER BY r.id_role');
    $unitList = q('SELECT * FROM unit_kerja WHERE nama_unit LIKE ? OR kode_unit LIKE ? ORDER BY nama_unit', ["%$q%","%$q%"]);
    $kategoriList = q('SELECT * FROM kategori_surat WHERE nama_kategori LIKE ? OR kode_klasifikasi LIKE ? ORDER BY nama_kategori', ["%$q%","%$q%"]);
    view('master', compact('u','tab','q','penggunaList','roleList','unitList','kategoriList'), 'Data Master', 'master');
}
function c_master_pengguna_simpan(): void
{
    require_can('master'); csrf_check();
    try {
        run('INSERT INTO users (id_role,id_unit,nama_lengkap,username,password_hash,email,no_wa,status_aktif) VALUES (?,?,?,?,?,?,?,?)', [
            (int)$_POST['id_role'], $_POST['id_unit'] ?: null, trim($_POST['nama_lengkap']), trim($_POST['username']),
            password_hash($_POST['password'], PASSWORD_DEFAULT), trim($_POST['email'] ?? '') ?: null,
            trim($_POST['no_wa'] ?? '') ?: null, !empty($_POST['status_aktif']) ? 1 : 0,
        ]);
        flash('sukses', 'Pengguna berhasil ditambahkan.');
    } catch (PDOException) { flash('gagal', 'Username atau email sudah dipakai.'); }
    redirect('/master?tab=pengguna');
}
function c_master_pengguna_update(int $id): void
{
    require_can('master'); csrf_check();
    try {
        run('UPDATE users SET id_role=?,id_unit=?,nama_lengkap=?,email=?,no_wa=? WHERE id_user=?', [
            (int)$_POST['id_role'], $_POST['id_unit'] ?: null, trim($_POST['nama_lengkap']),
            trim($_POST['email'] ?? '') ?: null, trim($_POST['no_wa'] ?? '') ?: null, $id,
        ]);
        if (!empty($_POST['password'])) {
            run('UPDATE users SET password_hash=? WHERE id_user=?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $id]);
        }
        flash('sukses', 'Pengguna berhasil diperbarui.');
    } catch (PDOException) { flash('gagal', 'Email sudah dipakai pengguna lain.'); }
    redirect('/master?tab=pengguna');
}
function c_master_pengguna_toggle(int $id): void
{
    $u = require_can('master'); csrf_check();
    if ($id === (int)$u['id_user']) { flash('gagal', 'Tidak bisa menonaktifkan akun sendiri.'); redirect('/master?tab=pengguna'); }
    run('UPDATE users SET status_aktif = 1 - status_aktif WHERE id_user = ?', [$id]);
    flash('sukses', 'Status pengguna berhasil diubah.');
    redirect('/master?tab=pengguna');
}
function c_master_role_simpan(): void
{
    require_can('master'); csrf_check();
    $nama = preg_replace('/[^a-z0-9_]/', '_', strtolower(trim($_POST['nama_role'] ?? '')));
    try {
        run('INSERT INTO roles (nama_role,keterangan) VALUES (?,?)', [$nama, trim($_POST['keterangan'] ?? '') ?: null]);
        flash('sukses', 'Role berhasil ditambahkan.');
    } catch (PDOException) { flash('gagal', 'Nama role sudah ada.'); }
    redirect('/master?tab=role');
}
function c_master_role_update(int $id): void
{
    require_can('master'); csrf_check();
    run('UPDATE roles SET keterangan=? WHERE id_role=?', [trim($_POST['keterangan'] ?? '') ?: null, $id]);
    flash('sukses', 'Role berhasil diperbarui.');
    redirect('/master?tab=role');
}
function c_master_unit_simpan(): void
{
    require_can('master'); csrf_check();
    try {
        run('INSERT INTO unit_kerja (kode_unit,nama_unit) VALUES (?,?)', [trim($_POST['kode_unit']), trim($_POST['nama_unit'])]);
        flash('sukses', 'Unit kerja berhasil ditambahkan.');
    } catch (PDOException) { flash('gagal', 'Kode unit sudah ada.'); }
    redirect('/master?tab=unit');
}
function c_master_unit_update(int $id): void
{
    require_can('master'); csrf_check();
    try {
        run('UPDATE unit_kerja SET kode_unit=?,nama_unit=? WHERE id_unit=?', [trim($_POST['kode_unit']), trim($_POST['nama_unit']), $id]);
        flash('sukses', 'Unit kerja berhasil diperbarui.');
    } catch (PDOException) { flash('gagal', 'Kode unit sudah ada.'); }
    redirect('/master?tab=unit');
}
function c_master_unit_hapus(int $id): void
{
    require_can('master'); csrf_check();
    if ((int)qv('SELECT COUNT(*) FROM users WHERE id_unit=?', [$id]) || (int)qv('SELECT COUNT(*) FROM surat WHERE id_unit=?', [$id])) {
        flash('gagal', 'Unit kerja masih dipakai data pengguna/surat, tidak bisa dihapus.');
    } else {
        run('DELETE FROM unit_kerja WHERE id_unit=?', [$id]);
        flash('sukses', 'Unit kerja berhasil dihapus.');
    }
    redirect('/master?tab=unit');
}
function c_master_kategori_simpan(): void
{
    require_can('master'); csrf_check();
    try {
        run('INSERT INTO kategori_surat (kode_klasifikasi,nama_kategori) VALUES (?,?)', [trim($_POST['kode_klasifikasi']), trim($_POST['nama_kategori'])]);
        flash('sukses', 'Kategori surat berhasil ditambahkan.');
    } catch (PDOException) { flash('gagal', 'Kode klasifikasi sudah ada.'); }
    redirect('/master?tab=kategori');
}
function c_master_kategori_update(int $id): void
{
    require_can('master'); csrf_check();
    try {
        run('UPDATE kategori_surat SET kode_klasifikasi=?,nama_kategori=? WHERE id_kategori=?', [trim($_POST['kode_klasifikasi']), trim($_POST['nama_kategori']), $id]);
        flash('sukses', 'Kategori surat berhasil diperbarui.');
    } catch (PDOException) { flash('gagal', 'Kode klasifikasi sudah ada.'); }
    redirect('/master?tab=kategori');
}
function c_master_kategori_hapus(int $id): void
{
    require_can('master'); csrf_check();
    if ((int)qv('SELECT COUNT(*) FROM surat WHERE id_kategori=?', [$id])) {
        flash('gagal', 'Kategori masih dipakai data surat, tidak bisa dihapus.');
    } else {
        run('DELETE FROM kategori_surat WHERE id_kategori=?', [$id]);
        flash('sukses', 'Kategori surat berhasil dihapus.');
    }
    redirect('/master?tab=kategori');
}
