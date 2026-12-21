# Prompt Backend (Bertahap per Bagian) — Universitas Pendidikan Sarabakawa

Jalankan **satu per satu secara berurutan** agar hasil akurat, terstruktur, dan sesuai `docs/PRD.md` serta `AGENTS.md`.

---

## Bagian 1 — Database Migration, Model & Seeder
```text
Baca @docs/PRD.md dan @AGENTS.md.
Kerjakan hanya Bagian 1 Backend (Database, Model & Seeder):
1. Buat migration untuk menambahkan kolom `role` (`string(20)`, default `'editor'`) pada tabel `users`, serta update `App\Models\User` (`$fillable`, helper `isAdmin()` / `isEditor()`).
2. Buat migration dan model (lengkap dengan relasi Eloquent & `$fillable`) untuk 4 tabel utama (kompatibel MySQL & PostgreSQL):
   - `study_programs`: `id`, `name`, `slug` (unique), `degree`, `faculty` (nullable), `accreditation` (nullable), `description`, `image` (nullable).
   - `facilities`: `id`, `name`, `slug` (unique), `category` (nullable), `description`, `image` (nullable).
   - `posts`: `id`, `user_id` (FK -> `users`), `title`, `slug` (unique), `type` (`berita` | `pengumuman`), `excerpt`, `content`, `thumbnail` (nullable), `is_published` (boolean, default true), `published_at` (nullable).
   - `teaching_materials` (Modul Khusus): `id`, `user_id` (FK -> `users`), `study_program_id` (FK -> `study_programs` nullable), `title`, `slug` (unique), `category` (`RPS` | `Modul` | `Silabus` | `Bahan Ajar`), `lecturer_name`, `description`, `file_path`, `file_type`, `file_size`, `download_count` (unsignedInteger, default 0), `is_published` (boolean, default true).
3. Buat `DatabaseSeeder` berisi:
   - Akun `admin` (`admin@sarabakawa.ac.id`, password `password`) dan `editor` (`editor@sarabakawa.ac.id`, password `password`).
   - Data awal untuk `study_programs`, `facilities`, `posts`, dan `teaching_materials` (plus file PDF contoh di `storage/app/public/materials/`).
4. Jalankan `php artisan migrate:fresh --seed` dan `php artisan storage:link`.
```

---

## Bagian 2 — Halaman Login (`/login`), Auth & Role Middleware
```text
Baca @docs/PRD.md, @AGENTS.md, dan referensi @design/login-admin.html.
Kerjakan hanya Bagian 2 Backend (Autentikasi & Role Middleware):
1. Buat `App\Http\Controllers\AuthController` dengan method `showLogin()`, `login()`, dan `logout()` menggunakan `Auth::attempt()` + regenerasi sesi.
2. Buat view `resources/views/auth/login.blade.php` sesuai desain modern di @design/login-admin.html (kartu login terpusat, email, password, ingat saya, pesan error validasi, responsif 360px & 1366px).
3. Buat middleware `App\Http\Middleware\EnsureUserHasRole` (`role:admin` / `role:admin,editor`) yang mengembalikan HTTP `403` jika role tidak sesuai, lalu daftarkan alias `'role'` di `bootstrap/app.php`.
4. Daftarkan route `/login` (`GET`/`POST`, middleware `guest`) dan `/logout` (`POST`, middleware `auth`).
```

---

## Bagian 3 — Integrasi PublicController ke Database & Unduhan Nyata
```text
Baca @docs/PRD.md dan @AGENTS.md.
Kerjakan hanya Bagian 3 Backend (Integrasi Halaman Publik):
1. Ubah `App\Http\Controllers\PublicController` agar tidak lagi memakai data dummy, melainkan query Eloquent dari model `StudyProgram`, `Facility`, `Post` (`is_published = true`), dan `TeachingMaterial` (`is_published = true`).
2. Pertahankan paginasi (`paginate(6)` / `withQueryString()`), filter, pencarian, dan detail berbasis `slug` unik pada semua halaman publik.
3. Update `PublicController@downloadTeachingMaterial($slug)` agar melakukan `$material->increment('download_count')` secara atomik lalu mengunduh file dari disk `public` (`Storage::disk('public')->download(...)`).
4. Sesuaikan view di `resources/views/public/` jika ada perbedaan akses atribut array vs objek model.
```

---

## Bagian 4 — Panel Admin, Dashboard & CRUD Lengkap (`/admin`)
```text
Baca @docs/PRD.md, @AGENTS.md, dan referensi @design/dashboard-admin.html serta @design/kelola-perangkat-ajar.html.
Kerjakan hanya Bagian 4 Backend (Admin Panel & CRUD):
1. Buat layout admin `resources/views/layouts/admin.blade.php` dengan sidebar Deep Navy responsif (mobile drawer Alpine.js pada 360px & sidebar tetap pada 1366px). Menu sidebar menyesuaikan role user (`users`, `study-programs`, `facilities` hanya tampil untuk `admin`).
2. Buat `Admin\DashboardController` (`/admin`) yang menampilkan statistik total berita, perangkat ajar, total unduhan, program studi, dan daftar perangkat ajar terbaru.
3. Buat CRUD lengkap dengan validasi server-side, slug unik otomatis, upload file/gambar ke disk `public`, paginasi, dan flash message:
   - `Admin\PostController` (`/admin/posts`) — `admin` & `editor`
   - `Admin\TeachingMaterialController` (`/admin/teaching-materials`) — `admin` & `editor` (upload PDF/DOCX/PPTX/ZIP maks 10MB, simpan `file_type` & `file_size`)
   - `Admin\StudyProgramController` (`/admin/study-programs`) — khusus `admin`
   - `Admin\FacilityController` (`/admin/facilities`) — khusus `admin`
   - `Admin\UserController` (`/admin/users`) — khusus `admin` (termasuk ubah role; `editor` ditolak `403`)
4. Jalankan `npm run build` dan `php artisan route:list`.
```

---

## Bagian 5 — Feature Test Otomatis (`php artisan test`)
```text
Baca @docs/PRD.md dan @AGENTS.md.
Kerjakan hanya Bagian 5 Backend (Testing):
Buat minimal 5 Feature Test pada `tests/Feature/` menggunakan `RefreshDatabase`:
1. Halaman publik (`/`, `/program-studi`, `/fasilitas`, `/berita`, `/perangkat-ajar`) dan halaman detail berbasis slug dapat diakses (`200 OK`).
2. Mengakses `/perangkat-ajar/{slug}/unduh` berhasil dan menambah `download_count` di database.
3. User dengan role `admin` dapat membuat, mengubah, dan menghapus user serta program studi/fasilitas.
4. User dengan role `editor` dapat membuat dan mengubah berita (`posts`) serta perangkat ajar (`teaching_materials`).
5. User dengan role `editor` ditolak dengan status `403 Forbidden` saat mengakses rute manajemen user (`/admin/users`), program studi (`/admin/study-programs`), dan fasilitas (`/admin/facilities`).
Jalankan `php artisan test` dan pastikan seluruh test PASS (hijau) tanpa ada yang di-skip.
```
