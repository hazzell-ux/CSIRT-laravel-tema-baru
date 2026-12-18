@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP belum terpasang atau belum masuk PATH. & pause & exit /b 1)
if not exist vendor\autoload.php (echo Jalankan setup.bat dulu. & pause & exit /b 1)
start "" /b cmd /c "timeout /t 3 /nobreak >nul & start http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
