<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
require dirname(__DIR__) . '/app/services.php';
require dirname(__DIR__) . '/app/controllers.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/', '/');
$base = app_base_path();
if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base)) ?: '/';
if (str_starts_with($path, '/public/')) $path = substr($path, strlen('/public')) ?: '/';
if ($path === '/public') $path = '/';
// Dukung instalasi subfolder XAMPP tanpa rewrite: /index.php/surat/1
if (str_starts_with($path, '/index.php')) $path = substr($path, strlen('/index.php')) ?: '/';

$routes = [
    ['GET',  '#^/$#', fn() => c_dashboard()],
    ['GET',  '#^/login$#', fn() => c_login_form()],
    ['POST', '#^/login$#', fn() => c_login()],
    ['POST', '#^/logout$#', fn() => c_logout()],
    ['GET',  '#^/akun$#', fn() => c_akun()],
    ['POST', '#^/akun$#', fn() => c_akun_update()],
    ['GET',  '#^/surat$#', fn() => c_surat_list()],
    ['GET',  '#^/surat/export$#', fn() => c_surat_export()],
    ['GET',  '#^/surat/baru$#', fn() => c_surat_baru()],
    ['POST', '#^/surat$#', fn() => c_surat_simpan()],
    ['GET',  '#^/surat/(\d+)$#', fn($id) => c_surat_detail((int)$id)],
    ['GET',  '#^/surat/(\d+)/edit$#', fn($id) => c_surat_edit((int)$id)],
    ['POST', '#^/surat/(\d+)/update$#', fn($id) => c_surat_update((int)$id)],
    ['POST', '#^/surat/(\d+)/hapus$#', fn($id) => c_surat_hapus((int)$id)],
    ['POST', '#^/surat/(\d+)/selesai$#', fn($id) => c_surat_selesai((int)$id)],
    ['POST', '#^/surat/(\d+)/teruskan$#', fn($id) => c_surat_teruskan((int)$id)],
    ['GET',  '#^/surat/(\d+)/cetak$#', fn($id) => c_surat_cetak((int)$id)],
    ['GET',  '#^/surat/(\d+)/disposisi$#', fn($id) => c_disposisi_form((int)$id)],
    ['GET',  '#^/lampiran/(\d+)/unduh$#', fn($id) => c_lampiran_unduh((int)$id)],
    ['GET',  '#^/disposisi$#', fn() => c_disposisi_list()],
    ['POST', '#^/disposisi$#', fn() => c_disposisi_simpan()],
    ['POST', '#^/disposisi/(\d+)/status$#', fn($id) => c_disposisi_status((int)$id)],
    ['POST', '#^/notifikasi/(\d+)/kirim-ulang$#', fn($id) => c_notifikasi_kirim_ulang((int)$id)],
    ['GET',  '#^/rekap$#', fn() => c_rekap()],
    ['GET',  '#^/rekap/export-excel$#', fn() => c_rekap_export()],
    ['GET',  '#^/rekap/cetak$#', fn() => c_rekap_cetak()],
    ['GET',  '#^/master$#', fn() => c_master()],
    ['POST', '#^/master/pengguna$#', fn() => c_master_pengguna_simpan()],
    ['POST', '#^/master/pengguna/(\d+)$#', fn($id) => c_master_pengguna_update((int)$id)],
    ['POST', '#^/master/pengguna/(\d+)/toggle-aktif$#', fn($id) => c_master_pengguna_toggle((int)$id)],
    ['POST', '#^/master/role$#', fn() => c_master_role_simpan()],
    ['POST', '#^/master/role/(\d+)$#', fn($id) => c_master_role_update((int)$id)],
    ['POST', '#^/master/unit$#', fn() => c_master_unit_simpan()],
    ['POST', '#^/master/unit/(\d+)$#', fn($id) => c_master_unit_update((int)$id)],
    ['POST', '#^/master/unit/(\d+)/hapus$#', fn($id) => c_master_unit_hapus((int)$id)],
    ['POST', '#^/master/kategori$#', fn() => c_master_kategori_simpan()],
    ['POST', '#^/master/kategori/(\d+)$#', fn($id) => c_master_kategori_update((int)$id)],
    ['POST', '#^/master/kategori/(\d+)/hapus$#', fn($id) => c_master_kategori_hapus((int)$id)],
];

foreach ($routes as [$m, $pattern, $handler]) {
    if ($m === $method && preg_match($pattern, $path, $matches)) {
        array_shift($matches);
        $handler(...$matches);
        exit;
    }
}
http_response_code(404);
if (user()) view('error', ['judul'=>'Halaman tidak ditemukan','pesan'=>'Alamat yang Anda tuju tidak ada.'], 'Tidak Ditemukan');
else redirect('/login');
