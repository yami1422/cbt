-- =====================================================================
-- OPSIONAL: hanya jika Anda sudah punya database dari versi CodeIgniter 3
-- dan ingin memakainya kembali (data lama TIDAK hilang) pada versi CI4.
-- Jalankan sekali di phpMyAdmin pada database db_cbt.
--
-- Password lama tetap berlaku (sama-sama bcrypt / password_hash PHP).
-- =====================================================================
USE `db_cbt`;

-- Kolom baru: urutan tampil pilihan jawaban per peserta (fitur "acak pilihan jawaban")
ALTER TABLE `tb_ujian_soal`
  ADD COLUMN `urutan_opsi` VARCHAR(5) NOT NULL DEFAULT 'ABCDE' AFTER `urutan`;

-- Hapus panitia tidak lagi gagal jika panitia itu pernah membuat jadwal ujian
ALTER TABLE `tb_ujian` DROP FOREIGN KEY `fk_ujian_panitia`;
ALTER TABLE `tb_ujian`
  ADD CONSTRAINT `fk_ujian_panitia` FOREIGN KEY (`id_panitia`) REFERENCES `tb_panitia` (`id_panitia`) ON DELETE SET NULL;
