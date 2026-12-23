## Praktikum 13 : Testing, Debugging, Evaluasi Performa, Usability & AJAX ##

Praktikum ini membahas pengujian fungsional, penelusuran dan perbaikan bug (debugging), evaluasi performa halaman, evaluasi usability, serta penerapan pencarian dan pagination berbasis AJAX menggunakan Fetch API pada aplikasi web modular PHP OOP (lab13_php_oop).

## 1. Persiapan

Menyiapkan folder project lab13_php_oop di dalam folder htdocs. Praktikum menggunakan web server lokal (XAMPP/Apache), database MySQL/MariaDB, Visual Studio Code sebagai editor kode, dan browser Google Chrome beserta Developer Tools (F12).

## 2. Pengujian Fungsional Utama (TC-01 s.d. TC-10)

Melakukan pengujian alur autentikasi (auth/login, auth/logout), akses halaman terproteksi tanpa sesi, validasi form, operasi CRUD artikel (tambah, ubah, hapus), serta pemanggilan endpoint API (api/artikel-list.php dan halaman artikel/api-demo).

## 3. Debugging Route dan Redirect Hapus Artikel

Menemukan error 404 - Modul atau halaman tidak ditemukan saat mengakses fitur hapus artikel karena route "artikel/hapus" belum terdaftar pada $routes dan $protectedRoutes di index.php. Setelah route ditambahkan, ditemukan juga redirect dan tombol Batal di module/artikel/hapus.php masih mengarah ke /lab10_php_oop/artikel/index, lalu diperbaiki ke /lab13_php_oop/artikel/index.

## 4. Pagination dan Pencarian AJAX

Menerapkan pengambilan data tanpa reload penuh pada halaman artikel/index melalui assets/js/artikel-api.js ke endpoint /lab13_php_oop/api/artikel-list.php. Fitur dilengkapi pembatasan data per halaman (limit = 2 dari total 8 artikel, totalPages = 4 saat pengujian), jeda debounce 350 ms pada #searchArtikel, AbortController, dan render sel tabel memakai textContent.

## 5. Pengujian Pagination dan Pencarian AJAX (AJ-01 s.d. AJ-08)

Menguji tampilan halaman pertama (8 artikel ditemukan.), perpindahan halaman, pencarian kata kunci, reset halaman, input kosong, serta simulasi request gagal dengan mengubah sementara API_URL menjadi artikel-list-salah.php hingga muncul pesan Terjadi kesalahan saat mengambil data. dan status HTTP 404 pada Console.

## 6. Evaluasi Performa Halaman

Mencatat hasil pemuatan halaman artikel/index melalui tab Network DevTools dalam kondisi localhost (No throttling), yaitu 4 requests, 7.1 kB transferred (37.1 kB resources), waktu selesai 69 ms, resource terbesar yang terlihat penuh artikel-api.js (4.2 kB), dan request paling lambat yang terlihat penuh artikel-list.php?q=&page=... (19 ms).

## Kesimpulan

Aplikasi lab13_php_oop telah diuji pada fitur utama, endpoint API, serta pencarian dan pagination AJAX. Perbaikan pada route "artikel/hapus" di index.php dan path redirect di module/artikel/hapus.php membuat fitur hapus artikel berjalan normal kembali, sementara pemuatan halaman daftar artikel di localhost berlangsung ringan tanpa error JavaScript.

## Lampiran
![h1](ss/h1.png)
![h2](ss/h2.png)
![h3](ss/h3.png)
![h4](ss/h4.png)
![h5](ss/h5.png)
![h6](ss/h6.png)
![h7](ss/h7.png)
![h8](ss/h8.png)
![h9](ss/h9.png)
![h10](ss/h10.png)
![h11](ss/h11.png)
![h12](ss/h12.png)
![h13](ss/h13.png)
![h14](ss/h14.png)
![h15](ss/h15.png)
![h16](ss/h16.png)
![h17](ss/h17.png)
![h18](ss/h18.png)