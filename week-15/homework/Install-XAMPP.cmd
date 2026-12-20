@echo off
setlocal
cd /d "%~dp0"
if not exist "C:\xampp\php\php.exe" (
    echo XAMPP was not found at C:\xampp. See README.md for manual setup.
    pause
    exit /b 1
)
"C:\xampp\php\php.exe" "%~dp0setup-xampp.php"
if errorlevel 1 (
    pause
    exit /b 1
)
start "" "http://localhost/INS3064/homework15/"
exit /b 0
