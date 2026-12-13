-- Data awal Arsip Surat SMKN 1 Garut
-- Akun contoh (password semua: arsip123) — WAJIB diganti setelah instalasi.
USE arsip_surat;

INSERT IGNORE INTO roles (id_role, nama_role, keterangan) VALUES
  (1,'petugas_tu','Tata Usaha: data master, catat surat, rekap'),
  (2,'humas','Hubungan Masyarakat: teruskan dan disposisi'),
  (3,'kepala_sekolah','Pimpinan: disposisi dan rekap'),
  (4,'penerima_surat','Guru/staf penerima disposisi');

INSERT IGNORE INTO unit_kerja (id_unit, kode_unit, nama_unit) VALUES
  (1,'KS','Kepala Sekolah'),
  (2,'TU','Tata Usaha'),
  (3,'HUMAS','Hubungan Masyarakat'),
  (4,'KUR','Wakil Kepala Bidang Kurikulum'),
  (5,'HUBIN','Wakil Kepala Bidang Hubin / PKL'),
  (6,'KESISWAAN','Kesiswaan'),
  (7,'KEU','Tata Usaha & Keuangan'),
  (8,'RPL','Ketua Jurusan RPL');

INSERT IGNORE INTO kategori_surat (id_kategori, kode_klasifikasi, nama_kategori) VALUES
  (1,'421.5','Edaran Dinas'),
  (2,'005','Undangan'),
  (3,'PKL','PKL / Industri'),
  (4,'BOS','Keuangan / BOS');

INSERT IGNORE INTO users (id_user,id_role,id_unit,nama_lengkap,username,password_hash,email,no_wa,status_aktif) VALUES
  (1,1,2,'Siti Rahmawati','siti.tu','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','siti.tu@smkn1garut.sch.id','081223456789',1),
  (2,3,1,'Drs. H. Ahmad Fauzi','kepala.sekolah','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','kepala.sekolah@smkn1garut.sch.id','081398765432',1),
  (3,2,3,'Dewi Lestari, M.Pd','dewi.humas','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','dewi.humas@smkn1garut.sch.id','081234567890',1),
  (4,4,4,'Budi Santoso, S.Pd','budi.kurikulum','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','budi.kurikulum@smkn1garut.sch.id','085211223344',1),
  (5,4,8,'Hendra Wijaya, S.T','hendra.rpl','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','hendra.rpl@smkn1garut.sch.id','085298765432',1),
  (6,4,7,'Rina Marlina, S.E','rina.bendahara','$2y$12$blNBHKXGMYiHDF//mHX3NeGa4HKyPRq8Kmf6Men3VWfUycPIPJ7zK','rina.bendahara@smkn1garut.sch.id','081298765432',1);

-- Surat contoh mengikuti data dummy desain (Desember 2026)
INSERT IGNORE INTO surat (id_surat,jenis_surat,id_kategori,id_unit,id_penginput,id_surat_asal,no_agenda,tgl_agenda,no_surat,tgl_surat,tgl_terima,asal_surat,tujuan_surat,perihal,sifat_surat,status_surat) VALUES
  (1,'masuk',1,1,1,NULL,'042/SM/TU/XII/2026','2026-12-10','421.5/1790-Disdik/2026','2026-12-08','2026-12-10','Dinas Pendidikan Provinsi Jawa Barat','Kepala Sekolah','Pemberitahuan Ujian Kompetensi Keahlian (UKK) Tahun 2026','segera','disposisi'),
  (2,'masuk',3,5,1,NULL,'043/SM/TU/XII/2026','2026-12-11',NULL,'2026-12-09','2026-12-11','PT Dirgantara Indonesia','Wakil Kepala Bidang Hubin / PKL','Permohonan Praktik Kerja Lapangan (PKL)','penting','diteruskan'),
  (3,'masuk',2,3,1,NULL,'044/SM/TU/XII/2026','2026-12-12',NULL,'2026-12-11','2026-12-12','Cabang Dinas Wilayah XI','Hubungan Masyarakat','Undangan Sosialisasi Kurikulum Merdeka','biasa','baru'),
  (4,'keluar',1,NULL,1,1,'019/SK/TU/XII/2026','2026-12-09',NULL,'2026-12-09',NULL,'SMK Negeri 1 Garut','BNSP LSP P1 Garut','Surat Balasan Ketersediaan Tempat Uji','biasa','selesai');

INSERT IGNORE INTO disposisi (id_disposisi,id_surat,id_pemberi,id_penerima,instruksi,catatan,batas_waktu,tgl_disposisi,status_tindak_lanjut) VALUES
  (1,1,2,4,'segera_tindak_lanjuti','Siapkan jadwal UKK dan koordinasikan dengan seluruh Ketua Jurusan.','2026-12-13','2026-12-10 14:20:00','sedang_dikerjakan'),
  (2,2,1,3,'untuk_diketahui','Mohon diteruskan ke Hubin untuk penjadwalan PKL.','2026-12-16','2026-12-11 10:00:00','belum_dibaca');
