# Product Requirements Document (PRD)
## Portal Institusi & Repositori Perangkat Ajar — Universitas Pendidikan Sarabakawa

**Nomor Project:** 10  
**Kategori Institusi:** Universitas Pendidikan  
**Modul Khusus:** Repositori Perangkat Ajar dengan Unduhan (`teaching_materials`)  
**Tech Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (Lokal) → PostgreSQL & Storage (Supabase), Vercel

---

## 1. Tujuan Produk
Membangun portal resmi **Universitas Pendidikan Sarabakawa** yang menyajikan informasi profil institusi, berita, pengumuman, program studi, fasilitas, serta **Repositori Perangkat Ajar** (RPS, modul praktikum, silabus, bahan ajar) yang dapat dicari, difilter, dan diunduh oleh publik.

---

## 2. Hak Akses (Role & Permissions)
Sistem menggunakan 2 role pada tabel `users`:

| Fitur / Modul | `admin` | `editor` |
|---|---|---|
| Login & Dashboard Admin | Ya | Ya |
| Kelola Berita & Pengumuman (`posts`) | Ya | Ya |
| Kelola Perangkat Ajar (`teaching_materials`) | Ya | Ya |
| Kelola Program Studi (`study_programs`) | Ya | Tidak (403) |
| Kelola Fasilitas (`facilities`) | Ya | Tidak (403) |
| Manajemen User (`users`) | Ya | Tidak (403) |

---

## 3. Fitur Publik (Tanpa Login)
1. **Beranda (Home):**
   - **Hero Section:** Nama institusi, tagline, dan tombol CTA ke Repositori Perangkat Ajar & Program Studi.
   - **Sambutan Rektor:** Foto, nama, jabatan, dan kutipan sambutan.
   - **Berita & Pengumuman Terbaru:** Ringkasan artikel terbaru + tautan ke halaman daftar.
   - **Visi & Misi:** Ringkasan visi dan poin misi Universitas Pendidikan Sarabakawa.
   - **Program Studi:** Daftar ringkas prodi unggulan.
   - **Fasilitas:** Sorotan fasilitas kampus.
   - **Highlight Perangkat Ajar:** Daftar perangkat ajar terbaru/terpopuler.
   - **Footer:** Alamat, kontak, tautan cepat, dan hak cipta.
2. **Berita & Pengumuman:**
   - Daftar berita/pengumuman dengan filter kategori (`berita` / `pengumuman`), pencarian, dan paginasi.
   - Halaman detail berdasarkan `slug` unik.
3. **Profil (Visi-Misi, Program Studi, Fasilitas):**
   - Halaman daftar Program Studi dan Fasilitas lengkap dengan deskripsi dan gambar.
4. **Modul Khusus — Repositori Perangkat Ajar (`/perangkat-ajar`):**
   - Daftar perangkat ajar dengan paginasi, pencarian judul/mata kuliah, serta filter berdasarkan Program Studi dan Jenis Perangkat (RPS, Modul, Silabus, Bahan Ajar).
   - Halaman detail perangkat ajar berdasarkan `slug` unik (menampilkan deskripsi, nama pengunggah/dosen, prodi, ukuran/tipe file, dan total unduhan).
   - **Fitur Unduh:** Tombol unduh file yang otomatis menambah `download_count` di database sebelum mengirimkan file.

---

## 4. Fitur Admin (`/admin`)
1. **Autentikasi:** Login & Logout menggunakan sesi Laravel.
2. **Dashboard:** Statistik jumlah berita, pengumuman, program studi, fasilitas, perangkat ajar, dan total unduhan.
3. **CRUD Berita & Pengumuman (`posts`):** Tambah, ubah, hapus, unggah gambar sampul, atur status (`draft` / `published`), slug otomatis & unik.
4. **CRUD Program Studi (`study_programs`):** Hanya `admin`. Tambah, ubah, hapus nama prodi, jenjang, deskripsi, dan gambar.
5. **CRUD Fasilitas (`facilities`):** Hanya `admin`. Tambah, ubah, hapus nama fasilitas, deskripsi, dan foto.
6. **CRUD Repositori Perangkat Ajar (`teaching_materials`):** `admin` & `editor`. Tambah, ubah, hapus perangkat ajar, pilih program studi, kategori, unggah file dokumen (PDF/DOCX/PPTX/ZIP, maks. 10 MB), dan atur status publikasi.
7. **Manajemen User (`users`):** Hanya `admin`. Tambah, ubah role (`admin`/`editor`), dan hapus user. Role `editor` yang mengakses rute ini harus ditolak dengan status HTTP `403`.

---

## 5. Struktur Data (Database Schema)
Minimal 4 tabel utama selain `users`:

1. **`users`**
   - `id`, `name`, `email` (unique), `password`, `role` (`admin` | `editor`), `timestamps`
2. **`posts`** (Berita & Pengumuman)
   - `id`, `user_id` (FK → `users`), `title`, `slug` (unique), `type` (`berita` | `pengumuman`), `excerpt`, `content`, `thumbnail` (nullable), `is_published` (boolean), `published_at` (nullable), `timestamps`
3. **`study_programs`** (Program Studi)
   - `id`, `name`, `slug` (unique), `degree` (mis. S1/S2/PPG), `description`, `image` (nullable), `timestamps`
4. **`facilities`** (Fasilitas)
   - `id`, `name`, `slug` (unique), `description`, `image` (nullable), `timestamps`
5. **`teaching_materials`** (Modul Khusus — Perangkat Ajar)
   - `id`, `user_id` (FK → `users`), `study_program_id` (FK → `study_programs`, nullable), `title`, `slug` (unique), `category` (`RPS` | `Modul` | `Silabus` | `Bahan Ajar`), `lecturer_name`, `description`, `file_path`, `file_type`, `file_size`, `download_count` (default 0), `is_published` (boolean), `timestamps`

---

## 6. Kebutuhan Non-Fungsional & Teknis
- **Validasi Server-Side:** Semua form input dan unggahan file divalidasi di controller/FormRequest.
- **Paginasi & Slug Unik:** Semua daftar konten publik dipaginasi; URL detail memakai `slug` unik.
- **Responsif:** Tampilan rapi dan tidak pecah pada lebar layar `360px` (mobile) dan `1366px` (desktop).
- **Penyimpanan File:** Lokal (`storage/app/public`) saat pengembangan, lalu dipindahkan ke **Supabase Storage** saat produksi.
- **Keamanan:** File `.env`, API key, dan kredensial tidak diunggah ke GitHub; Data API Supabase dinonaktifkan.

---

## 7. Kriteria Selesai (Acceptance Criteria)
- [ ] Seluruh fitur publik (termasuk filter & unduh perangkat ajar) berjalan tanpa login.
- [ ] CRUD admin berjalan dengan validasi server-side dan pemisahan hak akses `admin` vs `editor`.
- [ ] Minimal **5 Feature Test** lulus (`php artisan test`), mencakup:
  1. Halaman publik dapat diakses (200 OK) termasuk repositori perangkat ajar.
  2. Proses unduh perangkat ajar menambah `download_count`.
  3. `admin` dapat melakukan CRUD pada modul dan manajemen user.
  4. `editor` dapat mengelola konten (`posts` dan `teaching_materials`).
  5. `editor` ditolak (`403 Forbidden`) saat mengakses rute manajemen user.
- [ ] Database berhasil dimigrasikan dan di-seed ke PostgreSQL Supabase (`migrate --seed`).
- [ ] Aplikasi online di Vercel, halaman publik & admin berfungsi normal.
