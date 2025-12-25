-- Script untuk Manajemen Kurikulum
-- Menambahkan tabel curriculums dan update phases
-- IMPORTANT: Pastikan tabel phases menggunakan engine InnoDB sebelum menjalankan script ini

-- Step 1: Buat tabel Kurikulum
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

-- Step 2: Pastikan tabel phases menggunakan engine InnoDB
-- Jika tabel phases menggunakan engine MyISAM, ubah ke InnoDB terlebih dahulu
ALTER TABLE `phases` ENGINE=InnoDB;

-- Step 3: Tambahkan kolom curriculum_id jika belum ada
-- Cek dulu apakah kolom sudah ada
SET @col_exists = (
    SELECT COUNT(*) 
    FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
      AND TABLE_NAME = 'phases' 
      AND COLUMN_NAME = 'curriculum_id'
);

-- Jika kolom belum ada, tambahkan
SET @sql = IF(@col_exists = 0,
    'ALTER TABLE `phases` ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`',
    'SELECT "Column curriculum_id already exists" AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 4: Tambahkan index jika belum ada
SET @idx_exists = (
    SELECT COUNT(*) 
    FROM information_schema.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
      AND TABLE_NAME = 'phases' 
      AND INDEX_NAME = 'curriculum_id'
);

SET @sql = IF(@idx_exists = 0,
    'ALTER TABLE `phases` ADD KEY `curriculum_id` (`curriculum_id`)',
    'SELECT "Index curriculum_id already exists" AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 5: Hapus foreign key lama jika ada (jika ada constraint dengan nama berbeda)
SET @fk_name = (
    SELECT CONSTRAINT_NAME 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
      AND TABLE_NAME = 'phases' 
      AND COLUMN_NAME = 'curriculum_id' 
      AND REFERENCED_TABLE_NAME = 'curriculums'
    LIMIT 1
);

SET @sql = IF(@fk_name IS NOT NULL,
    CONCAT('ALTER TABLE `phases` DROP FOREIGN KEY `', @fk_name, '`'),
    'SELECT "No existing foreign key to drop" AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 6: Tambahkan foreign key
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
      AND TABLE_NAME = 'phases' 
      AND COLUMN_NAME = 'curriculum_id' 
      AND REFERENCED_TABLE_NAME = 'curriculums'
);

SET @sql = IF(@fk_exists = 0,
    'ALTER TABLE `phases` ADD CONSTRAINT `phases_curriculum_fk` FOREIGN KEY (`curriculum_id`) REFERENCES `curriculums` (`id`) ON DELETE SET NULL',
    'SELECT "Foreign key already exists" AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update phases untuk tetap support subject_id (untuk backward compatibility)
-- phases bisa terkait dengan curriculum atau subject langsung

-- Insert data kurikulum default
INSERT INTO `curriculums` (`name`, `code`, `description`, `is_active`) VALUES
('Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
('Kurikulum 2013', 'K13', 'Kurikulum 2013', 0)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

