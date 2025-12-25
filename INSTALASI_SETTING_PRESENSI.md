# Instalasi Setting Presensi

File ini menjelaskan cara menginstall dan menggunakan fitur pengaturan presensi melalui halaman admin.

## Langkah Instalasi

### 1. Jalankan SQL Script

Jalankan file `database_presensi_settings.sql` di database MySQL untuk menambahkan kolom-kolom berikut ke tabel `sekolah`:

- `timezone` - Zona waktu untuk aplikasi
- `presensi_masuk_mulai` - Waktu mulai presensi masuk
- `presensi_masuk_selesai` - Waktu selesai presensi masuk
- `presensi_masuk_batas_tepat_waktu` - Batas waktu untuk dianggap tepat waktu
- `presensi_pulang_mulai` - Waktu mulai presensi pulang
- `presensi_pulang_selesai` - Waktu selesai presensi pulang

**Cara menjalankan:**
1. Buka phpMyAdmin atau tool database management lainnya
2. Pilih database yang digunakan
3. Buka tab SQL
4. Copy dan paste isi file `database_presensi_settings.sql`
5. Klik "Go" atau "Execute"

**Alternatif (jika script tidak bekerja):**
Jalankan query berikut secara manual (jika kolom belum ada):

```sql
ALTER TABLE `sekolah` 
ADD COLUMN `timezone` VARCHAR(50) DEFAULT 'Asia/Jakarta' COMMENT 'Zona waktu untuk aplikasi' AFTER `radius_presensi`,
ADD COLUMN `presensi_masuk_mulai` TIME DEFAULT '06:30:00' COMMENT 'Waktu mulai presensi masuk' AFTER `timezone`,
ADD COLUMN `presensi_masuk_selesai` TIME DEFAULT '08:00:00' COMMENT 'Waktu selesai presensi masuk' AFTER `presensi_masuk_mulai`,
ADD COLUMN `presensi_masuk_batas_tepat_waktu` TIME DEFAULT '07:00:00' COMMENT 'Batas waktu untuk dianggap tepat waktu' AFTER `presensi_masuk_selesai`,
ADD COLUMN `presensi_pulang_mulai` TIME DEFAULT '11:00:00' COMMENT 'Waktu mulai presensi pulang' AFTER `presensi_masuk_batas_tepat_waktu`,
ADD COLUMN `presensi_pulang_selesai` TIME DEFAULT '14:00:00' COMMENT 'Waktu selesai presensi pulang' AFTER `presensi_pulang_mulai`;
```

### 2. Update Data Default (Opsional)

Jika kolom sudah ditambahkan, update data default:

```sql
UPDATE `sekolah` 
SET 
    `timezone` = 'Asia/Jakarta',
    `presensi_masuk_mulai` = '06:30:00',
    `presensi_masuk_selesai` = '08:00:00',
    `presensi_masuk_batas_tepat_waktu` = '07:00:00',
    `presensi_pulang_mulai` = '11:00:00',
    `presensi_pulang_selesai` = '14:00:00'
WHERE `id` = 1;
```

## Cara Menggunakan

### 1. Akses Halaman Pengaturan

1. Login sebagai admin
2. Buka menu "Settings" atau "Pengaturan"
3. Klik tab "Presensi"

### 2. Setting Zona Waktu

Pilih zona waktu yang sesuai dengan lokasi sekolah:
- **Asia/Jakarta** (WIB) - Waktu Indonesia Barat
- **Asia/Makassar** (WITA) - Waktu Indonesia Tengah
- **Asia/Jayapura** (WIT) - Waktu Indonesia Timur
- **Asia/Pontianak** (WIB)
- **Asia/Banjarmasin** (WITA)

### 3. Setting Waktu Presensi Masuk

- **Waktu Mulai**: Waktu mulai presensi masuk (contoh: 06:30)
- **Waktu Selesai**: Waktu selesai presensi masuk (contoh: 08:00)
- **Batas Tepat Waktu**: Batas waktu untuk dianggap tepat waktu (contoh: 07:00)
  - Presensi sebelum batas ini = **Tepat Waktu**
  - Presensi setelah batas ini = **Terlambat**

### 4. Setting Waktu Presensi Pulang

- **Waktu Mulai**: Waktu mulai presensi pulang (contoh: 11:00)
- **Waktu Selesai**: Waktu selesai presensi pulang (contoh: 14:00)

### 5. Simpan Pengaturan

Klik tombol "Simpan Pengaturan Presensi" untuk menyimpan perubahan.

## Catatan Penting

1. **Perubahan Langsung Diterapkan**: Perubahan pengaturan akan langsung diterapkan setelah disimpan, tidak perlu restart aplikasi.

2. **Validasi Waktu**: 
   - Waktu mulai harus lebih awal dari waktu selesai
   - Batas tepat waktu harus berada dalam rentang waktu presensi masuk

3. **Format Waktu**: Gunakan format 24 jam (HH:mm), contoh: 06:30, 14:00

4. **Fallback**: Jika data tidak ada di database, sistem akan menggunakan nilai default dari file `App/Config/presensi.php`

5. **Timezone**: Perubahan timezone akan mempengaruhi seluruh sistem, termasuk waktu yang ditampilkan di dashboard dan presensi.

## Troubleshooting

### Error: "Kolom tidak ditemukan"
- Pastikan SQL script sudah dijalankan dengan benar
- Cek apakah kolom sudah ada di tabel `sekolah` menggunakan query:
  ```sql
  DESCRIBE sekolah;
  ```

### Error: "Gagal menyimpan pengaturan presensi"
- Pastikan user memiliki permission untuk update tabel `sekolah`
- Cek log error di server untuk detail lebih lanjut

### Waktu tidak sesuai
- Pastikan timezone sudah di-set dengan benar
- Cek apakah server menggunakan timezone yang sama dengan setting aplikasi

## File yang Telah Diubah

1. `database_presensi_settings.sql` - SQL script untuk menambahkan kolom
2. `App/Views/settings/index.php` - Menambahkan tab dan form presensi
3. `App/Controllers/SettingsController.php` - Menambahkan method `updatePresensi()`
4. `App/Core/Config.php` - Menambahkan method `getPresensiConfig()`
5. `App/init.php` - Update timezone dari database

## Update Controller Lain (Opsional)

Untuk menggunakan config dari database di controller lain, ganti:
```php
$presensiConfig = Config::get('presensi');
```

Menjadi:
```php
$presensiConfig = Config::getPresensiConfig();
```

Namun, perubahan ini tidak wajib karena `Config::getPresensiConfig()` sudah memiliki fallback ke file config jika database tidak tersedia.

