# Konfigurasi Base URL untuk Testing di Mobile

## Cara Mengubah Base URL

Edit file `App/Config/app.php` dan ubah nilai `base_url`:

```php
'base_url' => 'http://10.114.138.33/siakad',
```

## Format yang Didukung

1. **Format Lengkap (Recommended)**
   ```php
   'base_url' => 'http://10.114.138.33/siakad',
   ```
   Atau dengan HTTPS:
   ```php
   'base_url' => 'https://10.114.138.33/siakad',
   ```

2. **Format IP/Domain Saja**
   ```php
   'base_url' => '10.114.138.33',
   ```
   Sistem akan otomatis menambahkan protocol (http/https) dan path.

3. **Auto-detect (Default)**
   ```php
   'base_url' => '',  // atau null
   ```
   Sistem akan menggunakan HTTP_HOST dari server.

## Catatan Penting

1. **Pastikan IP Address Benar**: Gunakan IP address komputer/server yang menjalankan aplikasi, bukan IP handphone.

2. **Pastikan Komputer dan Handphone dalam Jaringan yang Sama**: Untuk testing di handphone, pastikan komputer dan handphone terhubung ke jaringan WiFi yang sama.

3. **Path Folder**: Sesuaikan path `/siakad` dengan struktur folder aplikasi Anda:
   - Jika aplikasi di root: `'http://10.114.138.33'`
   - Jika aplikasi di subfolder: `'http://10.114.138.33/siakad'`

4. **Firewall**: Pastikan firewall di komputer/server mengizinkan koneksi dari jaringan lokal.

5. **Apache/XAMPP**: Pastikan Apache/XAMPP sudah berjalan dan bisa diakses dari IP tersebut.

## Testing

1. Buka browser di handphone
2. Akses: `http://10.114.138.33/siakad/public`
3. Jika berhasil, halaman login akan muncul

## Troubleshooting

- **Tidak bisa akses dari handphone**: 
  - Cek IP address komputer (gunakan `ipconfig` di Windows atau `ifconfig` di Linux)
  - Pastikan firewall mengizinkan port 80/443
  - Pastikan Apache/XAMPP listening di semua interface (0.0.0.0)

- **Base URL tidak berubah**:
  - Clear cache browser
  - Restart Apache/XAMPP
  - Cek file `App/Config/app.php` sudah tersimpan

