@echo off
color 0A
cls
echo ============================================
echo     APLIKASI PEMINJAMAN BUKU
echo ============================================
echo.
echo [1] Reset Database & Start Server
echo [2] Start Server Only
echo [3] Exit
echo.
set /p choice=Pilih menu (1-3): 
if "%choice%"=="1" goto reset
if "%choice%"=="2" goto start
if "%choice%"=="3" goto exit
goto menu

:reset
cls
echo ============================================
echo     RESET DATABASE & START SERVER
echo ============================================
echo.
echo WARNING: Ini akan MENGHAPUS SEMUA data!
echo.
set /p confirm=Apakah Anda yakin? (y/n): 
if /i "%confirm%" neq "y" (
    echo Dibatalkan.
    pause
    goto menu
)
echo.
echo [1/3] Menghapus database lama...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan migrate:fresh --seed
echo.
echo [2/3] Database sudah di-reset!
echo.
echo [3/3] Menjalankan server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
goto menu

:start
cls
echo ============================================
echo       START SERVER ONLY
echo ============================================
echo.
echo Menjalankan server...
cd /d "c:\laragon\www\peminjaman_buku"
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
goto menu

:exit
cls
echo Terima kasih!
pause
