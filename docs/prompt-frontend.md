# Prompt Frontend (Bertahap per Bagian) — Universitas Pendidikan Sarabakawa

Jalankan **satu per satu secara berurutan** di **OpenCode** agar hasil lebih akurat dan sesuai desain di folder `design/`.

---

## Bagian 1 — Layout Utama, Navbar, Footer & Aset (Tailwind + Alpine.js)
```text
Baca @docs/PRD.md, @AGENTS.md, dan referensi @design/beranda.html.
Kerjakan hanya Bagian 1 Frontend:
1. Pastikan Tailwind CSS dan Alpine.js terpasang dan terkonfigurasi di `resources/css/app.css`, `resources/js/app.js`, dan `vite.config.js`.
2. Buat layout utama `resources/views/layouts/app.blade.php` dengan `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
3. Buat partial Navbar sticky (`resources/views/partials/navbar.blade.php`) sesuai gaya modern di @design/beranda.html:
   - Logo & nama "Universitas Pendidikan Sarabakawa".
   - Menu: Beranda (`/`), Program Studi (`/program-studi`), Fasilitas (`/fasilitas`), Berita (`/berita`), **Perangkat Ajar** (`/perangkat-ajar`), dan tombol "Login Admin" (`/login`).
   - Menu hamburger responsif untuk layar `360px` menggunakan Alpine.js (`x-data="{ open: false }"`).
4. Buat partial Footer (`resources/views/partials/footer.blade.php`) sesuai desain.
5. Buat `App\Http\Controllers\PublicController` (masih kosong/placeholder route dulu) dan daftarkan route dasar di `routes/web.php`.
6. Jalankan `npm run build` dan pastikan tidak ada error.
```

---

## Bagian 2 — Halaman Beranda (`/`)
```text
Baca @docs/PRD.md, @AGENTS.md, dan referensi @design/beranda.html.
Kerjakan hanya Bagian 2 Frontend (Halaman Beranda):
1. Buat `resources/views/public/home.blade.php` yang mewarisi `layouts.app`.
2. Bangun semua section berurutan sesuai @design/beranda.html:
   - Hero Section modern (headline pendidikan unggul + 2 tombol CTA: "Jelajahi Perangkat Ajar" & "Program Studi").
   - Sambutan Rektor (2 kolom: foto, nama, jabatan, kutipan sambutan).
   - Visi & Misi institusi.
   - Program Studi Unggulan (grid 3 kartu S1/S2/PPG).
   - Highlight Repositori Perangkat Ajar (4 kartu terbaru dengan badge kategori, dosen, ukuran file, jumlah unduhan, dan tombol Unduh).
   - Berita & Pengumuman Terbaru (grid kartu + link "Lihat Semua").
   - Showcase Fasilitas Kampus.
3. Di `PublicController@home`, kirimkan data dummy sementara (array/collection) agar halaman `/` langsung bisa dibuka dan dirender rapi pada viewport `360px` dan `1366px`.
4. Jalankan `npm run build`.
```

---

## Bagian 3 — Halaman Repositori Perangkat Ajar (Modul Khusus)
```text
Baca @docs/PRD.md, @AGENTS.md, dan referensi @design/perangkat-ajar.html.
Kerjakan hanya Bagian 3 Frontend (Modul Khusus Perangkat Ajar):
1. Buat view `resources/views/public/materials/index.blade.php` untuk route `/perangkat-ajar`:
   - Header halaman & breadcrumb.
   - Bar pencarian judul/mata kuliah, filter dropdown Program Studi, filter dropdown Kategori (`Semua`, `RPS`, `Modul`, `Silabus`, `Bahan Ajar`), dan tombol Cari.
   - Daftar kartu perangkat ajar: badge kategori berwarna, judul, nama prodi, nama dosen, tipe & ukuran file (mis. `PDF • 2.4 MB`), jumlah unduhan, tombol "Detail", dan tombol "Unduh".
   - Komponen paginasi yang rapi.
2. Buat view `resources/views/public/materials/show.blade.php` untuk route `/perangkat-ajar/{slug}`:
   - Detail lengkap perangkat ajar, metadata file, dosen pengampu, prodi, total unduhan, dan tombol besar "Unduh Perangkat Ajar".
3. Tambahkan method `materials()` dan `materialDetail($slug)` pada `PublicController` dengan data dummy sementara (LengthAwarePaginator atau collection) agar filter dan tampilan dapat diuji langsung di viewport `360px` & `1366px`.
4. Jalankan `npm run build`.
```

---

## Bagian 4 — Halaman Berita, Detail Berita, Program Studi & Fasilitas
```text
Baca @docs/PRD.md, @AGENTS.md, serta referensi @design/berita.html, @design/detail-berita.html, dan @design/prodi-fasilitas.html.
Kerjakan hanya Bagian 4 Frontend:
1. Buat `resources/views/public/posts/index.blade.php` (`/berita`):
   - Tab filter (`Semua`, `Berita`, `Pengumuman`), input pencarian, grid kartu artikel, dan paginasi.
2. Buat `resources/views/public/posts/show.blade.php` (`/berita/{slug}`):
   - Judul, metadata (penulis, tanggal, kategori), gambar utama, isi artikel yang rapi dibaca, dan bagian "Berita Terkait".
3. Buat `resources/views/public/programs.blade.php` (`/program-studi`) dan `resources/views/public/facilities.blade.php` (`/fasilitas`) sesuai @design/prodi-fasilitas.html.
4. Lengkapi method di `PublicController` dengan data dummy sementara dan daftarkan semua route di `routes/web.php`.
5. Pastikan semua link navbar, kartu, dan tombol antar halaman publik saling terhubung, serta rapi di lebar `360px` dan `1366px`.
6. Jalankan `npm run build` dan cek `php artisan route:list`.
```
