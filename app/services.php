<?php
declare(strict_types=1);

// ---------- No. agenda otomatis: NNN/SM|SK/TU/<Romawi>/<tahun>, urut per jenis per tahun ----------
function buat_no_agenda(string $jenis, string $tglAgenda): string
{
    $tahun = (int)date('Y', strtotime($tglAgenda));
    $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n', strtotime($tglAgenda)) - 1];
    $kode = $jenis === 'masuk' ? 'SM' : 'SK';
    // Kunci agar dua input bersamaan tidak menghasilkan nomor dobel
    qv("SELECT GET_LOCK(?, 10)", ["agenda_{$jenis}_{$tahun}"]);
    $terakhir = qv("SELECT no_agenda FROM surat WHERE jenis_surat = ? AND YEAR(tgl_agenda) = ?
                    ORDER BY CAST(SUBSTRING_INDEX(no_agenda,'/',1) AS UNSIGNED) DESC LIMIT 1", [$jenis, $tahun]);
    $urut = $terakhir ? (int)explode('/', (string)$terakhir)[0] + 1 : 1;
    return sprintf('%03d/%s/TU/%s/%d', $urut, $kode, $bulanRomawi, $tahun);
    // Kunci dilepas pemanggil lewat lepas_kunci_agenda() setelah transaksi commit/rollback.
}
function lepas_kunci_agenda(string $jenis, string $tglAgenda): void
{
    $tahun = (int)date('Y', strtotime($tglAgenda));
    qv("SELECT RELEASE_LOCK(?)", ["agenda_{$jenis}_{$tahun}"]);
}

// ---------- Upload scan: PDF/JPG/PNG maks 5 MB ----------
function simpan_lampiran(int $idSurat, array $files): array
{
    $errors = [];
    if (empty($files['name']) || !is_array($files['name'])) return $errors;
    $dir = env('UPLOAD_DIR') ?: BASE_PATH . '/storage/uploads';
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) $dir = sys_get_temp_dir() . '/arsip-uploads';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $mimeOk = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'];
    foreach ($files['name'] as $i => $nama) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        if ($files['error'][$i] !== UPLOAD_ERR_OK) { $errors[] = "Gagal mengunggah {$nama}."; continue; }
        if ($files['size'][$i] > 5 * 1024 * 1024) { $errors[] = "File {$nama} melebihi 5 MB. Gunakan PDF, JPG, atau PNG maksimal 5 MB."; continue; }
        $mime = mime_content_type($files['tmp_name'][$i]);
        if (!isset($mimeOk[$mime])) { $errors[] = "Format {$nama} tidak didukung. Gunakan PDF, JPG, atau PNG maksimal 5 MB."; continue; }
        $namaSimpan = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $mimeOk[$mime];
        if (!move_uploaded_file($files['tmp_name'][$i], $dir . '/' . $namaSimpan)) {
            $errors[] = "Gagal menyimpan {$nama}."; continue;
        }
        run('INSERT INTO lampiran (id_surat, nama_file, path_file, tipe_file, ukuran_kb) VALUES (?,?,?,?,?)',
            [$idSurat, $nama, $namaSimpan, $mime, (int)ceil($files['size'][$i] / 1024)]);
    }
    return $errors;
}

// ---------- Notifikasi: catat riwayat, kirim via gateway WA / SMTP bila dikonfigurasi ----------
function kirim_notifikasi(int $idSurat, array $penerima, string $channel, string $pesan): void
{
    $tujuan = $channel === 'whatsapp' ? trim((string)($penerima['no_wa'] ?? '')) : trim((string)($penerima['email'] ?? ''));
    if ($tujuan === '') {
        run("INSERT INTO notifikasi (id_surat, channel, tujuan_kontak, status_kirim, tgl_kirim) VALUES (?,?,?,'gagal',NOW())",
            [$idSurat, $channel, $penerima['nama_lengkap'] . ' (kontak kosong)']);
        return;
    }
    run("INSERT INTO notifikasi (id_surat, channel, tujuan_kontak, status_kirim) VALUES (?,?,?,'pending')",
        [$idSurat, $channel, $tujuan]);
    $id = (int)db()->lastInsertId();
    $ok = $channel === 'whatsapp' ? kirim_wa($tujuan, $pesan) : kirim_email($tujuan, $pesan);
    run('UPDATE notifikasi SET status_kirim = ?, tgl_kirim = NOW() WHERE id_notifikasi = ?',
        [$ok ? 'terkirim' : 'gagal', $id]);
}

function pesan_surat(array $surat, string $jenisPesan, ?string $batasWaktu = null): string
{
    $link = rtrim(env('APP_URL', ''), '/') . url('/surat/' . $surat['id_surat']);
    $baris = [
        $jenisPesan === 'disposisi' ? '[Disposisi Surat]' : '[Surat Diteruskan]',
        'No. Agenda: ' . $surat['no_agenda'],
        'Perihal: ' . $surat['perihal'],
        'Sifat: ' . (LABEL_SIFAT[$surat['sifat_surat']] ?? $surat['sifat_surat']),
    ];
    if ($batasWaktu) $baris[] = 'Batas waktu: ' . tgl_id($batasWaktu, false);
    $baris[] = 'Detail: ' . $link;
    return implode("\n", $baris);
}

function kirim_wa(string $nomor, string $pesan): bool
{
    $gateway = env('WA_GATEWAY_URL'); $token = env('WA_GATEWAY_TOKEN');
    if (!$gateway || !$token) return false; // belum dikonfigurasi: tercatat gagal, tidak pura-pura terkirim
    $nomor = preg_replace('/\D+/', '', $nomor);
    if (str_starts_with($nomor, '0')) $nomor = '62' . substr($nomor, 1);
    $ch = curl_init($gateway);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Authorization: ' . $token, 'Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_POSTFIELDS => http_build_query(['target' => $nomor, 'message' => $pesan]),
    ]);
    curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $code >= 200 && $code < 300;
}

function kirim_email(string $tujuan, string $pesan): bool
{
    $from = env('MAIL_FROM');
    if (!$from) return false;
    $host = env('SMTP_HOST');
    if ($host) return kirim_smtp($host, (int)env('SMTP_PORT', '587'), $from, $tujuan, $pesan);
    return mail($tujuan, 'Arsip Surat SMKN 1 Garut', $pesan, 'From: ' . $from);
}

function kirim_smtp(string $host, int $port, string $from, string $to, string $pesan): bool
{
    $user = env('SMTP_USER'); $pass = env('SMTP_PASS');
    $fp = @stream_socket_client(($port === 465 ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 15);
    if (!$fp) return false;
    $baca = function () use ($fp) { $r = ''; while ($l = fgets($fp, 515)) { $r .= $l; if (isset($l[3]) && $l[3] === ' ') break; } return $r; };
    $kirim = function (string $cmd) use ($fp, $baca) { fwrite($fp, $cmd . "\r\n"); return $baca(); };
    $baca();
    $kirim('EHLO ' . (parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST) ?: 'localhost'));
    if ($port === 587) { $kirim('STARTTLS'); stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT); $kirim('EHLO localhost'); }
    if ($user) { $kirim('AUTH LOGIN'); $kirim(base64_encode($user)); $r = $kirim(base64_encode((string)$pass)); if (!str_starts_with($r, '235')) { fclose($fp); return false; } }
    $kirim('MAIL FROM: <' . $from . '>');
    $kirim('RCPT TO: <' . $to . '>');
    $kirim('DATA');
    $isi = "From: {$from}\r\nTo: {$to}\r\nSubject: Arsip Surat SMKN 1 Garut\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n"
        . str_replace("\n", "\r\n", $pesan) . "\r\n.";
    $r = $kirim($isi);
    $kirim('QUIT'); fclose($fp);
    return str_starts_with($r, '250');
}

// ---------- Export Excel (.xlsx asli via ZipArchive) ----------
function export_xlsx(string $namaFile, array $headers, array $rows): never
{
    $esc = fn($v) => htmlspecialchars((string)$v, ENT_XML1, 'UTF-8');
    $sheetRows = '';
    $all = array_merge([$headers], $rows);
    foreach ($all as $r => $row) {
        $sheetRows .= '<row r="' . ($r + 1) . '">';
        foreach (array_values($row) as $c => $val) {
            $col = '';
            for ($n = $c + 1; $n > 0; $n = intdiv($n - 1, 26)) $col = chr(65 + ($n - 1) % 26) . $col;
            $sheetRows .= '<c r="' . $col . ($r + 1) . '" t="inlineStr"><is><t>' . $esc($val) . '</t></is></c>';
        }
        $sheetRows .= '</row>';
    }
    $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive(); $zip->open($tmp, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Rekap" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
    $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' . $sheetRows . '</sheetData></worksheet>');
    $zip->close();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $namaFile . '"');
    readfile($tmp); unlink($tmp); exit;
}
