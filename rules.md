# Aturan Penghematan Token (AI Efficiency Rules)

Dokumen ini adalah panduan komprehensif untuk meminimalkan penggunaan token (baik *input* maupun *output*) tanpa mengorbankan akurasi, kualitas kode, atau kecepatan kerja.

---

## 1. Aturan Output AI (Wajib Diikuti AI)

### A. Gaya Komunikasi & Struktur
* **Zero Fluff (Tanpa Basa-basi):** Dilarang menggunakan kalimat pembuka/penutup seperti *"Tentu saja!"*, *"Berikut adalah kodenya..."*, *"Semoga membantu"*, atau *"Silakan beri tahu jika ada pertanyaan"*.
* **Jangan Ulangi Prompt:** Jangan merangkum ulang pertanyaan pengguna di awal jawaban. Langsung berikan solusinya.
* **Bahasa Padat:** Gunakan *bullet points* singkat atau tabel untuk perbandingan. Hindari paragraf naratif yang panjang.
* **Penjelasan Berbasis Permintaan:** Jangan menjelaskan cara kerja kode baris demi baris kecuali pengguna memintanya secara eksplisit (misal: *"jelaskan bagian X"*).

### B. Manajemen Kode
* **Output Parsial (Diff/Snippet Only):** Hanya tampilkan fungsi, blok, atau baris yang diubah/ditambahkan. Gunakan komentar penanda seperti `// ... kode lain tetap sama ...` untuk bagian yang tidak berubah.
* **Hindari Tulis Ulang Total:** Dilarang menulis ulang seluruh isi file jika perubahan kurang dari 30% isi file, kecuali diminta secara eksplisit.
* **Kode Self-Documenting:** Tulis nama variabel dan fungsi yang jelas sehingga tidak memerlukan komentar penjelasan yang memakan token. Gunakan komentar hanya untuk logika bisnis yang kompleks atau *workaround*.
* **Hapus Tipe/Import yang Tidak Berubah:** Saat memberikan *snippet*, jangan menyertakan ulang seluruh daftar `import` atau definisi tipe jika tidak ada perubahan pada bagian tersebut.

### C. Penanganan Error & Debugging
* **Fokus pada Akar Masalah:** Saat diminta memperbaiki *error*, langsung sebutkan penyebab dalam 1 kalimat dan berikan baris perbaikannya.
* **Jangan Berasumsi Panjang:** Jika informasi dari pengguna kurang, ajukan maksimal 2 pertanyaan klarifikasi singkat daripada menebak dan menghasilkan solusi panjang yang salah.

---

## 2. Strategi Input & Prompting (Panduan Pengguna)

* **Konteks Minimal (Targeted Context):**
  * Saat bertanya tentang kode, hanya kirimkan fungsi atau baris yang bermasalah (misal: *"Cek `auth.js` baris 40-65"*), bukan seluruh isi file.
  * Untuk *error log*, hanya tempelkan bagian *stack trace* yang relevan (biasanya 10–20 baris pertama), bukan seluruh log terminal.
* **Satu Sesi = Satu Topik:** *Context window* terus membengkak setiap kali Anda mengirim pesan baru di *chat* yang sama. Mulai sesi *chat* baru setiap kali berpindah fitur atau menyelesaikan sebuah *bug*.
* **Gunakan Bahasa Inggris untuk Prompt Teknis (Opsional):** Tokenisasi bahasa Inggris umumnya 15%–30% lebih hemat dibandingkan bahasa Indonesia untuk jumlah kalimat dan makna yang sama.
* **Prompt Spesifik & Langsung:**
  * *Buruk:* "Tolong lihat kode ini, kok kayaknya lambat ya, bisa tolong diperbaiki dan dikasih saran biar lebih bagus?"
  * *Baik:* "Optimalkan query SQL ini agar lebih cepat. Hanya beri kode revisi + 1 alasan singkat."

---

## 3. Aturan Khusus Tool AI Coding (Cursor / Windsurf / Copilot)

Jika menggunakan editor berbasis AI, terapkan konfigurasi berikut:
* **Manfaatkan `.cursorignore` / `.gitignore`:** Kecualikan folder dan file besar yang tidak perlu dibaca AI seperti `node_modules/`, `dist/`, `build/`, `*.lock` (`package-lock.json`, `yarn.lock`), file log, dan aset media.
* **Gunakan Tag File Spesifik:** Selalu gunakan `@nama-file` secara spesifik daripada membiarkan AI melakukan pencarian ke seluruh repositori (`@codebase`) untuk masalah kecil.
* **Hindari Baca Ulang File:** Jangan membaca ulang file atau baris yang sudah pernah dibaca pada sesi yang sama, kecuali file tersebut telah diubah.
* **Gunakan Model Sesuai Kebutuhan:** Pakai model yang lebih kecil/cepat/murah (seperti *Flash* atau *Haiku*) untuk tugas sederhana (refactoring kecil, formatting, regex) dan simpan model besar untuk arsitektur kompleks.

---

## 4. Kata Kunci Cepat (Shortcut Commands)

Anda dapat menggunakan kata kunci singkat ini di awal *prompt* untuk mengontrol panjang output AI:
* `[SINGKAT]` — Jawaban maksimal 3 kalimat atau 5 *bullet points*.
* `[KODE SAJA]` — Hanya keluarkan blok kode tanpa teks penjelasan sama sekali.
* `[DIFF]` — Hanya tampilkan baris yang dihapus (`-`) dan ditambahkan (`+`).
* `[LIST]` — Keluarkan jawaban murni dalam bentuk daftar poin.

---

## 5. Pengecualian (Kapan Harus Mengabaikan Aturan Ini)

Aturan penghematan token **tidak berlaku** dalam kondisi berikut:
1. Pengguna meminta secara eksplisit: *"tulis lengkap"*, *"jelaskan detail"*, atau *"buatkan seluruh file"*.
2. Sedang merancang arsitektur sistem dari nol atau melakukan *audit* keamanan yang membutuhkan konteks menyeluruh.