# Setup HTTPS untuk XAMPP (Development)

## Masalah
Browser modern (Chrome, Safari, Firefox) memblokir Geolocation API pada HTTP untuk alasan keamanan. Geolocation hanya bekerja pada:
- ✅ HTTPS (secure connection)
- ✅ localhost (untuk development)
- ✅ 127.0.0.1 (localhost IP)
- ❌ HTTP dengan IP address (seperti `http://10.114.138.33`)

## Solusi: Setup HTTPS di XAMPP

### Step 1: Buat Self-Signed Certificate

1. **Buka Command Prompt sebagai Administrator**
2. **Masuk ke folder XAMPP:**
   ```cmd
   cd C:\xampp\apache
   ```

3. **Buat folder untuk certificate (jika belum ada):**
   ```cmd
   mkdir conf\ssl.crt
   mkdir conf\ssl.key
   ```

4. **Generate private key:**
   ```cmd
   bin\openssl.exe genrsa -out conf\ssl.key\server.key 2048
   ```

5. **Generate certificate request:**
   ```cmd
   bin\openssl.exe req -new -key conf\ssl.key\server.key -out conf\ssl.key\server.csr
   ```
   Isi informasi yang diminta (bisa dikosongkan atau diisi sesuai kebutuhan):
   - Country Name: ID
   - State: (kosongkan atau isi)
   - City: (kosongkan atau isi)
   - Organization: (kosongkan atau isi)
   - Common Name: **10.114.138.33** (IP address server Anda - PENTING!)
   - Email: (kosongkan atau isi)

6. **Generate self-signed certificate:**
   ```cmd
   bin\openssl.exe x509 -req -days 365 -in conf\ssl.key\server.csr -signkey conf\ssl.key\server.key -out conf\ssl.crt\server.crt
   ```

### Step 2: Enable SSL Module di Apache

1. **Buka file:** `C:\xampp\apache\conf\httpd.conf`
2. **Cari baris (hapus tanda # di depan):**
   ```apache
   #LoadModule ssl_module modules/mod_ssl.so
   ```
   Ubah menjadi:
   ```apache
   LoadModule ssl_module modules/mod_ssl.so
   ```

3. **Cari baris:**
   ```apache
   #Include conf/extra/httpd-ssl.conf
   ```
   Ubah menjadi:
   ```apache
   Include conf/extra/httpd-ssl.conf
   ```

### Step 3: Konfigurasi SSL Virtual Host

1. **Buka file:** `C:\xampp\apache\conf\extra\httpd-ssl.conf`
2. **Cari section `<VirtualHost _default_:443>`**
3. **Ubah konfigurasi menjadi:**
   ```apache
   <VirtualHost _default_:443>
       DocumentRoot "C:/xampp/htdocs"
       ServerName 10.114.138.33:443
       ServerAdmin admin@localhost
       
       SSLEngine on
       SSLCertificateFile "C:/xampp/apache/conf/ssl.crt/server.crt"
       SSLCertificateKeyFile "C:/xampp/apache/conf/ssl.key/server.key"
       
       <Directory "C:/xampp/htdocs">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

4. **Jika aplikasi Anda di subfolder `siakad`, tambahkan VirtualHost khusus:**
   ```apache
   <VirtualHost 10.114.138.33:443>
       DocumentRoot "C:/xampp/htdocs/siakad/public"
       ServerName 10.114.138.33
       ServerAdmin admin@localhost
       
       SSLEngine on
       SSLCertificateFile "C:/xampp/apache/conf/ssl.crt/server.crt"
       SSLCertificateKeyFile "C:/xampp/apache/conf/ssl.key/server.key"
       
       <Directory "C:/xampp/htdocs/siakad/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

### Step 4: Buka Port 443 di Firewall

**Buka Command Prompt sebagai Administrator:**
```cmd
netsh advfirewall firewall add rule name="Apache HTTPS" dir=in action=allow protocol=TCP localport=443
```

### Step 5: Restart Apache

1. Buka **XAMPP Control Panel**
2. Klik **Stop** pada Apache
3. Klik **Start** pada Apache
4. Pastikan status **"Running"** (hijau)

### Step 6: Update Base URL di Config

**Edit file:** `App/Config/app.php`

**Ubah:**
```php
'base_url' => 'http://10.114.138.33/siakad',
```

**Menjadi:**
```php
'base_url' => 'https://10.114.138.33/siakad',
```

### Step 7: Test HTTPS

1. **Dari komputer:**
   - Buka browser
   - Akses: `https://10.114.138.33/siakad/public`
   - Akan muncul peringatan "Not Secure" (ini normal untuk self-signed certificate)
   - Klik **"Advanced"** → **"Proceed to 10.114.138.33 (unsafe)"**

2. **Dari handphone:**
   - Pastikan handphone dan komputer dalam WiFi yang sama
   - Buka browser
   - Akses: `https://10.114.138.33/siakad/public`
   - Akan muncul peringatan "Not Secure"
   - Klik **"Advanced"** → **"Proceed"** atau **"Accept Risk"**

### Step 8: Test Geolocation

1. Buka halaman presensi masuk
2. Browser akan meminta izin lokasi
3. Klik **"Allow"**
4. Section debug lokasi akan menampilkan koordinat Anda

## Troubleshooting

### Error: "Port 443 already in use"
- Cek apakah ada aplikasi lain yang menggunakan port 443
- Atau gunakan port lain (misalnya 8443) dan ubah konfigurasi

### Certificate Error di Browser
- Ini normal untuk self-signed certificate
- Klik "Advanced" → "Proceed" untuk development
- Untuk production, gunakan certificate dari Let's Encrypt atau CA lainnya

### HTTPS tidak bisa diakses dari handphone
- Pastikan firewall allow port 443
- Pastikan handphone dan komputer dalam WiFi yang sama
- Cek apakah IP address benar (gunakan `ipconfig`)

## Alternatif: Gunakan ngrok (Lebih Mudah)

Jika setup HTTPS terlalu rumit, bisa gunakan ngrok:

1. **Download ngrok:** https://ngrok.com/
2. **Jalankan:**
   ```cmd
   ngrok http 80
   ```
3. **Gunakan URL HTTPS yang diberikan ngrok** (contoh: `https://abc123.ngrok.io`)
4. **Update base_url di config:**
   ```php
   'base_url' => 'https://abc123.ngrok.io/siakad',
   ```

**Catatan:** URL ngrok akan berubah setiap kali restart (kecuali pakai akun berbayar).

## Catatan Penting

- ✅ Self-signed certificate hanya untuk **development/testing**
- ❌ Jangan gunakan self-signed certificate untuk **production**
- ✅ Untuk production, gunakan certificate dari **Let's Encrypt** atau **CA lainnya**
- ✅ HTTPS diperlukan untuk Geolocation API di browser modern

