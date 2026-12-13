-- Sistem Informasi Arsip Surat SMK Negeri 1 Garut
-- Skema persis ERD detail diagram perancangan (8 tabel)
CREATE DATABASE IF NOT EXISTS arsip_surat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE arsip_surat;

CREATE TABLE IF NOT EXISTS roles (
  id_role INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_role VARCHAR(50) NOT NULL UNIQUE,
  keterangan VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS unit_kerja (
  id_unit INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_unit VARCHAR(20) NOT NULL UNIQUE,
  nama_unit VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori_surat (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_klasifikasi VARCHAR(30) NOT NULL UNIQUE,
  nama_kategori VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_role INT UNSIGNED NOT NULL,
  id_unit INT UNSIGNED NULL,
  nama_lengkap VARCHAR(150) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email VARCHAR(150) NULL UNIQUE,
  no_wa VARCHAR(30) NULL,
  status_aktif TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_users_role FOREIGN KEY (id_role) REFERENCES roles(id_role),
  CONSTRAINT fk_users_unit FOREIGN KEY (id_unit) REFERENCES unit_kerja(id_unit) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS surat (
  id_surat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jenis_surat ENUM('masuk','keluar') NOT NULL,
  id_kategori INT UNSIGNED NULL,
  id_unit INT UNSIGNED NULL,
  id_penginput INT UNSIGNED NOT NULL,
  id_surat_asal INT UNSIGNED NULL,
  no_agenda VARCHAR(40) NOT NULL UNIQUE,
  tgl_agenda DATE NOT NULL,
  no_surat VARCHAR(80) NULL,
  tgl_surat DATE NULL,
  tgl_terima DATE NULL,
  asal_surat VARCHAR(200) NULL,
  tujuan_surat VARCHAR(200) NULL,
  perihal VARCHAR(300) NOT NULL,
  sifat_surat ENUM('biasa','penting','segera') NOT NULL DEFAULT 'biasa',
  status_surat ENUM('baru','diteruskan','disposisi','selesai') NOT NULL DEFAULT 'baru',
  CONSTRAINT fk_surat_kategori FOREIGN KEY (id_kategori) REFERENCES kategori_surat(id_kategori) ON DELETE SET NULL,
  CONSTRAINT fk_surat_unit FOREIGN KEY (id_unit) REFERENCES unit_kerja(id_unit) ON DELETE SET NULL,
  CONSTRAINT fk_surat_penginput FOREIGN KEY (id_penginput) REFERENCES users(id_user),
  CONSTRAINT fk_surat_asal FOREIGN KEY (id_surat_asal) REFERENCES surat(id_surat) ON DELETE SET NULL,
  INDEX idx_surat_jenis_tgl (jenis_surat, tgl_agenda),
  INDEX idx_surat_status (status_surat),
  INDEX idx_surat_perihal (perihal)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lampiran (
  id_lampiran INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_surat INT UNSIGNED NOT NULL,
  nama_file VARCHAR(255) NOT NULL,
  path_file VARCHAR(255) NOT NULL,
  tipe_file VARCHAR(100) NOT NULL,
  ukuran_kb INT UNSIGNED NOT NULL DEFAULT 0,
  tgl_upload DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_lampiran_surat FOREIGN KEY (id_surat) REFERENCES surat(id_surat) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS disposisi (
  id_disposisi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_surat INT UNSIGNED NOT NULL,
  id_pemberi INT UNSIGNED NOT NULL,
  id_penerima INT UNSIGNED NOT NULL,
  instruksi VARCHAR(80) NOT NULL DEFAULT 'untuk_diketahui',
  catatan TEXT NULL,
  batas_waktu DATE NULL,
  tgl_disposisi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status_tindak_lanjut ENUM('belum_dibaca','sedang_dikerjakan','selesai') NOT NULL DEFAULT 'belum_dibaca',
  tgl_selesai DATETIME NULL,
  CONSTRAINT fk_disposisi_surat FOREIGN KEY (id_surat) REFERENCES surat(id_surat) ON DELETE CASCADE,
  CONSTRAINT fk_disposisi_pemberi FOREIGN KEY (id_pemberi) REFERENCES users(id_user),
  CONSTRAINT fk_disposisi_penerima FOREIGN KEY (id_penerima) REFERENCES users(id_user),
  INDEX idx_disposisi_penerima (id_penerima, status_tindak_lanjut),
  INDEX idx_disposisi_batas (batas_waktu)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifikasi (
  id_notifikasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_surat INT UNSIGNED NOT NULL,
  channel ENUM('whatsapp','email') NOT NULL,
  tujuan_kontak VARCHAR(200) NOT NULL,
  status_kirim ENUM('pending','terkirim','gagal') NOT NULL DEFAULT 'pending',
  tgl_kirim DATETIME NULL,
  CONSTRAINT fk_notifikasi_surat FOREIGN KEY (id_surat) REFERENCES surat(id_surat) ON DELETE CASCADE
) ENGINE=InnoDB;
