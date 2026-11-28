# UTS Pemrograman Web — Profil Anggota (Laravel + SQLite + Bootstrap 5)

Folder ini berisi file-file yang perlu ditimpa/ditambahkan ke project Laravel baru.

## Cara pakai (di Antigravity / terminal)
1. Buat project Laravel baru:
   composer create-project laravel/laravel uts-web
2. Salin SELURUH isi folder ini (app, database, resources, routes, setup.bat, setup.sh) ke dalam folder `uts-web`, pilih "Replace" jika ditanya.
3. Pastikan `.env` berisi:
   DB_CONNECTION=sqlite
   (Laravel 11/12 sudah default SQLite. Jika ada DB_HOST/DB_DATABASE dll., hapus atau beri komentar.)
4. Di dalam folder `uts-web`, jalankan:
   - Windows  : setup.bat
   - Mac/Linux: ./setup.sh
   atau manual:
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
5. Buka http://127.0.0.1:8000

## Catatan
- Foto upload disimpan di storage/app/public/members (perlu `php artisan storage:link`).
- Tanpa foto, otomatis tampil placeholder hewan lucu; ganti lewat tombol Edit.
- Nama & NIM di navbar/footer diambil dari anggota berjabatan "Master".
