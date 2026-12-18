@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP belum terpasang atau belum masuk PATH. Lihat README.md, bagian "Persiapan Windows". & pause & exit /b 1)
where composer >nul 2>nul || (echo Composer belum terpasang atau belum masuk PATH. Lihat README.md. & pause & exit /b 1)
call composer run setup
if errorlevel 1 (echo. & echo Setup gagal. Baca pesan di atas. & pause & exit /b 1)
echo.
echo Selesai. Jalankan start.bat untuk membuka situs.
pause
