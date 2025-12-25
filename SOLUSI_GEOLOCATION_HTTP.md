# Solusi Masalah Geolocation di HTTP

## Masalah
Browser modern memblokir Geolocation API pada HTTP (kecuali localhost) untuk alasan keamanan. 

**Geolocation hanya bekerja pada:**
- ✅ HTTPS (secure connection)
- ✅ localhost (untuk development)
- ✅ 127.0.0.1 (localhost IP)
- ❌ HTTP dengan IP address (seperti `http://10.114.138.33`)

## Solusi

### Opsi 1: Setup HTTPS di XAMPP (Recommended untuk Development)

**Lihat file:** `SETUP_HTTPS_XAMPP.md`

**Quick Start:**
1. Jalankan script: `setup_https_xampp.bat` (sebagai Administrator)
2. Edit `httpd-ssl.conf` untuk konfigurasi VirtualHost
3. Update `App/Config/app.php` → `base_url` menjadi `https://...`
4. Restart Apache
5. Test dari browser dan handphone

### Opsi 2: Gunakan ngrok (Lebih Mudah, Tapi URL Berubah)

1. **Download ngrok:** https://ngrok.com/
2. **Jalankan:**
   ```cmd
   ngrok http 80
   ```
3. **Gunakan URL HTTPS yang diberikan** (contoh: `https://abc123.ngrok.io`)
4. **Update base_url di config:**
   ```php
   'base_url' => 'https://abc123.ngrok.io/siakad',
   ```

**Catatan:** URL ngrok akan berubah setiap kali restart (kecuali pakai akun berbayar).

### Opsi 3: Allow Insecure Geolocation di Browser (Tidak Disarankan)

**Chrome:**
1. Buka: `chrome://flags/#unsafely-treat-insecure-origin-as-secure`
2. Tambahkan URL HTTP Anda (contoh: `http://10.114.138.33`)
3. Pilih "Enabled"
4. Restart Chrome

**Catatan:** 
- Hanya untuk development
- Tidak disarankan untuk production
- Perlu dilakukan di setiap device

### Opsi 4: Gunakan Localhost (Hanya untuk Testing di Komputer)

Jika hanya testing di komputer sendiri:
1. Update `App/Config/app.php`:
   ```php
   'base_url' => 'http://localhost/siakad',
   ```
2. Akses: `http://localhost/siakad/public`

**Catatan:** Tidak bisa diakses dari handphone dengan metode ini.

## Rekomendasi

**Untuk Development:**
- ✅ Gunakan **HTTPS dengan self-signed certificate** (Opsi 1)
- ✅ Atau gunakan **ngrok** jika setup HTTPS terlalu rumit (Opsi 2)

**Untuk Production:**
- ✅ Gunakan **HTTPS dengan certificate dari Let's Encrypt** atau CA lainnya
- ✅ Jangan gunakan self-signed certificate di production

## Testing

Setelah setup HTTPS:

1. **Dari komputer:**
   - Akses: `https://10.114.138.33/siakad/public`
   - Accept certificate warning
   - Test presensi masuk
   - Geolocation harus bekerja

2. **Dari handphone:**
   - Pastikan handphone dan komputer dalam WiFi yang sama
   - Akses: `https://10.114.138.33/siakad/public`
   - Accept certificate warning
   - Test presensi masuk
   - Browser akan meminta izin lokasi
   - Klik "Allow"
   - Section debug lokasi akan menampilkan koordinat

## Troubleshooting

### Certificate Error
- Ini normal untuk self-signed certificate
- Klik "Advanced" → "Proceed" untuk development
- Untuk production, gunakan certificate dari CA

### Port 443 Already in Use
- Cek apakah ada aplikasi lain yang menggunakan port 443
- Atau gunakan port lain (misalnya 8443)

### HTTPS Tidak Bisa Diakses dari Handphone
- Pastikan firewall allow port 443
- Pastikan handphone dan komputer dalam WiFi yang sama
- Cek apakah IP address benar

## File yang Perlu Diubah

1. **App/Config/app.php:**
   ```php
   'base_url' => 'https://10.114.138.33/siakad',
   ```

2. **C:\xampp\apache\conf\httpd.conf:**
   - Enable SSL module
   - Enable SSL config

3. **C:\xampp\apache\conf\extra\httpd-ssl.conf:**
   - Tambahkan VirtualHost untuk IP address Anda

## Referensi

- [Mozilla: Geolocation API](https://developer.mozilla.org/en-US/docs/Web/API/Geolocation_API)
- [Chrome: Secure Contexts](https://developer.chrome.com/docs/privacy-sandbox/secure-contexts/)
- [XAMPP SSL Setup](https://www.apachefriends.org/docs/en/ssl-tls-https.html)

