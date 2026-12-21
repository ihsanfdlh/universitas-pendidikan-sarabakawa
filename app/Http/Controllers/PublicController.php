<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $rector = [
            'name' => 'Dr. Ihsan Fadhilah, M.Pd.',
            'title' => 'Rektor Universitas Pendidikan Sarabakawa',
            'headline' => 'Pendidikan Berkualitas Dimulai dari Pendidik yang Berdaya',
            'quote' => 'Di Universitas Pendidikan Sarabakawa, kami percaya bahwa transformasi ruang kelas berawal dari kesiapan pedagogis dan ketersediaan bahan ajar yang relevan. Melalui portal ini, seluruh pendidik dapat mengakses perangkat ajar terkurasi secara terbuka untuk memajukan mutu pembelajaran di tanah air.',
            'image' => asset('images/rektor.jpg'),
        ];

        $vision = 'Menjadi universitas pendidikan unggul di tingkat nasional yang memelopori inovasi pedagogi, riset terapan, dan pengembangan sumber belajar digital berkelanjutan pada tahun 2035.';

        $missions = [
            'Menyelenggarakan pendidikan tinggi keguruan dan ilmu pendidikan yang adaptif terhadap perkembangan teknologi pembelajaran.',
            'Mengembangkan riset pedagogi dan mempublikasikan perangkat ajar terbuka yang dapat diakses luas oleh komunitas pendidik.',
            'Membangun kemitraan strategis dengan sekolah mitra dan pemerintah daerah untuk peningkatan mutu tenaga pendidik.',
            'Menanamkan etika profesi, kepemimpinan akademik, dan kepekaan sosial pada setiap lulusan calon pendidik.',
        ];

        $studyPrograms = [
            [
                'name' => 'Pendidikan Guru Sekolah Dasar',
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'degree' => 'S1',
                'degree_label' => 'S1 • Sarjana',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'school',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'icon_class' => 'text-academic-blue',
                'description' => 'Membekali calon guru kelas dengan penguasaan literasi, numerasi, serta metode pembelajaran kreatif berbasis proyek.',
            ],
            [
                'name' => 'Magister Teknologi Pendidikan',
                'slug' => 'magister-teknologi-pendidikan',
                'degree' => 'S2',
                'degree_label' => 'S2 • Magister',
                'faculty' => 'Sekolah Pascasarjana',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'devices',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'icon_class' => 'text-academic-blue',
                'description' => 'Fokus pada perancangan sistem instruksional digital, pengembangan media ajar interaktif, dan evaluasi kurikulum.',
            ],
            [
                'name' => 'Pendidikan Profesi Guru',
                'slug' => 'pendidikan-profesi-guru',
                'degree' => 'PPG',
                'degree_label' => 'PPG • Profesi',
                'faculty' => 'LPTK Universitas Sarabakawa',
                'accreditation' => 'Tersertifikasi Nasional',
                'icon' => 'workspace_premium',
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'icon_class' => 'text-accent-gold',
                'description' => 'Program sertifikasi pendidik profesional melalui praktik microteaching intensif dan pendampingan sekolah mitra.',
            ],
        ];

        $teachingMaterials = [
            [
                'title' => 'RPS Pembelajaran Berbasis Proyek SD',
                'slug' => 'rps-pembelajaran-berbasis-proyek-sd',
                'category' => 'RPS',
                'lecturer_name' => 'Dr. Ratna Wijaya, M.Pd.',
                'file_size' => '2,4 MB',
                'download_count' => 1240,
                'icon' => 'description',
                'badge_class' => 'bg-academic-blue text-on-academic-blue',
            ],
            [
                'title' => 'Modul Ajar Asesmen Formatif Digital',
                'slug' => 'modul-ajar-asesmen-formatif-digital',
                'category' => 'Modul',
                'lecturer_name' => 'Bagus Santoso, M.Kom.',
                'file_size' => '4,1 MB',
                'download_count' => 985,
                'icon' => 'menu_book',
                'badge_class' => 'bg-accent-gold text-on-accent-gold',
            ],
            [
                'title' => 'Silabus Pedagogi Inklusif & Diferensiasi',
                'slug' => 'silabus-pedagogi-inklusif-diferensiasi',
                'category' => 'Silabus',
                'lecturer_name' => 'Prof. Siti Aminah, Ph.D.',
                'file_size' => '1,8 MB',
                'download_count' => 742,
                'icon' => 'article',
                'badge_class' => 'bg-deep-navy text-on-deep-navy',
            ],
            [
                'title' => 'Panduan Praktik Microteaching Terpadu',
                'slug' => 'panduan-praktik-microteaching-terpadu',
                'category' => 'Bahan Ajar',
                'lecturer_name' => 'Dr. Arif Rahman, M.Pd.',
                'file_size' => '5,6 MB',
                'download_count' => 1518,
                'icon' => 'co_present',
                'badge_class' => 'bg-success text-on-success',
            ],
        ];

        $posts = [
            [
                'title' => 'Sarabakawa Gelar Seminar Nasional Inovasi Kurikulum Digital',
                'slug' => 'sarabakawa-gelar-seminar-nasional-inovasi-kurikulum-digital',
                'type' => 'berita',
                'type_label' => 'Berita',
                'published_at' => '18 Desember 2026',
                'excerpt' => 'Ratusan akademisi dan guru berkumpul membahas integrasi teknologi dalam penyusunan perangkat ajar abad ke-21.',
                'thumbnail' => asset('images/berita-1.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
            [
                'title' => 'Pembukaan Pendaftaran PPG Prajabatan Gelombang I Tahun 2027',
                'slug' => 'pembukaan-pendaftaran-ppg-prajabatan-gelombang-i-tahun-2027',
                'type' => 'pengumuman',
                'type_label' => 'Pengumuman',
                'published_at' => '15 Desember 2026',
                'excerpt' => 'Calon peserta dapat melengkapi berkas administrasi dan memilih bidang studi keguruan hingga 20 Januari 2027.',
                'thumbnail' => asset('images/berita-2.jpg'),
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'bg_class' => 'bg-accent-container',
            ],
            [
                'title' => 'Lokakarya Kolaboratif Pengembangan Bahan Ajar Inklusif',
                'slug' => 'lokakarya-kolaboratif-pengembangan-bahan-ajar-inklusif',
                'type' => 'berita',
                'type_label' => 'Berita',
                'published_at' => '10 Desember 2026',
                'excerpt' => 'Mahasiswa semester akhir merancang modul ajar ramah disabilitas bersama dosen pembimbing sekolah mitra.',
                'thumbnail' => asset('images/berita-3.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
        ];

        $facilities = [
            [
                'name' => 'Microteaching Lab',
                'slug' => 'microteaching-lab',
                'description' => 'Ruang simulasi mengajar berstandar nasional dengan papan tulis interaktif dan ruang observasi dosen.',
                'image' => asset('images/fasilitas-1.jpg'),
            ],
            [
                'name' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'description' => 'Koleksi ribuan jurnal kependidikan terindeks, ruang baca tenang, dan stasiun akses repositori digital.',
                'image' => asset('images/fasilitas-2.jpg'),
            ],
            [
                'name' => 'Auditorium Utama',
                'slug' => 'auditorium-utama',
                'description' => 'Gedung serbaguna berkapasitas 800 peserta dengan tata akustik modern untuk seminar nasional dan wisuda.',
                'image' => asset('images/fasilitas-3.jpg'),
            ],
        ];

        return view('public.home', compact(
            'rector',
            'vision',
            'missions',
            'studyPrograms',
            'teachingMaterials',
            'posts',
            'facilities'
        ));
    }

    public function studyPrograms(): Response
    {
        return response('Halaman Program Studi (Placeholder)', 200);
    }

    public function facilities(): Response
    {
        return response('Halaman Fasilitas (Placeholder)', 200);
    }

    public function posts(): Response
    {
        return response('Halaman Berita & Pengumuman (Placeholder)', 200);
    }

    public function teachingMaterials(): Response
    {
        return response('Halaman Repositori Perangkat Ajar (Placeholder)', 200);
    }
}
