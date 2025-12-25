-- Script untuk Manajemen Kurikulum (Versi Sederhana)
-- Jalankan script ini step by step di phpMyAdmin

-- ============================================
-- STEP 1: Buat tabel curriculums
-- ============================================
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
-- STEP 2: Pastikan tabel phases menggunakan InnoDB
-- ============================================
-- Jalankan ini jika tabel phases menggunakan MyISAM
-- ALTER TABLE `phases` ENGINE=InnoDB;

-- ============================================
-- STEP 3: Tambahkan kolom curriculum_id
-- ============================================
-- Hapus kolom dulu jika sudah ada (untuk reset)
-- ALTER TABLE `phases` DROP COLUMN IF EXISTS `curriculum_id`;

-- Tambahkan kolom curriculum_id
ALTER TABLE `phases` 
ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`;

-- ============================================
-- STEP 4: Tambahkan index
-- ============================================
ALTER TABLE `phases` 
ADD KEY `curriculum_id` (`curriculum_id`);

-- ============================================
-- STEP 5: Hapus foreign key lama jika ada
-- ============================================
-- Cek dulu nama constraint yang ada:
-- SELECT CONSTRAINT_NAME 
-- FROM information_schema.KEY_COLUMN_USAGE 
-- WHERE TABLE_SCHEMA = DATABASE() 
--   AND TABLE_NAME = 'phases' 
--   AND COLUMN_NAME = 'curriculum_id';

-- Jika ada, hapus dengan nama constraint yang ditemukan:
-- ALTER TABLE `phases` DROP FOREIGN KEY `nama_constraint_yang_ditemukan`;

-- ============================================
-- STEP 6: Tambahkan foreign key
-- ============================================
ALTER TABLE `phases` 
ADD CONSTRAINT `phases_curriculum_fk` 
FOREIGN KEY (`curriculum_id`) 
REFERENCES `curriculums` (`id`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;

-- ============================================
-- STEP 7: Insert data kurikulum default
-- ============================================
INSERT INTO `curriculums` (`name`, `code`, `description`, `is_active`) VALUES
('Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
('Kurikulum 2013', 'K13', 'Kurikulum 2013', 0)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

