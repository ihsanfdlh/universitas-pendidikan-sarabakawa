# AGENTS.md — Universitas Pendidikan Sarabakawa Portal

Panduan kerja untuk AI Coding Agent (OpenCode / Antigravity IDE) dalam membangun Portal Institusi & Repositori Perangkat Ajar **Universitas Pendidikan Sarabakawa** (Project #10).

---

## 1. Tech Stack Wajib
- **Backend:** Laravel 13 (PHP)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
- **Database Lokal:** MySQL
- **Database & Storage Produksi:** PostgreSQL (Supabase) + Supabase Storage (Data API Supabase dinonaktifkan)
- **Deployment:** Vercel

---

## 2. Struktur Data & Tabel Utama
1. `users`: `id`, `name`, `email` (unique), `password`, `role` (`admin` | `editor`)
2. `posts`: `id`, `user_id`, `title`, `slug` (unique), `type` (`berita` | `pengumuman`), `excerpt`, `content`, `thumbnail`, `is_published`, `published_at`
3. `study_programs`: `id`, `name`, `slug` (unique), `degree`, `description`, `image`
4. `facilities`: `id`, `name`, `slug` (unique), `description`, `image`
5. `teaching_materials` *(Modul Khusus)*: `id`, `user_id`, `study_program_id`, `title`, `slug` (unique), `category` (`RPS` | `Modul` | `Silabus` | `Bahan Ajar`), `lecturer_name`, `description`, `file_path`, `file_type`, `file_size`, `download_count`, `is_published`

---

## 3. Aturan Hak Akses (Role)
- **`admin`**: Akses penuh ke seluruh fitur (`posts`, `study_programs`, `facilities`, `teaching_materials`, `users`).
- **`editor`**: Hanya dapat mengakses dashboard, `posts` (berita/pengumuman), dan `teaching_materials` (perangkat ajar). Akses ke `users`, `study_programs`, dan `facilities` wajib mengembalikan HTTP **403 Forbidden**.

---

## 4. Standar Implementasi
- **Validasi Server-Side:** Gunakan FormRequest atau `$request->validate()` di semua endpoint `store` dan `update`.
- **Slug Unik & Paginasi:** Gunakan `Str::slug()` dengan jaminan keunikan; seluruh daftar publik wajib memakai `paginate()`.
- **Modul Khusus Unduhan:** Route unduh perangkat ajar wajib melakukan increment `download_count` secara atomik sebelum mengirim respons file.
- **Responsif:** Seluruh tampilan Blade + Tailwind CSS wajib rapi pada viewport **360px** (mobile) dan **1366px** (desktop).
- **Keamanan:** Dilarang mengunggah `.env`, API key, atau kredensial ke Git. Gunakan `.env.example` sebagai template.

---

## 5. Kriteria Pengujian (`php artisan test`)
Minimal 5 Feature Test harus lulus:
1. Halaman publik (Beranda, Berita, Prodi, Fasilitas, Repositori Perangkat Ajar) dapat diakses (`200 OK`).
2. Unduh perangkat ajar menambah nilai `download_count` di database.
3. User dengan role `admin` dapat melakukan CRUD pada modul termasuk manajemen user.
4. User dengan role `editor` dapat mengelola berita/pengumuman dan perangkat ajar.
5. User dengan role `editor` ditolak (`403 Forbidden`) saat mengakses rute manajemen user.
