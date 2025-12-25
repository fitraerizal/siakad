-- ============================================
-- SCRIPT PERBAIKAN FOREIGN KEY ERROR
-- Jalankan step by step di phpMyAdmin
-- ============================================

-- ============================================
-- STEP 1: Pastikan tabel curriculums ada
-- ============================================
CREATE TABLE IF NOT EXISTS `curriculums` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT 'Nama kurikulum',
  `code` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_unique` (`code`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- STEP 2: Cek dan ubah engine phases ke InnoDB (jika perlu)
-- ============================================
-- Jalankan query ini untuk cek:
-- SHOW CREATE TABLE `phases`;

-- Jika engine bukan InnoDB, jalankan:
-- ALTER TABLE `phases` ENGINE=InnoDB;

-- ============================================
-- STEP 3: Cari dan hapus foreign key lama (jika ada)
-- ============================================
-- Jalankan query ini untuk cari nama constraint:
-- SELECT CONSTRAINT_NAME 
-- FROM information_schema.KEY_COLUMN_USAGE 
-- WHERE TABLE_SCHEMA = DATABASE() 
--   AND TABLE_NAME = 'phases' 
--   AND COLUMN_NAME = 'curriculum_id'
--   AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Jika ada hasil, hapus dengan nama constraint yang ditemukan:
-- ALTER TABLE `phases` DROP FOREIGN KEY `nama_constraint_yang_ditemukan`;

-- Atau coba hapus dengan nama default:
-- ALTER TABLE `phases` DROP FOREIGN KEY `phases_curriculum_fk`;

-- ============================================
-- STEP 4: Hapus index curriculum_id jika ada
-- ============================================
-- Cek dulu apakah index ada:
-- SHOW INDEX FROM `phases` WHERE Key_name = 'curriculum_id';

-- Jika ada, hapus:
-- ALTER TABLE `phases` DROP INDEX `curriculum_id`;

-- ============================================
-- STEP 5: Hapus kolom curriculum_id jika sudah ada
-- ============================================
-- Cek dulu apakah kolom ada:
-- SHOW COLUMNS FROM `phases` LIKE 'curriculum_id';

-- Jika ada, hapus:
-- ALTER TABLE `phases` DROP COLUMN `curriculum_id`;

-- ============================================
-- STEP 6: Tambahkan kolom curriculum_id baru
-- ============================================
ALTER TABLE `phases` 
ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`;

-- ============================================
-- STEP 7: Tambahkan index
-- ============================================
ALTER TABLE `phases` 
ADD KEY `curriculum_id` (`curriculum_id`);

-- ============================================
-- STEP 8: Insert data default ke curriculums
-- ============================================
INSERT IGNORE INTO `curriculums` (`id`, `name`, `code`, `description`, `is_active`) VALUES
(1, 'Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
(2, 'Kurikulum 2013', 'K13', 'Kurikulum 2013', 0);

-- ============================================
-- STEP 9: Verifikasi sebelum membuat foreign key
-- ============================================
-- Pastikan:
-- 1. Tabel curriculums ada dan punya PRIMARY KEY di kolom id
-- 2. Kolom curriculums.id adalah int(11)
-- 3. Tabel phases menggunakan InnoDB
-- 4. Kolom phases.curriculum_id adalah int(11)

-- Cek dengan query ini:
-- SELECT 
--   TABLE_NAME, 
--   ENGINE 
-- FROM information_schema.TABLES 
-- WHERE TABLE_SCHEMA = DATABASE() 
--   AND TABLE_NAME IN ('curriculums', 'phases');

-- Cek tipe data:
-- DESCRIBE `curriculums`;
-- DESCRIBE `phases`;

-- ============================================
-- STEP 10: Tambahkan foreign key
-- ============================================
ALTER TABLE `phases` 
ADD CONSTRAINT `phases_curriculum_fk` 
FOREIGN KEY (`curriculum_id`) 
REFERENCES `curriculums` (`id`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;

