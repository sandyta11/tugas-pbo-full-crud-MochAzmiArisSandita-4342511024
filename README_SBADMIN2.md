# Revisi Praktikum 10 - View Laravel dengan SB Admin 2

Project ini sudah ditambahkan layout SB Admin 2 sesuai alur praktikum:

1. Membuat parent layout:
   - resources/views/layouts/admin.blade.php

2. Memecah komponen layout:
   - resources/views/layouts/components/sidebar.blade.php
   - resources/views/layouts/components/navbar.blade.php
   - resources/views/layouts/components/footer.blade.php

3. Membuat yield dan stack:
   - @yield('content') untuk konten halaman
   - @stack('title') untuk judul halaman
   - @stack('addon-script-head') untuk tambahan script/css di head
   - @stack('addon-script-footer') untuk tambahan javascript di bawah

4. Mengubah halaman student:
   - resources/views/student/index.blade.php memakai @extends('layouts.admin')
   - resources/views/student/table.blade.php berisi tabel data siswa
   - resources/views/student/create.blade.php memakai layout SB Admin 2
   - resources/views/student/edit.blade.php memakai layout SB Admin 2

5. Menambahkan asset tampilan:
   - public/css/sb-admin-2.min.css
   - public/js/sb-admin-2.min.js

## Cara menjalankan

Buka terminal pada folder project, lalu jalankan:

php artisan migrate
php artisan storage:link
php artisan optimize:clear
php artisan serve

Kemudian buka:

http://127.0.0.1:8000/student

## Catatan

Kalau `php artisan storage:link` muncul pesan link sudah terhubung, berarti sudah benar dan tidak perlu dibuat lagi.
