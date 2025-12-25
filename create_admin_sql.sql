-- Script SQL untuk membuat akun Admin secara manual
-- Ganti password_hash dengan hasil dari Password::hash() atau gunakan script PHP

-- Contoh: Membuat admin dengan username 'admin' dan password 'admin123'
-- Password 'admin123' yang sudah di-hash (gunakan create_admin.php untuk generate hash yang benar)

-- Step 1: Insert user admin
-- GANTI password_hash dengan hash yang benar!
INSERT INTO `users` (`username`, `password`, `nama`, `email`, `jenis_user`, `status`) 
VALUES ('admin', 'password_hash_disini', 'Administrator', 'admin@siakad.local', 'admin', 'aktif');

-- Step 2: Get user_id yang baru dibuat (ganti 1 dengan ID yang sesuai)
-- Atau langsung gunakan LAST_INSERT_ID() jika menjalankan dalam satu query

-- Step 3: Get role_id untuk admin (biasanya ID 1 jika role admin adalah yang pertama di-insert)
SET @user_id = LAST_INSERT_ID();
SET @role_id = (SELECT id FROM roles WHERE nama_role = 'admin' LIMIT 1);

-- Step 4: Assign role admin ke user
INSERT INTO `user_roles` (`user_id`, `role_id`) 
VALUES (@user_id, @role_id);

-- Atau jika ingin langsung tanpa variable:
-- INSERT INTO `user_roles` (`user_id`, `role_id`) 
-- VALUES (LAST_INSERT_ID(), (SELECT id FROM roles WHERE nama_role = 'admin' LIMIT 1));

-- ============================================
-- CARA MENGGUNAKAN:
-- ============================================
-- 1. Buka file create_admin.php di browser: http://localhost/siakad/create_admin.php
--    ATAU
-- 2. Gunakan script PHP untuk generate password hash, lalu jalankan query di atas
--    ATAU
-- 3. Jalankan create_admin.php via CLI: php create_admin.php (jika ada CLI interface)

-- ============================================
-- GENERATE PASSWORD HASH (PHP):
-- ============================================
-- <?php
-- require 'App/init.php';
-- echo Password::hash('admin123');
-- ?>

