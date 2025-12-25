# Panduan Memperbaiki Foreign Key Error

## Error yang terjadi:
```
#1005 - Can't create table `siakad_db`.`phases` (errno: 150 "Foreign key constraint is incorrectly formed")
```

## Solusi Step by Step:

### STEP 1: Pastikan tabel curriculums sudah dibuat
Jalankan query ini di phpMyAdmin:
```sql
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
```

### STEP 2: Cek engine tabel phases
Jalankan query ini:
```sql
SHOW CREATE TABLE `phases`;
```

**Jika engine bukan InnoDB**, ubah dengan:
```sql
ALTER TABLE `phases` ENGINE=InnoDB;
```

### STEP 3: Cari dan hapus foreign key lama (jika ada)
Cari nama constraint:
```sql
SELECT CONSTRAINT_NAME 
FROM information_schema.KEY_COLUMN_USAGE 
WHERE TABLE_SCHEMA = DATABASE() 
  AND TABLE_NAME = 'phases' 
  AND COLUMN_NAME = 'curriculum_id'
  AND REFERENCED_TABLE_NAME IS NOT NULL;
```

Jika ada hasil, hapus dengan nama constraint yang ditemukan:
```sql
ALTER TABLE `phases` DROP FOREIGN KEY `nama_constraint_yang_ditemukan`;
```

### STEP 4: Hapus kolom curriculum_id jika sudah ada
```sql
-- Hapus index dulu
ALTER TABLE `phases` DROP INDEX `curriculum_id`;

-- Hapus kolom
ALTER TABLE `phases` DROP COLUMN `curriculum_id`;
```

**Catatan:** Jika error "Column doesn't exist", abaikan saja dan lanjut ke step berikutnya.

### STEP 5: Tambahkan kolom curriculum_id
```sql
ALTER TABLE `phases` 
ADD COLUMN `curriculum_id` int(11) DEFAULT NULL AFTER `id`;
```

### STEP 6: Tambahkan index
```sql
ALTER TABLE `phases` 
ADD KEY `curriculum_id` (`curriculum_id`);
```

### STEP 7: Insert data default
```sql
INSERT IGNORE INTO `curriculums` (`id`, `name`, `code`, `description`, `is_active`) VALUES
(1, 'Kurikulum Merdeka', 'KM', 'Kurikulum Merdeka untuk pendidikan Indonesia', 1),
(2, 'Kurikulum 2013', 'K13', 'Kurikulum 2013', 0);
```

### STEP 8: Verifikasi sebelum membuat foreign key
Pastikan semua kondisi ini terpenuhi:
```sql
-- Cek engine tabel
SELECT TABLE_NAME, ENGINE 
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE() 
  AND TABLE_NAME IN ('curriculums', 'phases');

-- Cek struktur tabel
DESCRIBE `curriculums`;
DESCRIBE `phases`;
```

**Pastikan:**
- ✅ Tabel `curriculums` ada dan menggunakan InnoDB
- ✅ Tabel `phases` menggunakan InnoDB
- ✅ Kolom `curriculums.id` adalah `int(11)` dan PRIMARY KEY
- ✅ Kolom `phases.curriculum_id` adalah `int(11)`

### STEP 9: Tambahkan foreign key
```sql
ALTER TABLE `phases` 
ADD CONSTRAINT `phases_curriculum_fk` 
FOREIGN KEY (`curriculum_id`) 
REFERENCES `curriculums` (`id`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;
```

## Jika masih error:

1. **Cek apakah ada data di phases yang referensi curriculum_id yang tidak ada:**
```sql
SELECT p.* 
FROM phases p 
LEFT JOIN curriculums c ON p.curriculum_id = c.id 
WHERE p.curriculum_id IS NOT NULL 
  AND c.id IS NULL;
```

Jika ada hasil, update atau hapus data tersebut:
```sql
UPDATE phases SET curriculum_id = NULL WHERE curriculum_id NOT IN (SELECT id FROM curriculums);
```

2. **Cek charset dan collation:**
```sql
SHOW CREATE TABLE `curriculums`;
SHOW CREATE TABLE `phases`;
```

Pastikan charset dan collation sama (biasanya `utf8mb4` dan `utf8mb4_unicode_ci` atau `utf8mb4_general_ci`).

