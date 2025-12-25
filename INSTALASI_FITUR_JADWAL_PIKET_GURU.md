# Instalasi Fitur Jadwal Piket Guru

Fitur ini memungkinkan Wakil Kepala Sekolah Bidang Kurikulum untuk mengelola jadwal piket guru berdasarkan hari dalam seminggu.

## Fitur

1. **Pengelolaan Jadwal Piket Guru**
   - Menampilkan daftar semua jadwal piket guru
   - Menampilkan jadwal piket dalam format grid per hari
   - Filter berdasarkan tahun ajaran, semester, dan hari
   - Pencarian jadwal piket berdasarkan nama guru
   - Validasi duplikasi (guru tidak boleh memiliki 2 jadwal piket pada hari yang sama untuk tahun ajaran dan semester yang sama)

2. **Tambah Jadwal Piket**
   - Menambahkan jadwal piket guru baru
   - Memilih guru, hari, tahun ajaran, dan semester
   - Validasi duplikasi otomatis

3. **Edit Jadwal Piket**
   - Mengubah jadwal piket yang sudah ada
   - Validasi duplikasi saat update
   - Dapat mengubah status jadwal piket (aktif/nonaktif)

4. **Hapus Jadwal Piket**
   - Menghapus jadwal piket yang sudah tidak diperlukan

## Instalasi

### 1. Buat Tabel Database

Jalankan script SQL berikut untuk membuat tabel `jadwal_piket_guru`:

```sql
CREATE TABLE IF NOT EXISTS `jadwal_piket_guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `semester` enum('1','2') DEFAULT '1',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_hari` (`hari`),
  KEY `idx_tahun_ajaran` (`tahun_ajaran`),
  KEY `idx_status` (`status`),
  UNIQUE KEY `guru_hari_tahun_semester_unique` (`guru_id`, `hari`, `tahun_ajaran`, `semester`),
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Atau jalankan file `database_jadwal_piket_guru.sql`:

```bash
mysql -u username -p database_name < database_jadwal_piket_guru.sql
```

### 2. Pastikan Role Sudah Tersedia

Pastikan role `wakil_kepala_sekolah_bidang_kurikulum` sudah ada di database. Jika belum, jalankan script `database_update_role_kurikulum.sql`.

### 3. Assign Role ke User

Assign role `wakil_kepala_sekolah_bidang_kurikulum` ke user yang akan mengelola jadwal piket:

```sql
INSERT INTO `user_roles` (`user_id`, `role_id`) 
SELECT 5, r.id 
FROM `roles` r 
WHERE r.nama_role = 'wakil_kepala_sekolah_bidang_kurikulum'
AND NOT EXISTS (
    SELECT 1 FROM `user_roles` ur 
    WHERE ur.user_id = 5 
    AND ur.role_id = r.id
);
```

## Penggunaan

### Akses Fitur

1. Login sebagai user dengan role `wakil_kepala_sekolah_bidang_kurikulum`
2. Akses menu "Jadwal Piket" di sidebar (di bawah menu "Jadwal Pelajaran")
3. Halaman pengelolaan jadwal piket akan ditampilkan

### Menambah Jadwal Piket

1. Klik tombol "Tambah Jadwal Piket"
2. Pilih Tahun Ajaran (format: YYYY/YYYY, contoh: 2024/2025)
3. Pilih Semester (1 atau 2)
4. Pilih Guru
5. Pilih Hari (Senin, Selasa, Rabu, Kamis, Jumat, Sabtu)
6. Pilih Status (Aktif/Nonaktif)
7. Klik "Simpan"

### Mengedit Jadwal Piket

1. Klik tombol "Edit" pada jadwal piket yang ingin diubah
2. Ubah data sesuai kebutuhan
3. Klik "Update"

### Menghapus Jadwal Piket

1. Klik tombol "Hapus" pada jadwal piket yang ingin dihapus
2. Konfirmasi penghapusan
3. Jadwal piket akan dihapus secara permanen

### Filter dan Pencarian

1. Gunakan filter berdasarkan:
   - Tahun Ajaran
   - Semester
   - Hari
2. Gunakan pencarian untuk mencari jadwal piket berdasarkan nama guru, nomor HP, atau email
3. Klik "Cari" untuk menerapkan filter
4. Klik "Reset" untuk menghapus semua filter

### Tampilan Grid

Jadwal piket ditampilkan dalam format grid per hari:
- Setiap hari (Senin-Sabtu) ditampilkan dalam card terpisah
- Menampilkan daftar guru yang bertugas piket pada hari tersebut
- Menampilkan informasi kontak guru (nomor HP)
- Menampilkan status jadwal piket (Aktif/Nonaktif)
- Menyediakan tombol Edit dan Hapus untuk setiap jadwal

## Validasi

Sistem akan memeriksa duplikasi jadwal piket secara otomatis:

1. **Duplikasi Guru**: Tidak boleh ada 2 jadwal piket untuk guru yang sama pada hari yang sama untuk tahun ajaran dan semester yang sama

Jika ada duplikasi, sistem akan menampilkan pesan error dan mencegah penyimpanan jadwal piket.

## Catatan Penting

1. **Tahun Ajaran dan Semester**
   - Tahun ajaran format: YYYY/YYYY (contoh: 2024/2025)
   - Semester: 1 atau 2
   - Default tahun ajaran: Tahun saat ini / Tahun berikutnya
   - Default semester: 1

2. **Hari Piket**
   - Hari: Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
   - Setiap guru hanya bisa memiliki 1 jadwal piket per hari untuk setiap tahun ajaran dan semester

3. **Status Jadwal Piket**
   - Aktif: Jadwal piket aktif digunakan
   - Nonaktif: Jadwal piket tidak aktif (tidak digunakan)

4. **Guru**
   - Hanya guru dengan status "aktif" yang dapat ditugaskan untuk piket
   - Guru harus memiliki jenis_user = 'guru'

## File yang Dibuat/Diubah

### File Baru:
- `database_jadwal_piket_guru.sql` - Script SQL untuk membuat tabel jadwal_piket_guru
- `App/Models/PiketGuru.php` - Model untuk mengelola jadwal piket guru
- `App/Controllers/PiketController.php` - Controller untuk pengelolaan jadwal piket
- `App/Views/piket/index.php` - View untuk menampilkan daftar jadwal piket
- `App/Views/piket/create.php` - View untuk menambah jadwal piket
- `App/Views/piket/edit.php` - View untuk mengedit jadwal piket
- `INSTALASI_FITUR_JADWAL_PIKET_GURU.md` - Dokumentasi ini

### File yang Diubah:
- `App/Views/templates/menu.php` - Menambahkan menu "Jadwal Piket" untuk role wakil_kepala_sekolah_bidang_kurikulum

## Troubleshooting

### Error: "Guru sudah memiliki jadwal piket pada hari tersebut untuk tahun ajaran dan semester yang sama"
- Setiap guru hanya bisa memiliki 1 jadwal piket per hari untuk setiap tahun ajaran dan semester
- Pilih hari yang berbeda atau guru yang berbeda
- Atau edit jadwal piket yang sudah ada

### Error: "Guru tidak ditemukan"
- Pastikan guru sudah terdaftar di sistem
- Pastikan guru memiliki status "aktif"
- Pastikan guru memiliki jenis_user = 'guru'

### Error: "Tidak ada guru yang tersedia"
- Pastikan ada guru dengan status "aktif" di sistem
- Pastikan guru memiliki jenis_user = 'guru'
- Tambahkan guru baru melalui menu "Guru" jika diperlukan

## Support

Jika mengalami masalah, silakan hubungi administrator sistem.

