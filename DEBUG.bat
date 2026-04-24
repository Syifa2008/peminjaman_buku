@echo off
cls
echo ============================================
echo         DEBUG APLIKASI
echo ============================================
echo.
echo [1] Check PHP Version
echo [2] Check Laravel Version  
echo [3] Check Database Connection
echo [4] Check Migration Status
echo [5] Run Server with Debug
echo [6] Exit
echo.
set /p choice=Pilih menu (1-6): 
if "%choice%"=="1" goto check_php
if "%choice%"=="2" goto check_laravel
if "%choice%"=="3" goto check_db
if "%choice%"=="4" goto check_migrate
if "%choice%"=="5" goto debug_server
if "%choice%"=="6" goto exit
goto menu

:check_php
cls
echo Checking PHP Version...
php --version
echo.
pause
goto menu

:check_laravel
cls
echo Checking Laravel Version...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan --version
echo.
pause
goto menu

:check_db
cls
echo Checking Database Connection...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan tinker --execute="echo 'Database connected: ' . (DB::connection()->getPdo() ? 'YES' : 'NO');"
echo.
pause
goto menu

:check_migrate
cls
echo Checking Migration Status...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan migrate:status
echo.
pause
goto menu

:debug_server
cls
echo Starting Server with Debug Mode...
cd /d "c:\laragon\www\peminjaman_buku"
php artisan serve --host=127.0.0.1 --port=8000
goto menu

:exit
cls
echo Terima kasih!
pause
