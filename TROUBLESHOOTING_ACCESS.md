# Troubleshooting: Situs Tidak Dapat Dijangkau dari Handphone

## Langkah-langkah Troubleshooting

### 1. Cek IP Address Komputer

**Windows:**
```cmd
ipconfig
```
Cari `IPv4 Address` di bagian adapter WiFi/Ethernet yang sedang digunakan.

**Linux/Mac:**
```bash
ifconfig
```
atau
```bash
ip addr show
```

### 2. Pastikan Apache/XAMPP Listening di Semua Interface

**Buka file:** `C:\xampp\apache\conf\httpd.conf`

**Cari baris:**
```apache
Listen 80
```

**Ubah menjadi:**
```apache
Listen 0.0.0.0:80
```

Ini memastikan Apache listening di semua network interface, bukan hanya localhost.

**Restart Apache setelah perubahan.**

### 3. Cek Firewall

**Windows Firewall:**
1. Buka "Windows Defender Firewall"
2. Klik "Advanced settings"
3. Klik "Inbound Rules" → "New Rule"
4. Pilih "Port" → Next
5. Pilih "TCP" dan port "80" → Next
6. Pilih "Allow the connection" → Next
7. Centang semua (Domain, Private, Public) → Next
8. Beri nama "Apache HTTP Server" → Finish

**Atau via Command Prompt (Run as Administrator):**
```cmd
netsh advfirewall firewall add rule name="Apache HTTP Server" dir=in action=allow protocol=TCP localport=80
```

### 4. Pastikan Komputer dan Handphone dalam Jaringan yang Sama

- Handphone dan komputer harus terhubung ke WiFi yang sama
- Cek SSID WiFi di handphone dan komputer harus sama
- Jika menggunakan mobile hotspot, pastikan handphone sebagai hotspot dan komputer connect ke hotspot tersebut

### 5. Test dari Komputer Sendiri Dulu

Buka browser di komputer dan akses:
- `http://10.114.138.33/siakad/public`
- `http://localhost/siakad/public`

Jika localhost bisa tapi IP tidak bisa, kemungkinan masalah di konfigurasi Apache.

### 6. Cek Apache Error Log

**File:** `C:\xampp\apache\logs\error.log`

Cek apakah ada error terkait binding atau permission.

### 7. Alternatif: Gunakan Port Lain

Jika port 80 bermasalah, bisa gunakan port lain (contoh: 8080):

**Edit:** `C:\xampp\apache\conf\httpd.conf`
```apache
Listen 0.0.0.0:8080
```

**Edit:** `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
```apache
<VirtualHost *:8080>
    DocumentRoot "C:/xampp/htdocs"
    ServerName localhost
</VirtualHost>
```

**Restart Apache**

**Akses dari handphone:**
```
http://10.114.138.33:8080/siakad/public
```

### 8. Test Koneksi dari Handphone

**Ping test:**
Di handphone, install app "Network Tools" atau buka terminal, lalu:
```bash
ping 10.114.138.33
```

Jika ping tidak berhasil, berarti masalah di jaringan atau firewall.

### 9. Cek Apache Status

**Di XAMPP Control Panel:**
- Pastikan Apache status "Running" (hijau)
- Jika merah, klik "Logs" untuk melihat error

### 10. Alternatif: Gunakan ngrok (Untuk Testing dari Internet)

Jika perlu testing dari luar jaringan lokal:

1. Download ngrok: https://ngrok.com/
2. Jalankan:
```cmd
ngrok http 80
```
3. Gunakan URL yang diberikan ngrok (contoh: `https://abc123.ngrok.io`)

## Quick Fix Checklist

- [ ] IP address benar (cek dengan `ipconfig`)
- [ ] Apache listening di `0.0.0.0:80` (bukan hanya `localhost`)
- [ ] Firewall allow port 80
- [ ] Handphone dan komputer dalam WiFi yang sama
- [ ] Apache status "Running"
- [ ] Test dari komputer sendiri dulu (`http://10.114.138.33/siakad/public`)
- [ ] Path URL benar (mungkin perlu `/siakad/public` bukan `/siakad`)

## Format URL yang Benar

Berdasarkan struktur folder, URL yang benar adalah:
```
http://10.114.138.33/siakad/public
```

Bukan:
```
http://10.114.138.33/siakad
```

Karena file `index.php` ada di folder `public`.

