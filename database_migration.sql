-- Migration Script untuk menambahkan kolom username dan update jenis_user
-- Jalankan script ini jika tabel users sudah ada

-- Tambah kolom username
ALTER TABLE `users` 
ADD COLUMN `username` varchar(50) DEFAULT NULL AFTER `id`;

-- Buat index untuk username
ALTER TABLE `users` 
ADD UNIQUE KEY `idx_username` (`username`);

-- Update enum jenis_user untuk menambahkan 'admin'
ALTER TABLE `users` 
MODIFY COLUMN `jenis_user` enum('admin','guru','kepala_sekolah','staf') NOT NULL;

-- Update constraint: nomor_hp tidak wajib lagi (bisa NULL untuk admin)
ALTER TABLE `users` 
MODIFY COLUMN `nomor_hp` varchar(20) DEFAULT NULL;

-- Tambah role admin jika belum ada
INSERT IGNORE INTO `roles` (`nama_role`, `deskripsi`) VALUES
('admin', 'Administrator');

