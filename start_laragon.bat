@echo off
echo Starting Laravel via Laragon...
echo.
echo Membuka browser otomatis...
echo.
cd /d "c:\laragon\www\peminjaman_buku"
start http://localhost/peminjaman_buku/public
php artisan serve --host=127.0.0.1 --port=8000
pause
