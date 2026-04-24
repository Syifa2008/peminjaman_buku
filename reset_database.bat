@echo off
echo Reset Database dan Jalankan Ulang...
echo.
echo WARNING: Ini akan menghapus SEMUA data!
echo.
set /p confirm=Apakah Anda yakin? (y/n): 
if /i "%confirm%" neq "y" (
    echo Dibatalkan.
    pause
    exit
)
echo.
echo Menghapus database...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan migrate:fresh --seed
echo.
echo Database sudah di-reset dengan user baru!
echo.
echo Login Info:
echo Admin: admin@test.com / password123
echo Siswa: siswa@test.com / password123
echo.
echo Starting server...
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
pause
