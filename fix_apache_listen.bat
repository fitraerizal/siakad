@echo off
echo ========================================
echo Fix Apache Listen Configuration
echo ========================================
echo.

set APACHE_CONF=C:\xampp\apache\conf\httpd.conf

if not exist "%APACHE_CONF%" (
    echo ERROR: Apache config file not found at %APACHE_CONF%
    echo Please update the path in this script.
    pause
    exit /b 1
)

echo Checking Apache configuration...
echo.

REM Backup original file
if not exist "%APACHE_CONF%.backup" (
    echo Creating backup...
    copy "%APACHE_CONF%" "%APACHE_CONF%.backup" >nul
    echo Backup created: %APACHE_CONF%.backup
    echo.
)

REM Check if Listen 0.0.0.0:80 already exists
findstr /C:"Listen 0.0.0.0:80" "%APACHE_CONF%" >nul
if %errorlevel% equ 0 (
    echo Apache is already configured to listen on all interfaces.
    echo No changes needed.
    echo.
) else (
    echo Modifying Apache configuration...
    REM Replace Listen 80 with Listen 0.0.0.0:80
    powershell -Command "(Get-Content '%APACHE_CONF%') -replace '^Listen 80$', 'Listen 0.0.0.0:80' | Set-Content '%APACHE_CONF%'"
    echo.
    echo Configuration updated!
    echo Apache will now listen on all network interfaces.
    echo.
    echo Please restart Apache from XAMPP Control Panel.
    echo.
)

echo ========================================
echo Firewall Configuration
echo ========================================
echo.
echo Do you want to add firewall rule for port 80? (Y/N)
set /p FIREWALL=
if /i "%FIREWALL%"=="Y" (
    echo Adding firewall rule...
    netsh advfirewall firewall add rule name="Apache HTTP Server" dir=in action=allow protocol=TCP localport=80
    if %errorlevel% equ 0 (
        echo Firewall rule added successfully!
    ) else (
        echo WARNING: Failed to add firewall rule. You may need to run this script as Administrator.
    )
    echo.
)

echo ========================================
echo Current IP Address
echo ========================================
echo.
ipconfig | findstr /i "IPv4"
echo.
echo Use this IP address to access from mobile device.
echo Example: http://[IP_ADDRESS]/siakad/public
echo.

pause

