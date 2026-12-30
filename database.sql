-- =====================================================
-- DATABASE: db_cbt  (Aplikasi CBT - CodeIgniter 4, PHP 8.2+)
-- Import file ini lewat phpMyAdmin (tab Import) pada server MySQL/MariaDB.
-- Akun contoh -> password semuanya: password123
-- =====================================================

CREATE DATABASE IF NOT EXISTS `db_cbt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_cbt`;
SET NAMES utf8mb4;

-- ---------- Users (login multi-role) ----------
CREATE TABLE `tb_users` (
  `id_user` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('administrator','panitia','peserta') NOT NULL DEFAULT 'peserta',
  `ref_id` INT(11) DEFAULT NULL COMMENT 'ID pegawai/panitia sesuai role',
  `foto` VARCHAR(255) DEFAULT 'default.png',
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Pegawai (peserta ujian) ----------
CREATE TABLE `tb_pegawai` (
  `id_pegawai` INT(11) NOT NULL AUTO_INCREMENT,
  `nip` VARCHAR(30) NOT NULL,
  `nama_pegawai` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
  `jabatan` VARCHAR(100) DEFAULT NULL,
  `unit_kerja` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `no_hp` VARCHAR(20) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pegawai`),
  UNIQUE KEY `nip` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Panitia ----------
CREATE TABLE `tb_panitia` (
  `id_panitia` INT(11) NOT NULL AUTO_INCREMENT,
  `nip` VARCHAR(30) DEFAULT NULL,
  `nama_panitia` VARCHAR(100) NOT NULL,
  `jabatan` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `no_hp` VARCHAR(20) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_panitia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Kategori Tes ----------
CREATE TABLE `tb_kategori_tes` (
  `id_kategori` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `durasi_menit` INT(11) NOT NULL DEFAULT 60,
  `jumlah_soal_tampil` INT(11) NOT NULL DEFAULT 20,
  `passing_grade` INT(11) NOT NULL DEFAULT 60,
  `acak_soal` TINYINT(1) NOT NULL DEFAULT 1,
  `acak_jawaban` TINYINT(1) NOT NULL DEFAULT 1,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Bank Soal ----------
CREATE TABLE `tb_soal` (
  `id_soal` INT(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` INT(11) NOT NULL,
  `pertanyaan` TEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `pilihan_a` TEXT NOT NULL,
  `pilihan_b` TEXT NOT NULL,
  `pilihan_c` TEXT NOT NULL,
  `pilihan_d` TEXT NOT NULL,
  `pilihan_e` TEXT DEFAULT NULL,
  `kunci_jawaban` ENUM('A','B','C','D','E') NOT NULL,
  `bobot_nilai` INT(11) NOT NULL DEFAULT 5,
  `level_soal` ENUM('mudah','sedang','sulit') NOT NULL DEFAULT 'sedang',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_soal`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `fk_soal_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tb_kategori_tes` (`id_kategori`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Jadwal Ujian ----------
CREATE TABLE `tb_ujian` (
  `id_ujian` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_ujian` VARCHAR(150) NOT NULL,
  `id_kategori` INT(11) NOT NULL,
  `tanggal_mulai` DATETIME NOT NULL,
  `tanggal_selesai` DATETIME NOT NULL,
  `id_panitia` INT(11) DEFAULT NULL,
  `status` ENUM('draft','aktif','selesai') NOT NULL DEFAULT 'draft',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ujian`),
  KEY `id_kategori` (`id_kategori`),
  KEY `id_panitia` (`id_panitia`),
  CONSTRAINT `fk_ujian_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tb_kategori_tes` (`id_kategori`),
  CONSTRAINT `fk_ujian_panitia` FOREIGN KEY (`id_panitia`) REFERENCES `tb_panitia` (`id_panitia`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Peserta Ujian (pegawai yang didaftarkan + token) ----------
CREATE TABLE `tb_ujian_peserta` (
  `id_ujian_peserta` INT(11) NOT NULL AUTO_INCREMENT,
  `id_ujian` INT(11) NOT NULL,
  `id_pegawai` INT(11) NOT NULL,
  `token` VARCHAR(20) NOT NULL,
  `status` ENUM('belum_login','sedang_mengerjakan','selesai') NOT NULL DEFAULT 'belum_login',
  `waktu_mulai` DATETIME DEFAULT NULL,
  `waktu_selesai` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id_ujian_peserta`),
  UNIQUE KEY `uniq_ujian_pegawai` (`id_ujian`,`id_pegawai`),
  KEY `id_pegawai` (`id_pegawai`),
  CONSTRAINT `fk_up_ujian` FOREIGN KEY (`id_ujian`) REFERENCES `tb_ujian` (`id_ujian`) ON DELETE CASCADE,
  CONSTRAINT `fk_up_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `tb_pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Soal & jawaban per peserta (hasil pengacakan) ----------
CREATE TABLE `tb_ujian_soal` (
  `id_ujian_soal` INT(11) NOT NULL AUTO_INCREMENT,
  `id_ujian_peserta` INT(11) NOT NULL,
  `id_soal` INT(11) NOT NULL,
  `urutan` INT(11) NOT NULL,
  `urutan_opsi` VARCHAR(5) NOT NULL DEFAULT 'ABCDE' COMMENT 'urutan tampil pilihan jawaban (huruf asli), mis. CADBE',
  `jawaban_peserta` ENUM('A','B','C','D','E') DEFAULT NULL,
  `ragu_ragu` TINYINT(1) NOT NULL DEFAULT 0,
  `waktu_jawab` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id_ujian_soal`),
  KEY `id_ujian_peserta` (`id_ujian_peserta`),
  KEY `id_soal` (`id_soal`),
  CONSTRAINT `fk_us_peserta` FOREIGN KEY (`id_ujian_peserta`) REFERENCES `tb_ujian_peserta` (`id_ujian_peserta`) ON DELETE CASCADE,
  CONSTRAINT `fk_us_soal` FOREIGN KEY (`id_soal`) REFERENCES `tb_soal` (`id_soal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Hasil Ujian ----------
CREATE TABLE `tb_hasil_ujian` (
  `id_hasil` INT(11) NOT NULL AUTO_INCREMENT,
  `id_ujian_peserta` INT(11) NOT NULL,
  `jumlah_benar` INT(11) NOT NULL DEFAULT 0,
  `jumlah_salah` INT(11) NOT NULL DEFAULT 0,
  `jumlah_kosong` INT(11) NOT NULL DEFAULT 0,
  `nilai_akhir` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `keterangan` ENUM('lulus','tidak_lulus') NOT NULL DEFAULT 'tidak_lulus',
  `durasi_pengerjaan` VARCHAR(20) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hasil`),
  UNIQUE KEY `id_ujian_peserta` (`id_ujian_peserta`),
  CONSTRAINT `fk_hasil_peserta` FOREIGN KEY (`id_ujian_peserta`) REFERENCES `tb_ujian_peserta` (`id_ujian_peserta`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- DATA AWAL
-- =====================================================
INSERT INTO `tb_panitia` (`id_panitia`,`nip`,`nama_panitia`,`jabatan`,`email`,`no_hp`) VALUES
(1,'198001012010011001','Budi Santoso','Ketua Panitia','budi.panitia@instansi.go.id','081234567890');

INSERT INTO `tb_pegawai` (`id_pegawai`,`nip`,`nama_pegawai`,`jenis_kelamin`,`jabatan`,`unit_kerja`,`email`,`no_hp`) VALUES
(1,'199001012015011001','Ahmad Fauzi','L','Staff IT','Bagian Umum','ahmad.fauzi@instansi.go.id','081298765432'),
(2,'199203152018012002','Siti Rahmawati','P','Staff Keuangan','Bagian Keuangan','siti.rahma@instansi.go.id','081377788899');

-- password semua akun: password123
INSERT INTO `tb_users` (`username`,`password`,`role`,`ref_id`,`status`) VALUES
('admin','$2y$10$d5WE0qdDO3dd0jQLmHcim.PE2N5GYPnfmtAvnUWOOwxGIzTFssGaW','administrator',NULL,'aktif'),
('panitia1','$2y$10$d5WE0qdDO3dd0jQLmHcim.PE2N5GYPnfmtAvnUWOOwxGIzTFssGaW','panitia',1,'aktif'),
('199001012015011001','$2y$10$d5WE0qdDO3dd0jQLmHcim.PE2N5GYPnfmtAvnUWOOwxGIzTFssGaW','peserta',1,'aktif'),
('199203152018012002','$2y$10$d5WE0qdDO3dd0jQLmHcim.PE2N5GYPnfmtAvnUWOOwxGIzTFssGaW','peserta',2,'aktif');

INSERT INTO `tb_kategori_tes` (`id_kategori`,`nama_kategori`,`deskripsi`,`durasi_menit`,`jumlah_soal_tampil`,`passing_grade`) VALUES
(1,'Tes Wawasan Kebangsaan','Tes wawasan kebangsaan (TWK)',30,5,60),
(2,'Tes Intelegensia Umum','Tes intelegensia umum (TIU)',30,5,60);

-- Contoh soal (silakan diganti/ditambah lewat menu Data Soal)
INSERT INTO `tb_soal` (`id_kategori`,`pertanyaan`,`pilihan_a`,`pilihan_b`,`pilihan_c`,`pilihan_d`,`kunci_jawaban`,`bobot_nilai`,`level_soal`) VALUES
(1,'Sila ketiga Pancasila berbunyi ...','Ketuhanan Yang Maha Esa','Persatuan Indonesia','Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan','Keadilan sosial bagi seluruh rakyat Indonesia','B',20,'mudah'),
(1,'Proklamasi kemerdekaan Indonesia dibacakan pada tanggal ...','17 Agustus 1945','1 Juni 1945','28 Oktober 1928','10 November 1945','A',20,'mudah'),
(1,'Semboyan "Bhinneka Tunggal Ika" memiliki arti ...','Bersatu kita teguh','Satu nusa satu bangsa','Tanah air tumpah darah','Berbeda-beda tetapi tetap satu','D',20,'mudah'),
(1,'Undang-Undang Dasar 1945 disahkan oleh PPKI pada tanggal ...','17 Agustus 1945','18 Agustus 1945','22 Juni 1945','1 Juni 1945','B',20,'sedang'),
(1,'Lagu kebangsaan "Indonesia Raya" diciptakan oleh ...','Ismail Marzuki','W.R. Supratman','C. Simanjuntak','H. Mutahar','B',20,'mudah'),
(2,'Hasil dari 15 + 27 adalah ...','40','41','42','43','C',20,'mudah'),
(2,'Hasil dari 12 x 8 adalah ...','96','86','94','98','A',20,'mudah'),
(2,'Lanjutan deret 2, 4, 8, 16, ... adalah ...','32','24','30','36','A',20,'sedang'),
(2,'Sinonim kata "pandai" adalah ...','Bodoh','Cerdas','Malas','Lambat','B',20,'mudah'),
(2,'Jika 3x = 21, maka nilai x adalah ...','5','6','8','7','D',20,'mudah');
