-- Menambahkan kolom untuk setting presensi dan timezone ke tabel sekolah
-- Note: MySQL tidak mendukung IF NOT EXISTS pada ALTER TABLE ADD COLUMN
-- Jadi kita perlu mengecek terlebih dahulu atau menjalankan query secara manual

-- Cek dan tambahkan kolom timezone
SET @dbname = DATABASE();
SET @tablename = 'sekolah';
SET @columnname = 'timezone';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' VARCHAR(50) DEFAULT ''Asia/Jakarta'' COMMENT ''Zona waktu untuk aplikasi'' AFTER radius_presensi')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Cek dan tambahkan kolom presensi_masuk_mulai
SET @columnname = 'presensi_masuk_mulai';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TIME DEFAULT ''06:30:00'' COMMENT ''Waktu mulai presensi masuk'' AFTER timezone')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Cek dan tambahkan kolom presensi_masuk_selesai
SET @columnname = 'presensi_masuk_selesai';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TIME DEFAULT ''08:00:00'' COMMENT ''Waktu selesai presensi masuk'' AFTER presensi_masuk_mulai')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Cek dan tambahkan kolom presensi_masuk_batas_tepat_waktu
SET @columnname = 'presensi_masuk_batas_tepat_waktu';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TIME DEFAULT ''07:00:00'' COMMENT ''Batas waktu untuk dianggap tepat waktu'' AFTER presensi_masuk_selesai')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Cek dan tambahkan kolom presensi_pulang_mulai
SET @columnname = 'presensi_pulang_mulai';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TIME DEFAULT ''11:00:00'' COMMENT ''Waktu mulai presensi pulang'' AFTER presensi_masuk_batas_tepat_waktu')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Cek dan tambahkan kolom presensi_pulang_selesai
SET @columnname = 'presensi_pulang_selesai';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TIME DEFAULT ''14:00:00'' COMMENT ''Waktu selesai presensi pulang'' AFTER presensi_pulang_mulai')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Update data default jika kolom baru ditambahkan
UPDATE `sekolah` 
SET 
    `timezone` = 'Asia/Jakarta',
    `presensi_masuk_mulai` = '06:30:00',
    `presensi_masuk_selesai` = '08:00:00',
    `presensi_masuk_batas_tepat_waktu` = '07:00:00',
    `presensi_pulang_mulai` = '11:00:00',
    `presensi_pulang_selesai` = '14:00:00'
WHERE `id` = 1 
  AND (`timezone` IS NULL OR `presensi_masuk_mulai` IS NULL);

