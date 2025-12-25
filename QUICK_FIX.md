# Quick Fix: Akses dari Handphone Tidak Bisa

## ✅ SOLUSI CEPAT (Step by Step)

### Step 1: Cek IP Address Komputer
1. Buka **Command Prompt** (cmd)
2. Ketik: `ipconfig`
3. Cari **IPv4 Address** di bagian WiFi/Ethernet yang aktif
4. Contoh: `10.114.138.33` (atau IP lain)

### Step 2: Fix Apache Configuration

**Cara 1: Manual**
1. Buka file: `C:\xampp\apache\conf\httpd.conf`
2. Cari baris: `Listen 80`
3. Ubah menjadi: `Listen 0.0.0.0:80`
4. Save file
5. **Restart Apache** dari XAMPP Control Panel

**Cara 2: Menggunakan Script**
1. Klik kanan file `fix_apache_listen.bat`
2. Pilih **"Run as Administrator"**
3. Ikuti instruksi di script

### Step 3: Fix Firewall

**Windows Firewall:**
1. Buka **Command Prompt as Administrator**
2. Ketik:
```cmd
netsh advfirewall firewall add rule name="Apache HTTP Server" dir=in action=allow protocol=TCP localport=80
```
3. Tekan Enter

### Step 4: Test dari Komputer Sendiri

Buka browser di komputer dan akses:
```
http://10.114.138.33/siakad/public
```

Jika bisa diakses dari komputer, lanjut ke Step 5.

### Step 5: Test dari Handphone

1. **Pastikan handphone dan komputer dalam WiFi yang sama**
2. Buka browser di handphone
3. Akses: `http://10.114.138.33/siakad/public`

**CATATAN PENTING:**
- URL harus ada `/public` di akhir
- Contoh: `http://10.114.138.33/siakad/public` ✅
- Bukan: `http://10.114.138.33/siakad` ❌

## 🔍 Troubleshooting

### Jika masih tidak bisa:

1. **Cek Apache Status**
   - Buka XAMPP Control Panel
   - Pastikan Apache status **"Running"** (hijau)
   - Jika merah, klik "Logs" untuk lihat error

2. **Cek IP Address**
   - Pastikan IP address yang digunakan benar
   - Gunakan `ipconfig` untuk cek IP terbaru
   - IP bisa berubah jika reconnect WiFi

3. **Cek Firewall**
   - Buka Windows Defender Firewall
   - Klik "Advanced settings"
   - Cek "Inbound Rules" untuk port 80
   - Pastikan ada rule untuk Apache/HTTP

4. **Test Koneksi**
   - Di handphone, install app "Network Tools"
   - Ping ke IP komputer: `ping 10.114.138.33`
   - Jika ping gagal, masalah di jaringan/firewall

5. **Alternatif: Gunakan Port Lain**
   - Edit `httpd.conf`: `Listen 0.0.0.0:8080`
   - Restart Apache
   - Akses: `http://10.114.138.33:8080/siakad/public`

## 📝 Checklist

- [ ] IP address benar (cek dengan `ipconfig`)
- [ ] Apache listening di `0.0.0.0:80` (bukan `localhost`)
- [ ] Firewall allow port 80
- [ ] Handphone dan komputer dalam WiFi yang sama
- [ ] Apache status "Running"
- [ ] Test dari komputer sendiri berhasil
- [ ] URL benar: `http://[IP]/siakad/public`

## 🆘 Masih Tidak Bisa?

Jika semua sudah dicoba tapi masih tidak bisa, kemungkinan:
1. Router/Network blocking (cek network settings)
2. Antivirus blocking (temporary disable untuk test)
3. Windows Firewall masih blocking (cek advanced settings)
4. IP address berubah (cek lagi dengan `ipconfig`)

