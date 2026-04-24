@echo off
echo Starting Laravel Development Server...
echo.
echo Server akan berjalan di: http://localhost:8000
echo.
echo Tekan Ctrl+C untuk stop server
echo.
cd /d "c:\laragon\www\peminjaman_buku"
php artisan serve --host=127.0.0.1 --port=8000
pause
