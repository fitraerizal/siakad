-- Script untuk memperbaiki Foreign Key Error
-- Jalankan script ini step by step di phpMyAdmin

-- ============================================
-- STEP 1: Pastikan tabel curriculums sudah ada
-- ============================================
-- Jika belum ada, jalankan ini dulu:
CREATE TABLE IF NOT EXISTS `curriculums` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT 'Nama kurikulum, contoh: Kurikulum Merdeka, Kurikulum 2013',
  `code` varchar(50) DEFAULT NULL COMMENT 'Kode kurikulum',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_unique` (`code`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- STEP 2: Cek engine tabel phases
-- ============================================
-- Jalankan query ini untuk cek engine:
-- SHOW CREATE TABLE `phases`;

-- Jika engine bukan InnoDB, ubah dulu:
-- ALTER TABLE `phases` ENGINE=InnoDB;

-- ============================================
-- STEP 3: Hapus foreign key lama jika ada
-- ============================================
-- Cari nama constraint yang ada:
-- SELECT CONSTRAINT_NAME 
-- FROM information_schema.KEY_COLUMN_USAGE 
-- WHERE TABLE_SCHEMA = DATABASE() 
--   AND TABLE_NAME = 'phases' 
--   AND COLUMN_NAME = 'curriculum_id'
--   AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Jika ada hasil, hapus dengan nama constraint yang ditemukan:
-- ALTER TABLE `phases` DROP FOREIGN KEY `nama_constraint_yang_ditemukan`;

-- Atau hapus semua constraint yang terkait curriculum_id:
-- (Jalankan satu per satu jika ada beberapa)
-- ALTER TABLE `phases` DROP FOREIGN KEY `phases_curriculum_fk`;

-- ============================================
-- STEP 4: Hapus kolom curriculum_id jika sudah ada (untuk reset)
-- ============================================
-- Hapus index dulu jika ada
ALTER TABLE `phases` DROP INDEX IF EXISTS `curriculum_id`;

-- Hapus kolom
ALTER TABLE `phases` DROP COLUMN IF EXISTS `curriculum_id`;

-- ============================================
-- STEP 5: Tambahkan kolom curriculum_id baru
-- ============================================
ALTER TABLE `phases` 
ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`;

-- ============================================
-- STEP 6: Tambahkan index
-- ============================================
ALTER TABLE `phases` 
ADD KEY `curriculum_id` (`curriculum_id`);

-- ============================================
-- STEP 7: Pastikan tabel curriculums sudah ada data
-- ============================================
-- Insert data default jika belum ada
INSERT IGNORE INTO `curriculums` (`id`, `name`, `code`, `description`, `is_active`) VALUES
(1, 'Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
(2, 'Kurikulum 2013', 'K13', 'Kurikulum 2013', 0);

-- ============================================
-- STEP 8: Tambahkan foreign key
-- ============================================
-- Pastikan:
-- 1. Tabel curriculums sudah ada dan menggunakan InnoDB
-- 2. Kolom curriculums.id adalah int(11) dan PRIMARY KEY
-- 3. Tabel phases menggunakan InnoDB
-- 4. Kolom phases.curriculum_id adalah int(11)

ALTER TABLE `phases` 
ADD CONSTRAINT `phases_curriculum_fk` 
FOREIGN KEY (`curriculum_id`) 
REFERENCES `curriculums` (`id`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;

