-- Migration Script: Mengubah enum kelompok dari A/B/C menjadi wajib/pilihan/muatan_lokal
-- Backup database sebelum menjalankan script ini!

-- Step 1: Migrasi data existing
-- A → wajib, B → pilihan, C → muatan_lokal
UPDATE `mata_pelajaran` 
SET `kelompok` = CASE 
    WHEN `kelompok` = 'A' THEN 'wajib'
    WHEN `kelompok` = 'B' THEN 'pilihan'
    WHEN `kelompok` = 'C' THEN 'muatan_lokal'
    ELSE `kelompok`
END
WHERE `kelompok` IN ('A', 'B', 'C');

-- Step 2: Hapus constraint enum yang lama
ALTER TABLE `mata_pelajaran` 
MODIFY COLUMN `kelompok` VARCHAR(20);

-- Step 3: Update data yang sudah di-migrasi untuk memastikan konsistensi
UPDATE `mata_pelajaran` 
SET `kelompok` = 'wajib' 
WHERE `kelompok` = 'A' OR `kelompok` = 'wajib';

UPDATE `mata_pelajaran` 
SET `kelompok` = 'pilihan' 
WHERE `kelompok` = 'B' OR `kelompok` = 'pilihan';

UPDATE `mata_pelajaran` 
SET `kelompok` = 'muatan_lokal' 
WHERE `kelompok` = 'C' OR `kelompok` = 'muatan_lokal';

-- Step 4: Ubah kembali menjadi enum dengan nilai baru
ALTER TABLE `mata_pelajaran` 
MODIFY COLUMN `kelompok` ENUM('wajib', 'pilihan', 'muatan_lokal') DEFAULT 'wajib';

-- Step 5: Update index jika diperlukan
-- Index sudah ada di idx_kelompok, tidak perlu diubah

-- Verifikasi
SELECT `kelompok`, COUNT(*) as jumlah 
FROM `mata_pelajaran` 
GROUP BY `kelompok`;

