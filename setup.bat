@echo off
REM Jalankan di folder root project Laravel (setelah file overlay disalin)
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
