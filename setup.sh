#!/usr/bin/env bash
# Jalankan di folder root project Laravel (setelah file overlay disalin)
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
