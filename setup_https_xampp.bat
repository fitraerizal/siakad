@echo off
echo ========================================
echo Setup HTTPS untuk XAMPP
echo ========================================
echo.
echo Script ini akan membantu setup HTTPS di XAMPP untuk development.
echo.
echo CATATAN: Script ini memerlukan Administrator privileges.
echo.

REM Check if running as Administrator
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Script ini harus dijalankan sebagai Administrator!
    echo.
    echo Klik kanan pada file ini dan pilih "Run as Administrator"
    pause
    exit /b 1
)

set XAMPP_PATH=C:\xampp
set APACHE_PATH=%XAMPP_PATH%\apache
set SSL_CRT_PATH=%APACHE_PATH%\conf\ssl.crt
set SSL_KEY_PATH=%APACHE_PATH%\conf\ssl.key

echo Step 1: Membuat folder untuk certificate...
if not exist "%SSL_CRT_PATH%" mkdir "%SSL_CRT_PATH%"
if not exist "%SSL_KEY_PATH%" mkdir "%SSL_KEY_PATH%"
echo Folder created.
echo.

echo Step 2: Generate private key...
if exist "%SSL_KEY_PATH%\server.key" (
    echo Private key sudah ada. Skip...
) else (
    "%APACHE_PATH%\bin\openssl.exe" genrsa -out "%SSL_KEY_PATH%\server.key" 2048
    if %errorlevel% equ 0 (
        echo Private key created successfully!
    ) else (
        echo ERROR: Gagal membuat private key!
        pause
        exit /b 1
    )
)
echo.

echo Step 3: Generate certificate request...
echo.
echo Anda akan diminta untuk mengisi informasi certificate.
echo PENTING: Untuk "Common Name", masukkan IP address server Anda (contoh: 10.114.138.33)
echo Field lainnya bisa dikosongkan dengan menekan Enter.
echo.
pause

if exist "%SSL_KEY_PATH%\server.csr" (
    echo Certificate request sudah ada. Skip...
) else (
    "%APACHE_PATH%\bin\openssl.exe" req -new -key "%SSL_KEY_PATH%\server.key" -out "%SSL_KEY_PATH%\server.csr"
    if %errorlevel% neq 0 (
        echo ERROR: Gagal membuat certificate request!
        pause
        exit /b 1
    )
)
echo.

echo Step 4: Generate self-signed certificate...
if exist "%SSL_CRT_PATH%\server.crt" (
    echo Certificate sudah ada. Skip...
) else (
    "%APACHE_PATH%\bin\openssl.exe" x509 -req -days 365 -in "%SSL_KEY_PATH%\server.csr" -signkey "%SSL_KEY_PATH%\server.key" -out "%SSL_CRT_PATH%\server.crt"
    if %errorlevel% equ 0 (
        echo Certificate created successfully!
    ) else (
        echo ERROR: Gagal membuat certificate!
        pause
        exit /b 1
    )
)
echo.

echo Step 5: Enable SSL module di Apache...
set HTTPD_CONF=%APACHE_PATH%\conf\httpd.conf
set HTTPD_SSL_CONF=%APACHE_PATH%\conf\extra\httpd-ssl.conf

REM Backup httpd.conf
if not exist "%HTTPD_CONF%.backup" (
    echo Creating backup of httpd.conf...
    copy "%HTTPD_CONF%" "%HTTPD_CONF%.backup" >nul
)

REM Enable SSL module
findstr /C:"LoadModule ssl_module" "%HTTPD_CONF%" | findstr /V "#" >nul
if %errorlevel% neq 0 (
    echo Enabling SSL module...
    powershell -Command "(Get-Content '%HTTPD_CONF%') -replace '#LoadModule ssl_module modules/mod_ssl.so', 'LoadModule ssl_module modules/mod_ssl.so' | Set-Content '%HTTPD_CONF%'"
)

REM Enable SSL config
findstr /C:"Include conf/extra/httpd-ssl.conf" "%HTTPD_CONF%" | findstr /V "#" >nul
if %errorlevel% neq 0 (
    echo Enabling SSL config...
    powershell -Command "(Get-Content '%HTTPD_CONF%') -replace '#Include conf/extra/httpd-ssl.conf', 'Include conf/extra/httpd-ssl.conf' | Set-Content '%HTTPD_CONF%'"
)

echo.
echo Step 6: Konfigurasi SSL Virtual Host...
echo.
echo PENTING: Anda perlu mengedit file httpd-ssl.conf secara manual!
echo File: %HTTPD_SSL_CONF%
echo.
echo Tambahkan atau edit VirtualHost untuk IP address Anda:
echo.
echo ^<VirtualHost 10.114.138.33:443^>
echo     DocumentRoot "C:/xampp/htdocs/siakad/public"
echo     ServerName 10.114.138.33
echo     ServerAdmin admin@localhost
echo.
echo     SSLEngine on
echo     SSLCertificateFile "C:/xampp/apache/conf/ssl.crt/server.crt"
echo     SSLCertificateKeyFile "C:/xampp/apache/conf/ssl.key/server.key"
echo.
echo     ^<Directory "C:/xampp/htdocs/siakad/public"^>
echo         Options Indexes FollowSymLinks
echo         AllowOverride All
echo         Require all granted
echo     ^</Directory^>
echo ^</VirtualHost^>
echo.
pause

echo.
echo Step 7: Buka port 443 di firewall...
netsh advfirewall firewall delete rule name="Apache HTTPS" >nul 2>&1
netsh advfirewall firewall add rule name="Apache HTTPS" dir=in action=allow protocol=TCP localport=443
if %errorlevel% equ 0 (
    echo Firewall rule added successfully!
) else (
    echo WARNING: Gagal menambahkan firewall rule. Pastikan port 443 tidak digunakan aplikasi lain.
)
echo.

echo ========================================
echo Setup selesai!
echo ========================================
echo.
echo LANGKAH SELANJUTNYA:
echo.
echo 1. Edit file: %HTTPD_SSL_CONF%
echo    - Tambahkan VirtualHost untuk IP address Anda (lihat contoh di atas)
echo.
echo 2. Edit file: App/Config/app.php
echo    - Ubah base_url menjadi: https://10.114.138.33/siakad
echo    - (Ganti 10.114.138.33 dengan IP address Anda)
echo.
echo 3. Restart Apache dari XAMPP Control Panel
echo.
echo 4. Test dari browser:
echo    - https://10.114.138.33/siakad/public
echo    - Akan muncul peringatan "Not Secure" (normal untuk self-signed certificate)
echo    - Klik "Advanced" ^>^> "Proceed"
echo.
echo 5. Test dari handphone:
echo    - Pastikan handphone dan komputer dalam WiFi yang sama
echo    - Akses: https://10.114.138.33/siakad/public
echo    - Accept certificate warning
echo.
echo Untuk panduan lengkap, lihat file: SETUP_HTTPS_XAMPP.md
echo.
pause

