<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// ---------- .env sederhana ----------
function env(string $key, ?string $default = null): ?string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = BASE_PATH . '/.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $vars[trim($k)] = trim(trim($v), "\"'");
            }
        }
    }
    return $vars[$key] ?? getenv($key) ?: $default;
}

date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Jakarta'));

session_name('arsip_surat');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

// ---------- Database ----------
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            env('DB_HOST', '127.0.0.1'), env('DB_PORT', '3306'), env('DB_NAME', 'arsip_surat'));
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        if (env('DB_SSL') === '1') {
            // Database cloud (Aiven, PlanetScale, dll) mewajibkan TLS.
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }
        $pdo = new PDO($dsn, env('DB_USER', 'root'), env('DB_PASS', ''), $options);
    }
    return $pdo;
}
function q(string $sql, array $params = []): array
{
    $st = db()->prepare($sql); $st->execute($params); return $st->fetchAll();
}
function q1(string $sql, array $params = []): ?array
{
    $st = db()->prepare($sql); $st->execute($params);
    $row = $st->fetch(); return $row === false ? null : $row;
}
function qv(string $sql, array $params = []): mixed
{
    $st = db()->prepare($sql); $st->execute($params); return $st->fetchColumn();
}
function run(string $sql, array $params = []): int
{
    $st = db()->prepare($sql); $st->execute($params); return $st->rowCount();
}

// ---------- Helper umum ----------
function e(mixed $v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function app_base_path(): string
{
    $base = rtrim((string)env('APP_BASE_PATH', ''), '/');
    // Abaikan nilai salah format (mis. path Windows C:\\xampp\\...): base path
    // adalah awalan URL seperti /project_tugas, bukan lokasi folder di disk.
    if ($base !== '' && !str_starts_with($base, '/')) $base = '';
    if ($base === '') {
        // Deteksi otomatis subfolder XAMPP dari SCRIPT_NAME:
        // /project_tugas/public/index.php -> /project_tugas
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        if (str_ends_with($script, '/public/index.php')) $base = substr($script, 0, -strlen('/public/index.php'));
        elseif (str_ends_with($script, '/index.php')) $base = substr($script, 0, -strlen('/index.php'));
    }
    return $base;
}
function url(string $path = '/'): string
{
    return app_base_path() . '/' . ltrim($path, '/');
}
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function old(string $key, mixed $default = ''): mixed { return $_SESSION['old'][$key] ?? $default; }
function keep_old(array $data): void { unset($data['password'], $data['_csrf']); $_SESSION['old'] = $data; }
function clear_old(): void { unset($_SESSION['old']); }

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419); exit('Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

const BULAN_ID = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const BULAN_SINGKAT = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
function tgl_id(?string $tgl, bool $singkat = true): string
{
    if (!$tgl) return '-';
    $t = strtotime($tgl); if ($t === false) return '-';
    $bulan = $singkat ? BULAN_SINGKAT[(int)date('n', $t)] : BULAN_ID[(int)date('n', $t)];
    return date('d', $t) . ' ' . $bulan . ' ' . date('Y', $t);
}
function tgl_waktu_id(?string $tgl): string
{
    if (!$tgl) return '-';
    $t = strtotime($tgl); if ($t === false) return '-';
    return tgl_id($tgl) . ', ' . date('H:i', $t) . ' WIB';
}
function inisial(string $nama): string
{
    $parts = preg_split('/\s+/', trim(preg_replace('/^(Drs\.|Dra\.|Dr\.|H\.|Hj\.)\s+/i', '', $nama)));
    $a = mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1));
    $b = isset($parts[1]) ? mb_strtoupper(mb_substr($parts[1], 0, 1)) : '';
    return $a . $b;
}
function sapaan(): string
{
    $h = (int)date('H');
    return $h < 11 ? 'Selamat pagi' : ($h < 15 ? 'Selamat siang' : ($h < 19 ? 'Selamat sore' : 'Selamat malam'));
}

// Label & badge sesuai design system
const LABEL_STATUS = ['baru'=>'Baru','diteruskan'=>'Diteruskan','disposisi'=>'Disposisi','selesai'=>'Selesai'];
const LABEL_SIFAT = ['biasa'=>'Biasa','penting'=>'Penting','segera'=>'Segera'];
const LABEL_TINDAK = ['belum_dibaca'=>'Belum dibaca','sedang_dikerjakan'=>'Sedang dikerjakan','selesai'=>'Selesai'];
const LABEL_INSTRUKSI = [
    'untuk_diketahui'=>'Untuk diketahui','mohon_tanggapan'=>'Mohon tanggapan',
    'segera_tindak_lanjuti'=>'Segera tindak lanjuti','hadiri'=>'Hadiri',
];
const LABEL_ROLE = [
    'petugas_tu'=>'Petugas TU','humas'=>'Humas',
    'kepala_sekolah'=>'Kepala Sekolah','penerima_surat'=>'Penerima Surat',
];
function badge_status(string $status): string
{
    $cls = [
        'baru' => 'bg-status-baru-bg text-status-baru-text',
        'diteruskan' => 'bg-status-diteruskan-bg text-status-diteruskan-text',
        'disposisi' => 'bg-status-disposisi-bg text-status-disposisi-text',
        'selesai' => 'bg-status-selesai-bg text-status-selesai-text',
    ][$status] ?? 'bg-surface-subtle text-on-surface';
    return '<span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-label-md font-label ' . $cls . '">' . e(LABEL_STATUS[$status] ?? $status) . '</span>';
}
function badge_tindak(array $d): string
{
    $terlambat = $d['status_tindak_lanjut'] !== 'selesai' && !empty($d['batas_waktu']) && $d['batas_waktu'] < date('Y-m-d');
    if ($terlambat) return '<span class="inline-flex w-fit items-center gap-1 px-2.5 py-1 rounded-full text-label-md font-label bg-error-container text-on-error-container"><span class="material-symbols-outlined text-label-lg">warning</span>Terlambat</span>';
    $cls = [
        'belum_dibaca' => 'bg-status-baru-bg text-status-baru-text',
        'sedang_dikerjakan' => 'bg-status-disposisi-bg text-status-disposisi-text',
        'selesai' => 'bg-status-selesai-bg text-status-selesai-text',
    ][$d['status_tindak_lanjut']] ?? 'bg-surface-subtle text-on-surface';
    return '<span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-label-md font-label ' . $cls . '">' . e(LABEL_TINDAK[$d['status_tindak_lanjut']] ?? $d['status_tindak_lanjut']) . '</span>';
}

// ---------- Auth & hak akses ----------
function user(): ?array
{
    if (empty($_SESSION['user_id'])) return null;
    static $u = null;
    if ($u === null) {
        $u = q1('SELECT u.*, r.nama_role, un.nama_unit FROM users u
                 JOIN roles r ON r.id_role = u.id_role
                 LEFT JOIN unit_kerja un ON un.id_unit = u.id_unit
                 WHERE u.id_user = ? AND u.status_aktif = 1', [$_SESSION['user_id']]);
        if (!$u) { unset($_SESSION['user_id']); return null; }
    }
    return $u;
}
function require_login(): array
{
    $u = user();
    if (!$u) redirect('/login');
    return $u;
}
function can(string $fitur, ?array $u = null): bool
{
    $u ??= user(); if (!$u) return false;
    $role = $u['nama_role'];
    return match ($fitur) {
        'master', 'catat_surat' => $role === 'petugas_tu',
        'teruskan' => in_array($role, ['petugas_tu','humas','kepala_sekolah'], true),
        'disposisi' => in_array($role, ['humas','kepala_sekolah'], true),
        'rekap' => in_array($role, ['petugas_tu','kepala_sekolah','humas'], true),
        default => true, // login, lihat, cari: semua aktor
    };
}
function require_can(string $fitur): array
{
    $u = require_login();
    if (!can($fitur, $u)) { http_response_code(403); view('error', ['judul'=>'Akses ditolak','pesan'=>'Peran Anda tidak berhak mengakses halaman ini.'], 'Akses Ditolak'); exit; }
    return $u;
}

// ---------- View ----------
function view(string $template, array $data = [], string $judul = 'Arsip Surat', string $aktif = ''): void
{
    extract($data, EXTR_SKIP);
    $u = user();
    $badgeDisposisi = 0;
    if ($u) {
        $badgeDisposisi = (int)qv("SELECT COUNT(*) FROM disposisi WHERE id_penerima = ? AND status_tindak_lanjut <> 'selesai'", [$u['id_user']]);
    }
    ob_start();
    require BASE_PATH . '/app/views/' . $template . '.php';
    $konten = ob_get_clean();
    if ($template === 'login' || str_starts_with($template, 'print')) { echo $konten; return; }
    require BASE_PATH . '/app/views/layout.php';
}
