-- ============================================
-- SCRIPT FINAL: Perbaikan Foreign Key Error
-- Jalankan di phpMyAdmin
-- ============================================

-- STEP 1: Buat tabel curriculums (jika belum ada)
CREATE TABLE IF NOT EXISTS `curriculums` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_unique` (`code`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- STEP 2: Pastikan engine InnoDB untuk phases
ALTER TABLE `phases` ENGINE=InnoDB;

-- STEP 3: Hapus foreign key lama jika ada (jalankan satu per satu jika error)
-- Cek dulu dengan query ini:
-- SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE 
-- WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'phases' 
--   AND COLUMN_NAME = 'curriculum_id' AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Jika ada hasil, hapus dengan nama constraint yang ditemukan:
-- ALTER TABLE `phases` DROP FOREIGN KEY `nama_constraint_yang_ditemukan`;

-- STEP 4: Hapus kolom curriculum_id jika sudah ada (skip jika error "column doesn't exist")
-- Hapus index dulu
ALTER TABLE `phases` DROP INDEX `curriculum_id`;
-- Hapus kolom
ALTER TABLE `phases` DROP COLUMN `curriculum_id`;

-- STEP 5: Tambahkan kolom curriculum_id
ALTER TABLE `phases` 
ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`;

-- STEP 6: Tambahkan index
ALTER TABLE `phases` 
ADD KEY `curriculum_id` (`curriculum_id`);

-- STEP 7: Insert data default
INSERT IGNORE INTO `curriculums` (`id`, `name`, `code`, `description`, `is_active`) VALUES
(1, 'Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
(2, 'Kurikulum 2013', 'K13', 'Kurikulum 2013', 0);

-- STEP 8: Update data phases yang mungkin sudah ada (set NULL dulu)
UPDATE `phases` SET `curriculum_id` = NULL WHERE `curriculum_id` IS NOT NULL;

-- STEP 9: Tambahkan foreign key
ALTER TABLE `phases` 
ADD CONSTRAINT `phases_curriculum_fk` 
FOREIGN KEY (`curriculum_id`) 
REFERENCES `curriculums` (`id`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;

