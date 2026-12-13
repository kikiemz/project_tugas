# Sistem Informasi Arsip Surat — SMK Negeri 1 Garut

Aplikasi web PHP + MySQL untuk pencatatan surat masuk/keluar, disposisi, notifikasi WhatsApp/email, pencarian arsip, dan rekap bulanan. Dibangun mengikuti diagram diagram perancangan dan desain HTML operator (Tailwind, Inter, teal `#0F766E`, responsive desktop + mobile).

## Fitur

- Login per role: Petugas TU, Humas, Kepala Sekolah, Penerima Surat (hak akses ditegakkan di server).
- Dashboard statistik bulan berjalan, grafik per minggu, surat terbaru, perlu tindak lanjut.
- Daftar surat: cari, filter jenis/status/kategori, tab Semua/Masuk/Keluar/Belum selesai, pagination, export Excel.
- Catat surat masuk/keluar/balasan, no. agenda otomatis `NNN/SM|SK/TU/<Romawi>/<tahun>`, upload scan PDF/JPG/PNG maks 5 MB (drag-drop / ambil foto).
- Teruskan surat + notifikasi, beri disposisi (multi penerima, instruksi, catatan, batas waktu), daftar disposisi 3 tab, update status tindak lanjut, tanda terlambat.
- Detail surat: informasi, lampiran unduh, linimasa, disposisi aktif, riwayat notifikasi + kirim ulang, cetak lembar arsip, edit/hapus (konfirmasi).
- Rekap bulanan berkop sekolah, distribusi kategori, Export Excel (.xlsx), Export PDF (halaman cetak), Cetak.
- Data master: pengguna, role, unit kerja, kategori surat (tambah/edit/nonaktifkan/hapus bila tidak terpakai).
- Akun saya: ubah email/No. WA/password.

## Kebutuhan

PHP 8.1+ (ekstensi pdo_mysql, mbstring, fileinfo, zip, curl), MySQL 8 / MariaDB 10.4+.

## Instalasi

1. Buat database dan tabel:
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
2. Salin konfigurasi:
   ```bash
   cp .env.example .env
   ```
   Isi `DB_*` dan `APP_URL`. Untuk notifikasi nyata isi `WA_GATEWAY_URL` + `WA_GATEWAY_TOKEN` (gateway kompatibel Fonnte) dan/atau `SMTP_*`. Tanpa kredensial, notifikasi tercatat **gagal** di riwayat (tidak pura-pura terkirim) dan bisa dikirim ulang setelah konfigurasi diisi.
3. Jalankan (development):
   ```bash
   php -S localhost:8000 -t public
   ```
   Buka http://localhost:8000
4. Produksi Apache/XAMPP: arahkan document root ke folder `public/`, atau letakkan proyek di `htdocs/arsip-surat` (file `.htaccess` di root proyek meneruskan ke `public/`; bila URL memakai subfolder, isi `APP_BASE_PATH=/arsip-surat`). Pastikan folder `storage/uploads` bisa ditulis web server. Gunakan HTTPS.

## Akun awal (seed)

Semua password: `arsip123` — **wajib diganti setelah instalasi** (menu Akun Saya / Data Master).

| Username | Nama | Role |
|---|---|---|
| `siti.tu` | Siti Rahmawati | Petugas TU |
| `kepala.sekolah` | Drs. H. Ahmad Fauzi | Kepala Sekolah |
| `dewi.humas` | Dewi Lestari, M.Pd | Humas |
| `budi.kurikulum` | Budi Santoso, S.Pd | Penerima Surat |
| `hendra.rpl` | Hendra Wijaya, S.T | Penerima Surat |
| `rina.bendahara` | Rina Marlina, S.E | Penerima Surat |

## Struktur

```
app/            bootstrap, services (agenda/upload/notifikasi/export), controllers, views
public/         index.php (router), assets
database/       schema.sql (8 tabel ERD), seed.sql
storage/uploads berkas scan (diunduh lewat controller, bukan akses langsung)
docs/           spec pemahaman & rencana (di folder proyek induk)
```

Keamanan: password `password_hash`, session HttpOnly + SameSite, CSRF token semua form, prepared statement PDO, validasi MIME/ukuran upload, nama berkas acak.
