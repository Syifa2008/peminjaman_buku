@echo off
cls
echo Starting Aplikasi Peminjaman Buku...
echo.
cd /d "c:\laragon\www\peminjaman_buku"
echo Step 1: Reset Database...
php artisan migrate:fresh --seed
echo.
echo Step 2: Start Server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
