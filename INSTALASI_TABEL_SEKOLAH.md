# Instalasi Tabel Sekolah

## Deskripsi
File ini berisi instruksi untuk membuat tabel `sekolah` di database untuk menyimpan data profil sekolah dan konfigurasi lokasi presensi.

## Langkah-langkah Instalasi

### 1. Jalankan SQL Script

Jalankan file `database_sekolah.sql` di database Anda. Ada beberapa cara:

#### Cara 1: Menggunakan phpMyAdmin
1. Buka phpMyAdmin di browser (biasanya `http://localhost/phpmyadmin`)
2. Pilih database `siakad_db` (atau nama database Anda)
3. Klik tab "SQL"
4. Copy isi file `database_sekolah.sql` dan paste di textarea
5. Klik "Go" atau tekan Ctrl+Enter

#### Cara 2: Menggunakan Command Line (MySQL)
```bash
mysql -u root -p siakad_db < database_sekolah.sql
```

#### Cara 3: Menggunakan MySQL Workbench
1. Buka MySQL Workbench
2. Connect ke database
3. File → Open SQL Script → Pilih `database_sekolah.sql`
4. Jalankan script (Execute button)

### 2. Verifikasi Tabel

Setelah menjalankan script, verifikasi bahwa tabel `sekolah` sudah dibuat:

```sql
SHOW TABLES LIKE 'sekolah';
DESCRIBE sekolah;
```

### 3. Cek Data Default

Tabel akan otomatis memiliki 1 record default dengan ID = 1. Untuk melihat:

```sql
SELECT * FROM sekolah;
```

## Struktur Tabel

Tabel `sekolah` memiliki kolom berikut:

- `id` - Primary key (int, auto increment)
- `nama_sekolah` - Nama sekolah (varchar 255)
- `logo_sekolah` - Path logo sekolah (varchar 255, nullable)
- `nama_kepala_sekolah` - Nama kepala sekolah (varchar 100, nullable)
- `nip_kepala_sekolah` - NIP kepala sekolah (varchar 50, nullable)
- `alamat` - Alamat sekolah (text, nullable)
- `telepon` - Nomor telepon (varchar 20, nullable)
- `email` - Email sekolah (varchar 100, nullable)
- `website` - Website sekolah (varchar 255, nullable)
- `latitude` - Koordinat latitude (decimal 10,8, nullable)
- `longitude` - Koordinat longitude (decimal 11,8, nullable)
- `radius_presensi` - Radius presensi dalam meter (int, default: 200)
- `created_at` - Waktu pembuatan (datetime, auto)
- `updated_at` - Waktu update terakhir (datetime, auto)

## Penggunaan

Setelah tabel dibuat, data sekolah dapat diatur melalui:

1. **Halaman Admin → Pengaturan → Tab Sekolah**
   - Isi data sekolah
   - Upload logo
   - Set koordinat GPS (latitude/longitude)
   - Set radius presensi

2. **API/Model**
   ```php
   $schoolModel = $this->model('School');
   $schoolConfig = $schoolModel->getConfig();
   ```

## Catatan

- Tabel hanya memiliki 1 record (single record table)
- Jika data belum ada, sistem akan menggunakan nilai default
- Data akan otomatis di-create saat pertama kali diupdate melalui halaman pengaturan

## Troubleshooting

### Error: Table already exists
Jika tabel sudah ada, script akan skip pembuatan tabel. Tidak masalah, lanjutkan saja.

### Error: Access denied
Pastikan user database memiliki permission CREATE TABLE.

### Data tidak tersimpan
1. Pastikan tabel sudah dibuat
2. Cek permission file/directory untuk upload logo
3. Cek log error di PHP error log

## Support

Jika mengalami masalah, cek:
1. File `database_sekolah.sql` sudah benar
2. Database connection di `App/Config/database.php` sudah benar
3. Tabel `sekolah` sudah dibuat dengan benar

