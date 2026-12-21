<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sarabakawa.ac.id'],
            [
                'name' => 'Administrator Sarabakawa',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@sarabakawa.ac.id'],
            [
                'name' => 'Editor Konten Akademik',
                'password' => Hash::make('password'),
                'role' => 'editor',
            ]
        );

        $programsData = [
            [
                'name' => 'Pendidikan Guru Sekolah Dasar',
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Menyiapkan guru kelas sekolah dasar yang menguasai pembelajaran tematik terpadu, literasi-numerasi, psikologi perkembangan anak, dan asesmen autentik.',
                'image' => 'images/berita-3.jpg',
            ],
            [
                'name' => 'Magister Teknologi Pendidikan',
                'slug' => 'magister-teknologi-pendidikan',
                'degree' => 'S2',
                'faculty' => 'Sekolah Pascasarjana',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Program pascasarjana yang mendalami rekayasa sistem pembelajaran digital, pengembangan multimedia interaktif, serta manajemen inovasi kurikulum.',
                'image' => 'images/fasilitas-2.jpg',
            ],
            [
                'name' => 'Pendidikan Profesi Guru',
                'slug' => 'pendidikan-profesi-guru',
                'degree' => 'PPG',
                'faculty' => 'LPTK Universitas Sarabakawa',
                'accreditation' => 'Tersertifikasi Nasional',
                'description' => 'Program sertifikasi pendidik profesional melalui lokakarya perangkat ajar, praktik microteaching terbimbing, dan PPL di sekolah mitra unggulan.',
                'image' => 'images/berita-2.jpg',
            ],
            [
                'name' => 'Pendidikan Bahasa Indonesia',
                'slug' => 'pendidikan-bahasa-indonesia',
                'degree' => 'S1',
                'faculty' => 'Fakultas Bahasa dan Sastra',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Membekali calon pendidik bahasa dan sastra Indonesia dengan kompetensi literasi kritis, penulisan akademik, dan pengajaran bahasa berbasis teks multimodal.',
                'image' => 'images/berita-1.jpg',
            ],
            [
                'name' => 'Pendidikan Matematika',
                'slug' => 'pendidikan-matematika',
                'degree' => 'S1',
                'faculty' => 'Fakultas Pendidikan MIPA',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Memadukan penguasaan konsep matematika murni dengan strategi didaktik modern serta pemanfaatan perangkat lunak visualisasi pembelajaran.',
                'image' => 'images/fasilitas-1.jpg',
            ],
            [
                'name' => 'Bimbingan & Konseling Pendidikan',
                'slug' => 'bimbingan-konseling-pendidikan',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Menyiapkan konselor pendidikan profesional yang kompeten dalam layanan pendampingan perkembangan peserta didik dan asesmen psikopedagogis.',
                'image' => 'images/fasilitas-3.jpg',
            ],
        ];

        $programs = [];
        foreach ($programsData as $programData) {
            $programs[$programData['slug']] = StudyProgram::updateOrCreate(
                ['slug' => $programData['slug']],
                $programData
            );
        }

        $facilitiesData = [
            [
                'name' => 'Microteaching Lab',
                'slug' => 'microteaching-lab',
                'category' => 'Laboratorium',
                'description' => 'Dilengkapi papan tulis interaktif, kamera perekam evaluasi mengajar, serta ruang observasi berkaca satu arah untuk pembimbingan dosen.',
                'image' => 'images/fasilitas-1.jpg',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'category' => 'Perpustakaan',
                'description' => 'Menyediakan akses ke 15.000+ jurnal kependidikan internasional, ruang diskusi kelompok, dan terminal pencarian repositori perangkat ajar.',
                'image' => 'images/fasilitas-2.jpg',
            ],
            [
                'name' => 'Auditorium Utama',
                'slug' => 'auditorium-utama',
                'category' => 'Aula Akademik',
                'description' => 'Ruang konferensi berstandar akustik tinggi dengan sistem siaran langsung untuk seminar nasional, kuliah umum, dan upacara wisuda.',
                'image' => 'images/fasilitas-3.jpg',
            ],
            [
                'name' => 'Studio Media Pembelajaran',
                'slug' => 'studio-media-pembelajaran',
                'category' => 'Studio Digital',
                'description' => 'Fasilitas produksi video pembelajaran, perekaman siniar edukasi, dan pengembangan aset multimedia interaktif bagi dosen serta mahasiswa.',
                'image' => 'images/berita-1.jpg',
            ],
            [
                'name' => 'Laboratorium Komputer Terpadu',
                'slug' => 'laboratorium-komputer-terpadu',
                'category' => 'Laboratorium',
                'description' => 'Ruang praktikum komputasi pendidikan dengan 60 unit workstation, jaringan berkecepatan tinggi, dan perangkat lunak analisis statistik.',
                'image' => 'images/berita-2.jpg',
            ],
            [
                'name' => 'Pusat Inovasi Kurikulum',
                'slug' => 'pusat-inovasi-kurikulum',
                'category' => 'Ruang Riset',
                'description' => 'Ruang kerja kolaboratif untuk penyusunan perangkat ajar terbuka, lokakarya sekolah mitra, dan inkubasi riset pedagogi terapan.',
                'image' => 'images/berita-3.jpg',
            ],
        ];

        foreach ($facilitiesData as $facilityData) {
            Facility::updateOrCreate(
                ['slug' => $facilityData['slug']],
                $facilityData
            );
        }

        $postsData = [
            [
                'user_id' => $admin->id,
                'title' => 'Sarabakawa Gelar Seminar Nasional Inovasi Kurikulum Digital',
                'slug' => 'sarabakawa-gelar-seminar-nasional-inovasi-kurikulum-digital',
                'type' => 'berita',
                'excerpt' => 'Ratusan akademisi dan guru berkumpul membahas integrasi teknologi dalam penyusunan perangkat ajar abad ke-21.',
                'content' => "Universitas Pendidikan Sarabakawa sukses menyelenggarakan Seminar Nasional Inovasi Kurikulum Digital yang dihadiri oleh lebih dari 450 pendidik, peneliti pendidikan, dan mahasiswa calon guru.\n\nForum ilmiah tahunan ini menyoroti pentingnya keterbukaan sumber belajar digital yang terstandar, mulai dari Rencana Pembelajaran Semester (RPS), modul ajar, hingga asesmen formatif kolaboratif.",
                'thumbnail' => 'images/berita-1.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Pembukaan Pendaftaran PPG Prajabatan Gelombang I Tahun 2027',
                'slug' => 'pembukaan-pendaftaran-ppg-prajabatan-gelombang-i-tahun-2027',
                'type' => 'pengumuman',
                'excerpt' => 'Calon peserta dapat melengkapi berkas administrasi dan memilih bidang studi keguruan hingga 20 Januari 2027.',
                'content' => "LPTK Universitas Pendidikan Sarabakawa resmi membuka pendaftaran Program Pendidikan Profesi Guru (PPG) Prajabatan Gelombang I Tahun Akademik 2027.\n\nCalon peserta dapat mengunggah ijazah terlegalisasi, transkrip nilai, dan esai motivasi mengajar melalui portal pendaftaran hingga 20 Januari 2027.",
                'thumbnail' => 'images/berita-2.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Lokakarya Kolaboratif Pengembangan Bahan Ajar Inklusif',
                'slug' => 'lokakarya-kolaboratif-pengembangan-bahan-ajar-inklusif',
                'type' => 'berita',
                'excerpt' => 'Mahasiswa semester akhir merancang modul ajar ramah disabilitas bersama dosen pembimbing sekolah mitra.',
                'content' => "Sebanyak 80 mahasiswa semester akhir Program Studi Pendidikan Guru Sekolah Dasar mengikuti lokakarya intensif penyusunan bahan ajar inklusif di Pusat Inovasi Kurikulum.\n\nModul ajar terpilih akan dikurasi oleh tim dosen dan dipublikasikan di Repositori Perangkat Ajar Universitas Pendidikan Sarabakawa.",
                'thumbnail' => 'images/berita-3.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Perluasan Kerja Sama 24 Sekolah Mitra di Kalimantan Selatan',
                'slug' => 'perluasan-kerja-sama-24-sekolah-mitra-di-kalimantan-selatan',
                'type' => 'berita',
                'excerpt' => 'Penandatanganan nota kesepahaman untuk penempatan praktik lapangan mahasiswa kependidikan semester genap.',
                'content' => "Universitas Pendidikan Sarabakawa memperluas jejaring kemitraan pendidikan bersama 24 sekolah dasar dan menengah di wilayah Kalimantan Selatan untuk mendukung program praktik lapangan mahasiswa.",
                'thumbnail' => 'images/hero.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'excerpt' => 'Mahasiswa aktif program S1 dan S2 wajib melakukan bimbingan akademik sebelum masa pengisian KRS dimulai.',
                'content' => "Pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dilaksanakan pada 11–22 Januari 2027. Mahasiswa diwajibkan berkonsultasi dengan Dosen Pembimbing Akademik sebelum melakukan pengisian.",
                'thumbnail' => 'images/fasilitas-2.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(18),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Hibah Penulisan Modul Ajar Terbuka bagi Dosen',
                'slug' => 'hibah-penulisan-modul-ajar-terbuka-bagi-dosen',
                'type' => 'pengumuman',
                'excerpt' => 'Lembaga Pengembangan Pembelajaran membuka pengajuan proposal penyusunan modul ajar digital untuk repositori kampus.',
                'content' => "Lembaga Pengembangan Pembelajaran (LPP) mengundang seluruh dosen tetap untuk mengajukan proposal Hibah Penulisan Modul Ajar Terbuka Tahun 2027 paling lambat 15 Januari 2027.",
                'thumbnail' => 'images/fasilitas-1.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(22),
            ],
        ];

        foreach ($postsData as $postData) {
            Post::updateOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );
        }

        $materialsData = [
            [
                'user_id' => $admin->id,
                'study_program_id' => $programs['pendidikan-guru-sekolah-dasar']->id,
                'title' => 'RPS Pembelajaran Berbasis Proyek SD',
                'slug' => 'rps-pembelajaran-berbasis-proyek-sd',
                'category' => 'RPS',
                'lecturer_name' => 'Dr. Ratna Wijaya, M.Pd.',
                'description' => 'Rencana Pembelajaran Semester (RPS) ini dirancang untuk mata kuliah Strategi Pembelajaran SD dengan pendekatan Project-Based Learning (PjBL), mencakup rubrik penilaian autentik dan lembar kerja mahasiswa selama 16 pertemuan.',
                'file_path' => 'materials/rps-pembelajaran-berbasis-proyek-sd.pdf',
                'file_type' => 'PDF',
                'file_size' => '2.4 MB',
                'download_count' => 1240,
                'is_published' => true,
            ],
            [
                'user_id' => $editor->id,
                'study_program_id' => $programs['magister-teknologi-pendidikan']->id,
                'title' => 'Modul Ajar Asesmen Formatif Digital',
                'slug' => 'modul-ajar-asesmen-formatif-digital',
                'category' => 'Modul',
                'lecturer_name' => 'Bagus Santoso, M.Kom.',
                'description' => 'Modul ajar komprehensif yang membahas perancangan instrumen asesmen formatif berbantuan platform digital, analisis butir soal otomatis, dan umpan balik adaptif.',
                'file_path' => 'materials/modul-ajar-asesmen-formatif-digital.pdf',
                'file_type' => 'PDF',
                'file_size' => '4.1 MB',
                'download_count' => 985,
                'is_published' => true,
            ],
            [
                'user_id' => $editor->id,
                'study_program_id' => $programs['pendidikan-profesi-guru']->id,
                'title' => 'Silabus Pedagogi Inklusif & Diferensiasi',
                'slug' => 'silabus-pedagogi-inklusif-diferensiasi',
                'category' => 'Silabus',
                'lecturer_name' => 'Prof. Siti Aminah, Ph.D.',
                'description' => 'Silabus lengkap untuk program PPG yang memuat capaian pembelajaran, strategi diferensiasi konten dan proses, serta adaptasi media pembelajaran.',
                'file_path' => 'materials/silabus-pedagogi-inklusif-diferensiasi.pdf',
                'file_type' => 'PDF',
                'file_size' => '1.8 MB',
                'download_count' => 742,
                'is_published' => true,
            ],
            [
                'user_id' => $admin->id,
                'study_program_id' => $programs['pendidikan-profesi-guru']->id,
                'title' => 'Panduan Praktik Microteaching Terpadu',
                'slug' => 'panduan-praktik-microteaching-terpadu',
                'category' => 'Bahan Ajar',
                'lecturer_name' => 'Dr. Arif Rahman, M.Pd.',
                'description' => 'Buku panduan dan lembar observasi keterampilan dasar mengajar untuk mahasiswa PPG, dilengkapi skenario simulasi kelas dan manajemen waktu mengajar.',
                'file_path' => 'materials/panduan-praktik-microteaching-terpadu.pdf',
                'file_type' => 'PDF',
                'file_size' => '5.6 MB',
                'download_count' => 1518,
                'is_published' => true,
            ],
            [
                'user_id' => $editor->id,
                'study_program_id' => $programs['pendidikan-bahasa-indonesia']->id,
                'title' => 'Modul Literasi Membaca Kritis',
                'slug' => 'modul-literasi-membaca-kritis',
                'category' => 'Modul',
                'lecturer_name' => 'Dra. Lestari Handayani, M.Hum.',
                'description' => 'Modul perkuliahan yang membekali calon guru Bahasa Indonesia dengan teknik analisis wacana kritis dan perancangan tugas membaca berbasis teks multimodal.',
                'file_path' => 'materials/modul-literasi-membaca-kritis.pdf',
                'file_type' => 'PDF',
                'file_size' => '3.2 MB',
                'download_count' => 634,
                'is_published' => true,
            ],
            [
                'user_id' => $admin->id,
                'study_program_id' => $programs['pendidikan-matematika']->id,
                'title' => 'RPS Geometri Analitik & Visualisasi',
                'slug' => 'rps-geometri-analitik-visualisasi',
                'category' => 'RPS',
                'lecturer_name' => 'Dr. Hendra Gunawan, M.Si.',
                'description' => 'Rencana Pembelajaran Semester untuk mata kuliah Geometri Analitik dengan integrasi perangkat lunak visualisasi dinamis.',
                'file_path' => 'materials/rps-geometri-analitik-visualisasi.pdf',
                'file_type' => 'PDF',
                'file_size' => '1.9 MB',
                'download_count' => 891,
                'is_published' => true,
            ],
            [
                'user_id' => $editor->id,
                'study_program_id' => $programs['magister-teknologi-pendidikan']->id,
                'title' => 'Bahan Ajar Media Interaktif Berbasis Web',
                'slug' => 'bahan-ajar-media-interaktif-berbasis-web',
                'category' => 'Bahan Ajar',
                'lecturer_name' => 'Dr. Rina Kusuma, M.T.',
                'description' => 'Materi presentasi dan panduan prototipe media pembelajaran interaktif berbasis web menggunakan standar aksesibilitas pendidikan modern.',
                'file_path' => 'materials/bahan-ajar-media-interaktif-berbasis-web.pdf',
                'file_type' => 'PDF',
                'file_size' => '6.4 MB',
                'download_count' => 512,
                'is_published' => true,
            ],
            [
                'user_id' => $admin->id,
                'study_program_id' => $programs['pendidikan-guru-sekolah-dasar']->id,
                'title' => 'Silabus Evaluasi Pembelajaran Numerasi SD',
                'slug' => 'silabus-evaluasi-pembelajaran-numerasi-sd',
                'category' => 'Silabus',
                'lecturer_name' => 'M. Fauzan Hakim, M.Pd.',
                'description' => 'Silabus mata kuliah Evaluasi Pembelajaran Numerasi yang memetakan indikator asesmen kompetensi minimum (AKM) untuk jenjang sekolah dasar.',
                'file_path' => 'materials/silabus-evaluasi-pembelajaran-numerasi-sd.pdf',
                'file_type' => 'PDF',
                'file_size' => '1.5 MB',
                'download_count' => 429,
                'is_published' => true,
            ],
        ];

        foreach ($materialsData as $materialData) {
            TeachingMaterial::updateOrCreate(
                ['slug' => $materialData['slug']],
                $materialData
            );

            $pdfContent = $this->generateSamplePdf($materialData['title'], $materialData['lecturer_name']);
            Storage::disk(config('filesystems.media_disk', 'public'))->put($materialData['file_path'], $pdfContent);
        }
    }

    /**
     * Generate a minimal valid PDF document for sample teaching materials.
     */
    private function generateSamplePdf(string $title, string $lecturer): string
    {
        $safeTitle = str_replace(['(', ')', '\\'], ['\\(', '\\)', '\\\\'], $title);
        $safeLecturer = str_replace(['(', ')', '\\'], ['\\(', '\\)', '\\\\'], $lecturer);
        $stream = "BT /F1 16 Tf 50 750 Td ({$safeTitle}) Tj 0 -28 Td /F1 12 Tf (Dosen: {$safeLecturer}) Tj 0 -22 Td (Universitas Pendidikan Sarabakawa - Repositori Perangkat Ajar) Tj ET";
        $length = strlen($stream);

        return "%PDF-1.4\n"
            . "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            . "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            . "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            . "4 0 obj << /Length {$length} >> stream\n{$stream}\nendstream endobj\n"
            . "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            . "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n"
            . "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n"
            . (295 + $length)
            . "\n%%EOF\n";
    }
}
