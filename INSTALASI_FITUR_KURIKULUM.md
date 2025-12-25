# Instalasi Fitur Pengelolaan Data Mengajar Guru

Fitur ini memungkinkan Wakil Kepala Sekolah Bidang Kurikulum untuk mengelola data mengajar guru, menentukan siapa yang mengajar mata pelajaran apa, dan mengatur tugas mengajar di berbagai kelas.

## Fitur

1. **Pengelolaan Data Mengajar Guru**
   - Menampilkan daftar semua data mengajar guru
   - Filter berdasarkan tahun ajaran, guru, mata pelajaran, dan kelas
   - Pencarian data mengajar

2. **Tambah Data Mengajar**
   - Menambahkan data mengajar baru untuk guru
   - Setiap guru dapat mengajar lebih dari 1 mata pelajaran
   - Setiap guru dapat mengajar di semua jenjang kelas
   - Opsi untuk mengajar semua kelas atau kelas spesifik

3. **Edit Data Mengajar**
   - Mengubah data mengajar yang sudah ada
   - Validasi untuk mencegah duplikasi data

4. **Hapus Data Mengajar**
   - Menghapus data mengajar yang sudah tidak diperlukan

## Instalasi

### 1. Update Role di Database

Jalankan script SQL berikut untuk memperbarui nama role:

```sql
-- File: database_update_role_kurikulum.sql
UPDATE `roles` 
SET `nama_role` = 'wakil_kepala_sekolah_bidang_kurikulum',
    `deskripsi` = 'Wakil Kepala Sekolah Bidang Kurikulum'
WHERE `nama_role` = 'wakil_kepala_sekolah_kurikulum';

-- Jika role belum ada, insert
INSERT INTO `roles` (`nama_role`, `deskripsi`) 
SELECT 'wakil_kepala_sekolah_bidang_kurikulum', 'Wakil Kepala Sekolah Bidang Kurikulum'
WHERE NOT EXISTS (
    SELECT 1 FROM `roles` WHERE `nama_role` = 'wakil_kepala_sekolah_bidang_kurikulum'
);
```

### 2. Pastikan Tabel Sudah Ada

Pastikan tabel berikut sudah ada di database:
- `users` (tabel guru)
- `mata_pelajaran` (tabel mata pelajaran)
- `kelas` (tabel kelas)
- `guru_mata_pelajaran` (tabel relasi guru, mata pelajaran, dan kelas)

Jika belum ada, jalankan script `database_structure.sql` atau `database_akademik.sql`.

### 3. Assign Role ke User

Assign role `wakil_kepala_sekolah_bidang_kurikulum` ke user yang akan mengelola data mengajar:

```sql
-- Contoh: Assign role ke user dengan ID 5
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
2. Akses menu "Kurikulum" di sidebar
3. Halaman pengelolaan data mengajar akan ditampilkan

### Menambah Data Mengajar

1. Klik tombol "Tambah Data Mengajar"
2. Pilih Guru yang akan mengajar
3. Pilih Mata Pelajaran yang akan diajar
4. Pilih Tahun Ajaran (format: YYYY/YYYY, contoh: 2024/2025)
5. Pilih opsi kelas:
   - **Semua Kelas**: Guru akan mengajar mata pelajaran ini di semua kelas
   - **Kelas Spesifik**: Pilih kelas tertentu (atau kosongkan untuk semua kelas)
6. Klik "Simpan"

### Mengedit Data Mengajar

1. Klik tombol "Edit" pada data mengajar yang ingin diubah
2. Ubah data sesuai kebutuhan
3. Klik "Update"

### Menghapus Data Mengajar

1. Klik tombol "Hapus" pada data mengajar yang ingin dihapus
2. Konfirmasi penghapusan
3. Data akan dihapus secara permanen

### Filter dan Pencarian

1. Gunakan filter berdasarkan:
   - Tahun Ajaran
   - Guru
   - Mata Pelajaran
   - Kelas (termasuk opsi "Semua Kelas")
2. Gunakan pencarian untuk mencari data berdasarkan nama guru, mata pelajaran, atau kelas
3. Klik "Cari" untuk menerapkan filter
4. Klik "Reset" untuk menghapus semua filter

## Catatan Penting

1. **Setiap guru dapat mengajar lebih dari 1 mata pelajaran**
   - Sistem mendukung multiple mata pelajaran untuk satu guru

2. **Setiap guru dapat mengajar di semua jenjang kelas**
   - Guru dapat mengajar kelas 7, 8, dan 9

3. **Opsi "Semua Kelas"**
   - Jika dicentang, guru akan mengajar mata pelajaran di semua kelas
   - Data akan disimpan dengan `kelas_id = NULL`

4. **Validasi Duplikasi**
   - Sistem akan mencegah duplikasi data mengajar untuk kombinasi yang sama (guru, mata pelajaran, kelas, tahun ajaran)

5. **Tahun Ajaran**
   - Format: YYYY/YYYY (contoh: 2024/2025)
   - Default: Tahun saat ini / Tahun berikutnya

## File yang Dibuat/Diubah

### File Baru:
- `App/Models/TeacherSubject.php` - Model untuk mengelola data guru_mata_pelajaran
- `App/Controllers/KurikulumController.php` - Controller untuk pengelolaan data mengajar
- `App/Views/kurikulum/index.php` - View untuk menampilkan daftar data mengajar
- `App/Views/kurikulum/create.php` - View untuk menambah data mengajar
- `App/Views/kurikulum/edit.php` - View untuk mengedit data mengajar
- `database_update_role_kurikulum.sql` - Script SQL untuk update role

### File yang Diubah:
- `App/Views/templates/menu.php` - Sudah ada menu untuk kurikulum (tidak perlu diubah)

## Troubleshooting

### Error: "Role tidak ditemukan"
- Pastikan script SQL untuk update role sudah dijalankan
- Pastikan user memiliki role `wakil_kepala_sekolah_bidang_kurikulum`

### Error: "Data mengajar sudah ada"
- Sistem mencegah duplikasi data mengajar
- Pastikan kombinasi guru, mata pelajaran, kelas, dan tahun ajaran unik

### Error: "Guru tidak ditemukan"
- Pastikan guru sudah terdaftar di sistem
- Pastikan guru memiliki status "aktif"

### Error: "Mata pelajaran tidak ditemukan"
- Pastikan mata pelajaran sudah terdaftar di sistem
- Pastikan mata pelajaran memiliki status "aktif"

## Support

Jika mengalami masalah, silakan hubungi administrator sistem.

