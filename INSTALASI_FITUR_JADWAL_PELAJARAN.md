# Instalasi Fitur Jadwal Pelajaran

Fitur ini memungkinkan Wakil Kepala Sekolah Bidang Kurikulum untuk mengelola jadwal pelajaran untuk setiap kelas.

## Fitur

1. **Pengelolaan Jadwal Pelajaran**
   - Menampilkan daftar semua jadwal pelajaran
   - Filter berdasarkan tahun ajaran, semester, kelas, dan hari
   - Pencarian jadwal pelajaran
   - Validasi konflik jadwal (kelas atau guru yang sama pada waktu yang sama)

2. **Tambah Jadwal**
   - Menambahkan jadwal pelajaran baru
   - Memilih kelas, mata pelajaran, guru, hari, jam, dan ruangan
   - Validasi konflik jadwal otomatis
   - Sistem akan memeriksa apakah guru sudah ditugaskan untuk mengajar mata pelajaran di kelas tersebut

3. **Edit Jadwal**
   - Mengubah jadwal pelajaran yang sudah ada
   - Validasi konflik jadwal saat update
   - Dapat mengubah status jadwal (aktif/nonaktif)

4. **Hapus Jadwal**
   - Menghapus jadwal pelajaran yang sudah tidak diperlukan

## Instalasi

### 1. Pastikan Tabel Sudah Ada

Pastikan tabel `jadwal_pelajaran` sudah ada di database. Tabel ini biasanya sudah ada di file `database_structure.sql` atau `database_akademik.sql`.

Jika belum ada, buat tabel dengan script berikut:

```sql
CREATE TABLE IF NOT EXISTS `jadwal_pelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kelas_id` int(11) NOT NULL,
  `mata_pelajaran_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `semester` enum('1','2') DEFAULT '1',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `kelas_id` (`kelas_id`),
  KEY `mata_pelajaran_id` (`mata_pelajaran_id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_hari` (`hari`),
  KEY `idx_tahun_ajaran` (`tahun_ajaran`),
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 2. Pastikan Role Sudah Tersedia

Pastikan role `wakil_kepala_sekolah_bidang_kurikulum` sudah ada di database. Jika belum, jalankan script `database_update_role_kurikulum.sql`.

### 3. Assign Role ke User

Assign role `wakil_kepala_sekolah_bidang_kurikulum` ke user yang akan mengelola jadwal:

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
2. Akses menu "Jadwal Pelajaran" di sidebar (di bawah menu "Data Mengajar")
3. Halaman pengelolaan jadwal akan ditampilkan

### Menambah Jadwal

1. Klik tombol "Tambah Jadwal"
2. Pilih Tahun Ajaran (format: YYYY/YYYY, contoh: 2024/2025)
3. Pilih Semester (1 atau 2)
4. Pilih Kelas
5. Pilih Mata Pelajaran
6. Pilih Guru (akan muncul setelah memilih kelas dan mata pelajaran)
7. Pilih Hari (Senin, Selasa, Rabu, Kamis, Jumat, Sabtu)
8. Pilih Jam Mulai dan Jam Selesai
9. Isi Ruangan (opsional)
10. Klik "Simpan"

### Mengedit Jadwal

1. Klik tombol "Edit" pada jadwal yang ingin diubah
2. Ubah data sesuai kebutuhan
3. Klik "Update"

### Menghapus Jadwal

1. Klik tombol "Hapus" pada jadwal yang ingin dihapus
2. Konfirmasi penghapusan
3. Jadwal akan dihapus secara permanen

### Filter dan Pencarian

1. Gunakan filter berdasarkan:
   - Tahun Ajaran
   - Semester
   - Kelas
   - Hari
2. Gunakan pencarian untuk mencari jadwal berdasarkan kelas, mata pelajaran, guru, atau ruangan
3. Klik "Cari" untuk menerapkan filter
4. Klik "Reset" untuk menghapus semua filter

## Validasi Konflik

Sistem akan memeriksa konflik jadwal secara otomatis:

1. **Konflik Kelas**: Tidak boleh ada 2 jadwal untuk kelas yang sama pada hari dan waktu yang sama
2. **Konflik Guru**: Tidak boleh ada 2 jadwal untuk guru yang sama pada hari dan waktu yang sama

Jika ada konflik, sistem akan menampilkan pesan error dan mencegah penyimpanan jadwal.

## Catatan Penting

1. **Guru harus sudah ditugaskan**
   - Guru yang dipilih harus sudah ditugaskan untuk mengajar mata pelajaran di kelas tersebut
   - Tugas mengajar dapat diatur di menu "Data Mengajar"

2. **Tahun Ajaran dan Semester**
   - Tahun ajaran format: YYYY/YYYY (contoh: 2024/2025)
   - Semester: 1 atau 2
   - Default tahun ajaran: Tahun saat ini / Tahun berikutnya
   - Default semester: 1

3. **Waktu Pelajaran**
   - Jam mulai harus lebih kecil dari jam selesai
   - Format waktu: HH:mm (contoh: 07:00, 08:40)

4. **Ruangan**
   - Ruangan bersifat opsional
   - Contoh: Lab. Komputer, Lab. IPA, Ruang Kelas, dll.

5. **Status Jadwal**
   - Aktif: Jadwal aktif digunakan
   - Nonaktif: Jadwal tidak aktif (tidak digunakan)

## File yang Dibuat/Diubah

### File Baru:
- `App/Models/Schedule.php` - Model untuk mengelola jadwal pelajaran
- `App/Controllers/JadwalController.php` - Controller untuk pengelolaan jadwal
- `App/Views/jadwal/index.php` - View untuk menampilkan daftar jadwal
- `App/Views/jadwal/create.php` - View untuk menambah jadwal
- `App/Views/jadwal/edit.php` - View untuk mengedit jadwal
- `INSTALASI_FITUR_JADWAL_PELAJARAN.md` - Dokumentasi ini

### File yang Diubah:
- `App/Views/templates/menu.php` - Menambahkan menu "Jadwal Pelajaran" dan mengubah label "Kurikulum" menjadi "Data Mengajar"

## Troubleshooting

### Error: "Tidak ada guru yang mengajar mata pelajaran ini di kelas ini"
- Pastikan guru sudah ditugaskan untuk mengajar mata pelajaran di kelas tersebut
- Tugas mengajar dapat diatur di menu "Data Mengajar"

### Error: "Konflik jadwal: Kelas sudah memiliki jadwal pada waktu yang sama"
- Kelas tidak boleh memiliki 2 jadwal pada hari dan waktu yang sama
- Pilih waktu yang berbeda atau kelas yang berbeda

### Error: "Konflik jadwal: Guru sudah mengajar di kelas lain pada waktu yang sama"
- Guru tidak boleh mengajar di 2 kelas yang berbeda pada hari dan waktu yang sama
- Pilih waktu yang berbeda atau guru yang berbeda

### Error: "Guru tidak ditemukan"
- Pastikan guru sudah terdaftar di sistem
- Pastikan guru memiliki status "aktif"
- Pastikan guru sudah ditugaskan untuk mengajar mata pelajaran di kelas tersebut

## Support

Jika mengalami masalah, silakan hubungi administrator sistem.

