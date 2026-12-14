# Cara Setup Notifikasi Email (SMTP)

Panduan mengaktifkan notifikasi email Arsip Surat SMK Negeri 1 Garut.
Contoh memakai [SMTP2GO](https://www.smtp2go.com), tetapi penyedia SMTP lain
juga bisa selama mendukung AUTH LOGIN dan STARTTLS/SSL.

> **Penting:** jangan pernah menulis password SMTP di file ini, di repo,
> di chat, atau di screenshot. Password hanya diisi di Environment
> Variables Vercel (atau file `.env` lokal yang tidak ikut ter-commit).
> Jika password sempat terkirim ke chat/screenshot, anggap bocor:
> reset password di penyedia SMTP, lalu perbarui env-nya.

## 1. Verifikasi pengirim di SMTP2GO

1. Masuk ke dashboard SMTP2GO.
2. Buka **Sending → Verified Senders**.
3. Pilih salah satu:
   - **Sender Domain** (disarankan): tambahkan domain kamu, lalu pasang
     record CNAME DKIM dan return-path yang ditampilkan SMTP2GO ke DNS
     domain tersebut. Tunggu sampai statusnya **Verified**.
     Setelah domain terverifikasi, alamat apa pun di domain itu boleh
     menjadi pengirim, misalnya `arsip@domainkamu.com`, tanpa perlu
     didaftarkan satu per satu.
   - **Single Sender**: tambahkan satu alamat email, lalu klik link
     verifikasi yang dikirim ke email tersebut.
4. Alamat pengirim yang dipakai aplikasi harus persis alamat/domain yang
   terverifikasi. SMTP2GO menolak pengirim yang belum terverifikasi.

## 2. Buat SMTP user

1. Di dashboard SMTP2GO, buka **Sending → SMTP Users**.
2. Klik **Add SMTP User**, buat username dan password.
   Ini kredensial khusus aplikasi, bukan password login akun SMTP2GO.
3. Simpan password-nya di tempat aman. Password biasanya hanya
   ditampilkan sekali.

## 3. Isi Environment Variables di Vercel

Buka project di Vercel → **Settings → Environment Variables**, lalu isi:

| Variabel | Nilai |
|---|---|
| `MAIL_FROM` | Alamat pengirim terverifikasi, mis. `arsip@domainkamu.com` |
| `SMTP_HOST` | `mail.smtp2go.com` |
| `SMTP_PORT` | `587` (STARTTLS) atau `465` (SSL) |
| `SMTP_USER` | Username SMTP dari langkah 2 |
| `SMTP_PASS` | Password SMTP dari langkah 2 |

Catatan port: aplikasi melakukan STARTTLS pada port `587` dan SSL
langsung pada port `465`. Port lain seperti `2525` tidak dipakai aplikasi
ini, jadi gunakan `587` atau `465`.

Setelah env disimpan, buka **Deployments → Redeploy** agar variabel baru
dipakai aplikasi.

Untuk menjalankan di lokal/XAMPP, isi variabel yang sama di file `.env`
(lihat `.env.example`). File `.env` tidak boleh ikut ter-commit.

## 4. Tes kirim

1. Pastikan user penerima punya alamat email di **Data Master → Pengguna**.
2. Teruskan surat atau beri disposisi ke user tersebut dengan kanal email.
3. Buka detail surat, cek **Riwayat Notifikasi**:
   - **Terkirim** berarti SMTP menerima emailnya. Cek inbox/spam penerima.
   - **Gagal** berarti konfigurasi belum benar, lihat troubleshooting.
4. Di dashboard SMTP2GO, menu **Reporting → Activity** menunjukkan email
   yang terkirim, tertunda, atau ditolak beserta alasannya.

## Troubleshooting

- **Status selalu Gagal setelah redeploy**
  Periksa `MAIL_FROM` sudah terverifikasi, `SMTP_USER`/`SMTP_PASS` benar
  (bukan password login SMTP2GO), dan port `587` atau `465`.
- **Email masuk spam**
  Gunakan Sender Domain terverifikasi (DKIM + return-path), bukan hanya
  single sender, dan pastikan record DNS-nya berstatus Verified.
- **Balasan email tidak sampai**
  `MAIL_FROM` hanya wajib bisa mengirim. Jika penerima mungkin membalas,
  pakai alamat yang mailbox/routing-nya aktif.
- **Password sempat bocor**
  Reset password SMTP user di SMTP2GO, perbarui `SMTP_PASS` di Vercel,
  lalu redeploy. Jangan kirim password baru ke chat.
