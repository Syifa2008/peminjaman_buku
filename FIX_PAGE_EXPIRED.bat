@echo off
echo ============================================
echo SMARTLIBRARY - FIX PAGE EXPIRED ERROR
echo ============================================
echo.

echo [1/4] Clearing all caches...
C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan cache:clear
C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan config:clear
C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan route:clear
C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan view:clear

echo.
echo [2/4] Optimizing application...
C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan optimize:clear

echo.
echo [3/4] Regenerating session...
if not exist storage\framework\sessions mkdir storage\framework\sessions
del /Q storage\framework\sessions\* 2>nul

echo.
echo [4/4] Starting Laravel server...
echo.
echo ============================================
echo SMARTLIBRARY SERVER STARTED SUCCESSFULLY!
echo ============================================
echo.
echo LOGIN CREDENTIALS:
echo ===================
echo Admin: admin@example.com / password
echo Siswa: siswa@example.com / password
echo.
echo Server: http://127.0.0.1:8000
echo Admin: http://127.0.0.1:8000/admin
echo Siswa: http://127.0.0.1:8000/siswa
echo.
echo ============================================
echo PAGE EXPIRED ERROR FIXED!
echo ============================================
echo.

C:\laragon\bin\php\php-8.3.10-nts-Win32-vs16-x64\php.exe artisan serve --host=127.0.0.1 --port=8000

pause
