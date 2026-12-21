<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public function studyPrograms(): View
    {
        $studyPrograms = $this->dummyStudyPrograms();

        return view('public.programs', compact('studyPrograms'));
    }

    public function facilities(): View
    {
        $facilities = $this->dummyFacilities();

        return view('public.facilities', compact('facilities'));
    }

    public function posts(Request $request): View
    {
        $allPosts = collect($this->dummyPosts());

        $selectedCategory = (string) $request->query('kategori', 'Semua');
        $search = trim((string) $request->query('q', ''));

        $filtered = $allPosts->filter(function (array $post) use ($selectedCategory, $search): bool {
            if ($selectedCategory !== 'Semua' && $post['category'] !== $selectedCategory) {
                return false;
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['author']);
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        $perPage = 6;
        $currentPage = max(1, (int) $request->query('page', 1));
        $posts = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $categories = ['Semua', 'Berita', 'Pengumuman'];
        $totalAll = $allPosts->count();

        return view('public.posts.index', compact(
            'posts',
            'categories',
            'selectedCategory',
            'search',
            'totalAll'
        ));
    }

    public function postDetail(string $slug): View
    {
        $allPosts = collect($this->dummyPosts());
        $post = $allPosts->firstWhere('slug', $slug);

        if ($post === null) {
            abort(404);
        }

        $relatedPosts = $allPosts
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.posts.show', compact('post', 'relatedPosts'));
    }

    public function teachingMaterials(Request $request): View
    {
        return $this->materials($request);
    }

    public function materials(Request $request): View
    {
        $allMaterials = collect($this->dummyTeachingMaterials());

        $search = trim((string) $request->query('q', ''));
        $selectedProdi = (string) $request->query('prodi', 'Semua');
        $selectedCategory = (string) $request->query('kategori', 'Semua');

        $filtered = $allMaterials->filter(function (array $item) use ($search, $selectedProdi, $selectedCategory): bool {
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(
                    $item['title'] . ' ' . $item['lecturer_name'] . ' ' . $item['course_code'] . ' ' . $item['study_program']
                );
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($selectedProdi !== 'Semua' && $item['study_program'] !== $selectedProdi) {
                return false;
            }

            if ($selectedCategory !== 'Semua' && $item['category'] !== $selectedCategory) {
                return false;
            }

            return true;
        })->values();

        $perPage = 6;
        $currentPage = max(1, (int) $request->query('page', 1));
        $materials = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $studyPrograms = [
            'S1 Pendidikan Guru Sekolah Dasar',
            'S2 Magister Teknologi Pendidikan',
            'PPG Pendidikan Profesi Guru',
            'S1 Pendidikan Bahasa Indonesia',
            'S1 Pendidikan Matematika',
        ];

        $categories = ['Semua', 'RPS', 'Modul', 'Silabus', 'Bahan Ajar'];
        $totalAll = $allMaterials->count();

        return view('public.materials.index', compact(
            'materials',
            'studyPrograms',
            'categories',
            'totalAll',
            'search',
            'selectedProdi',
            'selectedCategory'
        ));
    }

    public function teachingMaterialDetail(string $slug): View
    {
        return $this->materialDetail($slug);
    }

    public function materialDetail(string $slug): View
    {
        $allMaterials = collect($this->dummyTeachingMaterials());
        $material = $allMaterials->firstWhere('slug', $slug);

        if ($material === null) {
            abort(404);
        }

        $relatedMaterials = $allMaterials
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.materials.show', compact('material', 'relatedMaterials'));
    }

    public function downloadTeachingMaterial(string $slug): Response
    {
        $material = collect($this->dummyTeachingMaterials())->firstWhere('slug', $slug);

        if ($material === null) {
            abort(404);
        }

        return response('Simulasi unduhan perangkat ajar: ' . $material['title'], 200);
    }

    private function dummyTeachingMaterials(): array
    {
        return [
            [
                'title' => 'RPS Pembelajaran Berbasis Proyek SD',
                'slug' => 'rps-pembelajaran-berbasis-proyek-sd',
                'category' => 'RPS',
                'study_program' => 'S1 Pendidikan Guru Sekolah Dasar',
                'lecturer_name' => 'Dr. Ratna Wijaya, M.Pd.',
                'course_code' => 'PGSD-304',
                'file_type' => 'PDF',
                'file_size' => '2.4 MB',
                'download_count' => 1240,
                'uploaded_at' => '12 Des 2026',
                'description' => 'Rencana Pembelajaran Semester (RPS) ini dirancang untuk mata kuliah Strategi Pembelajaran SD dengan pendekatan Project-Based Learning (PjBL), mencakup rubrik penilaian autentik dan lembar kerja mahasiswa selama 16 pertemuan.',
                'badge_class' => 'bg-academic-blue text-on-academic-blue',
                'icon' => 'description',
            ],
            [
                'title' => 'Modul Ajar Asesmen Formatif Digital',
                'slug' => 'modul-ajar-asesmen-formatif-digital',
                'category' => 'Modul',
                'study_program' => 'S2 Magister Teknologi Pendidikan',
                'lecturer_name' => 'Bagus Santoso, M.Kom.',
                'course_code' => 'MTP-512',
                'file_type' => 'PDF',
                'file_size' => '4.1 MB',
                'download_count' => 985,
                'uploaded_at' => '10 Des 2026',
                'description' => 'Modul ajar komprehensif yang membahas perancangan instrumen asesmen formatif berbantuan platform digital, analisis butir soal otomatis, dan umpan balik adaptif untuk pembelajaran abad ke-21.',
                'badge_class' => 'bg-accent-gold text-on-accent-gold',
                'icon' => 'menu_book',
            ],
            [
                'title' => 'Silabus Pedagogi Inklusif & Diferensiasi',
                'slug' => 'silabus-pedagogi-inklusif-diferensiasi',
                'category' => 'Silabus',
                'study_program' => 'PPG Pendidikan Profesi Guru',
                'lecturer_name' => 'Prof. Siti Aminah, Ph.D.',
                'course_code' => 'PPG-201',
                'file_type' => 'DOCX',
                'file_size' => '1.8 MB',
                'download_count' => 742,
                'uploaded_at' => '08 Des 2026',
                'description' => 'Silabus lengkap untuk program PPG yang memuat capaian pembelajaran, strategi diferensiasi konten dan proses, serta adaptasi media pembelajaran bagi peserta didik berkebutuhan khusus.',
                'badge_class' => 'bg-deep-navy text-on-deep-navy',
                'icon' => 'article',
            ],
            [
                'title' => 'Panduan Praktik Microteaching Terpadu',
                'slug' => 'panduan-praktik-microteaching-terpadu',
                'category' => 'Bahan Ajar',
                'study_program' => 'PPG Pendidikan Profesi Guru',
                'lecturer_name' => 'Dr. Arif Rahman, M.Pd.',
                'course_code' => 'PPG-210',
                'file_type' => 'PDF',
                'file_size' => '5.6 MB',
                'download_count' => 1518,
                'uploaded_at' => '05 Des 2026',
                'description' => 'Buku panduan dan lembar observasi keterampilan dasar mengajar untuk mahasiswa PPG, dilengkapi skenario simulasi kelas, teknik bertanya tingkat tinggi, dan manajemen waktu mengajar.',
                'badge_class' => 'bg-success text-on-success',
                'icon' => 'co_present',
            ],
            [
                'title' => 'Modul Literasi Membaca Kritis',
                'slug' => 'modul-literasi-membaca-kritis',
                'category' => 'Modul',
                'study_program' => 'S1 Pendidikan Bahasa Indonesia',
                'lecturer_name' => 'Dra. Lestari Handayani, M.Hum.',
                'course_code' => 'PBI-208',
                'file_type' => 'PDF',
                'file_size' => '3.2 MB',
                'download_count' => 634,
                'uploaded_at' => '02 Des 2026',
                'description' => 'Modul perkuliahan yang membekali calon guru Bahasa Indonesia dengan teknik analisis wacana kritis, evaluasi sumber informasi, dan perancangan tugas membaca berbasis teks multimodal.',
                'badge_class' => 'bg-accent-gold text-on-accent-gold',
                'icon' => 'menu_book',
            ],
            [
                'title' => 'RPS Geometri Analitik & Visualisasi',
                'slug' => 'rps-geometri-analitik-visualisasi',
                'category' => 'RPS',
                'study_program' => 'S1 Pendidikan Matematika',
                'lecturer_name' => 'Dr. Hendra Gunawan, M.Si.',
                'course_code' => 'PMAT-203',
                'file_type' => 'PDF',
                'file_size' => '1.9 MB',
                'download_count' => 891,
                'uploaded_at' => '29 Nov 2026',
                'description' => 'Rencana Pembelajaran Semester untuk mata kuliah Geometri Analitik dengan integrasi perangkat lunak visualisasi dinamis guna memperkuat pemahaman konsep ruang dan transformasi.',
                'badge_class' => 'bg-academic-blue text-on-academic-blue',
                'icon' => 'description',
            ],
            [
                'title' => 'Bahan Ajar Media Interaktif Berbasis Web',
                'slug' => 'bahan-ajar-media-interaktif-berbasis-web',
                'category' => 'Bahan Ajar',
                'study_program' => 'S2 Magister Teknologi Pendidikan',
                'lecturer_name' => 'Dr. Rina Kusuma, M.T.',
                'course_code' => 'MTP-518',
                'file_type' => 'PPTX',
                'file_size' => '6.4 MB',
                'download_count' => 512,
                'uploaded_at' => '24 Nov 2026',
                'description' => 'Materi presentasi dan panduan prototipe media pembelajaran interaktif berbasis web menggunakan standar aksesibilitas pendidikan modern.',
                'badge_class' => 'bg-success text-on-success',
                'icon' => 'co_present',
            ],
            [
                'title' => 'Silabus Evaluasi Pembelajaran Numerasi SD',
                'slug' => 'silabus-evaluasi-pembelajaran-numerasi-sd',
                'category' => 'Silabus',
                'study_program' => 'S1 Pendidikan Guru Sekolah Dasar',
                'lecturer_name' => 'M. Fauzan Hakim, M.Pd.',
                'course_code' => 'PGSD-402',
                'file_type' => 'PDF',
                'file_size' => '1.5 MB',
                'download_count' => 429,
                'uploaded_at' => '18 Nov 2026',
                'description' => 'Silabus mata kuliah Evaluasi Pembelajaran Numerasi yang memetakan indikator asesmen kompetensi minimum (AKM) untuk jenjang sekolah dasar.',
                'badge_class' => 'bg-deep-navy text-on-deep-navy',
                'icon' => 'article',
            ],
        ];
    }

    private function dummyStudyPrograms(): array
    {
        return [
            [
                'name' => 'Pendidikan Guru Sekolah Dasar',
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'degree' => 'S1 • Sarjana',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Menyiapkan guru kelas sekolah dasar yang menguasai pembelajaran tematik terpadu, literasi-numerasi, psikologi perkembangan anak, dan asesmen autentik.',
                'duration' => 'Masa Studi: 8 Semester',
                'degree_title' => 'Gelar: S.Pd.',
                'image' => asset('images/berita-3.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
            [
                'name' => 'Magister Teknologi Pendidikan',
                'slug' => 'magister-teknologi-pendidikan',
                'degree' => 'S2 • Magister',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Program pascasarjana yang mendalami rekayasa sistem pembelajaran digital, pengembangan multimedia interaktif, serta manajemen inovasi kurikulum.',
                'duration' => 'Masa Studi: 4 Semester',
                'degree_title' => 'Gelar: M.Pd.',
                'image' => asset('images/fasilitas-2.jpg'),
                'badge_class' => 'bg-secondary-container text-on-secondary-container',
                'bg_class' => 'bg-secondary-container',
            ],
            [
                'name' => 'Pendidikan Profesi Guru',
                'slug' => 'pendidikan-profesi-guru',
                'degree' => 'PPG • Profesi',
                'accreditation' => 'Tersertifikasi',
                'description' => 'Program sertifikasi pendidik profesional melalui lokakarya perangkat ajar, praktik microteaching terbimbing, dan PPL di sekolah mitra unggulan.',
                'duration' => 'Masa Studi: 2 Semester',
                'degree_title' => 'Gelar: Gr.',
                'image' => asset('images/berita-2.jpg'),
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'bg_class' => 'bg-accent-container',
            ],
            [
                'name' => 'Pendidikan Bahasa Indonesia',
                'slug' => 'pendidikan-bahasa-indonesia',
                'degree' => 'S1 • Sarjana',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Membekali calon pendidik bahasa dan sastra Indonesia dengan kompetensi literasi kritis, penulisan akademik, dan pengajaran bahasa berbasis teks multimodal.',
                'duration' => 'Masa Studi: 8 Semester',
                'degree_title' => 'Gelar: S.Pd.',
                'image' => asset('images/berita-1.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
            [
                'name' => 'Pendidikan Matematika',
                'slug' => 'pendidikan-matematika',
                'degree' => 'S1 • Sarjana',
                'accreditation' => 'Akreditasi Unggul',
                'description' => 'Memadukan penguasaan konsep matematika murni dengan strategi didaktik modern serta pemanfaatan perangkat lunak visualisasi pembelajaran.',
                'duration' => 'Masa Studi: 8 Semester',
                'degree_title' => 'Gelar: S.Pd.',
                'image' => asset('images/fasilitas-1.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
            [
                'name' => 'Bimbingan & Konseling Pendidikan',
                'slug' => 'bimbingan-konseling-pendidikan',
                'degree' => 'S1 • Sarjana',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Menyiapkan konselor pendidikan profesional yang kompeten dalam layanan pendampingan perkembangan peserta didik, asesmen psikopedagogis, dan konseling karier.',
                'duration' => 'Masa Studi: 8 Semester',
                'degree_title' => 'Gelar: S.Pd.',
                'image' => asset('images/fasilitas-3.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
            ],
        ];
    }

    private function dummyFacilities(): array
    {
        return [
            [
                'name' => 'Microteaching Lab',
                'slug' => 'microteaching-lab',
                'category' => 'Laboratorium',
                'description' => 'Dilengkapi papan tulis interaktif, kamera perekam evaluasi mengajar, serta ruang observasi berkaca satu arah untuk pembimbingan dosen.',
                'meta_left' => 'Kapasitas: 24 Mahasiswa',
                'meta_right' => 'Gedung A Lt. 2',
                'image' => asset('images/fasilitas-1.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'category' => 'Perpustakaan',
                'description' => 'Menyediakan akses ke 15.000+ jurnal kependidikan internasional, ruang diskusi kelompok, dan terminal pencarian repositori perangkat ajar.',
                'meta_left' => '07.30 – 20.00 WIB',
                'meta_right' => 'Gedung Pustaka',
                'image' => asset('images/fasilitas-2.jpg'),
                'badge_class' => 'bg-secondary-container text-on-secondary-container',
            ],
            [
                'name' => 'Auditorium Utama',
                'slug' => 'auditorium-utama',
                'category' => 'Aula Akademik',
                'description' => 'Ruang konferensi berstandar akustik tinggi dengan sistem siaran langsung untuk seminar nasional, kuliah umum, dan upacara wisuda.',
                'meta_left' => 'Kapasitas: 800 Kursi',
                'meta_right' => 'Sayap Timur',
                'image' => asset('images/fasilitas-3.jpg'),
                'badge_class' => 'bg-accent-container text-on-accent-container',
            ],
            [
                'name' => 'Studio Media Pembelajaran',
                'slug' => 'studio-media-pembelajaran',
                'category' => 'Studio Digital',
                'description' => 'Fasilitas produksi video pembelajaran, perekaman siniar edukasi, dan pengembangan aset multimedia interaktif bagi dosen serta mahasiswa.',
                'meta_left' => 'Peralatan 4K & Audio',
                'meta_right' => 'Gedung Inovasi Lt. 3',
                'image' => asset('images/berita-1.jpg'),
                'badge_class' => 'bg-primary-container text-on-primary-container',
            ],
            [
                'name' => 'Laboratorium Komputer Terpadu',
                'slug' => 'laboratorium-komputer-terpadu',
                'category' => 'Laboratorium',
                'description' => 'Ruang praktikum komputasi pendidikan dengan 60 unit workstation, jaringan berkecepatan tinggi, dan perangkat lunak analisis statistik.',
                'meta_left' => 'Kapasitas: 60 Unit PC',
                'meta_right' => 'Gedung B Lt. 1',
                'image' => asset('images/berita-2.jpg'),
                'badge_class' => 'bg-secondary-container text-on-secondary-container',
            ],
            [
                'name' => 'Pusat Inovasi Kurikulum',
                'slug' => 'pusat-inovasi-kurikulum',
                'category' => 'Ruang Riset',
                'description' => 'Ruang kerja kolaboratif untuk penyusunan perangkat ajar terbuka, lokakarya sekolah mitra, dan inkubasi riset pedagogi terapan.',
                'meta_left' => 'Akses Civitas Akademika',
                'meta_right' => 'Gedung Rektorat Lt. 2',
                'image' => asset('images/berita-3.jpg'),
                'badge_class' => 'bg-accent-container text-on-accent-container',
            ],
        ];
    }

    private function dummyPosts(): array
    {
        return [
            [
                'title' => 'Sarabakawa Gelar Seminar Nasional Inovasi Kurikulum Digital',
                'slug' => 'sarabakawa-gelar-seminar-nasional-inovasi-kurikulum-digital',
                'category' => 'Berita',
                'published_at' => '18 Des 2026',
                'published_at_full' => '18 Desember 2026',
                'author' => 'Tim Humas Akademik',
                'read_time' => '4 menit baca',
                'excerpt' => 'Ratusan akademisi dan guru berkumpul membahas integrasi teknologi dalam penyusunan perangkat ajar abad ke-21.',
                'thumbnail' => asset('images/berita-1.jpg'),
                'caption' => 'Sesi pemaparan materi utama Seminar Nasional Inovasi Kurikulum Digital di Auditorium Utama Universitas Pendidikan Sarabakawa.',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
                'lead' => 'Universitas Pendidikan Sarabakawa sukses menyelenggarakan Seminar Nasional Inovasi Kurikulum Digital yang dihadiri oleh lebih dari 450 pendidik, peneliti pendidikan, dan mahasiswa calon guru dari berbagai daerah di Indonesia.',
                'paragraphs' => [
                    'Mengusung tema integrasi teknologi dalam perancangan perangkat ajar, forum ilmiah tahunan ini menyoroti pentingnya keterbukaan sumber belajar digital yang terstandar. Para narasumber menekankan bahwa transformasi pembelajaran tidak hanya bergantung pada perangkat keras di kelas, melainkan pada kualitas Rencana Pembelajaran Semester (RPS), modul ajar, serta asesmen formatif yang disusun secara kolaboratif.',
                ],
                'subheading' => 'Mendorong Repositori Perangkat Ajar Terbuka',
                'subheading_paragraph' => 'Dalam sambutannya, Wakil Rektor Bidang Akademik menyampaikan bahwa portal Repositori Perangkat Ajar Universitas Pendidikan Sarabakawa kini telah menghimpun ratusan dokumen pembelajaran yang dapat diunduh secara bebas oleh guru sekolah mitra maupun mahasiswa Pendidikan Profesi Guru (PPG).',
                'quote' => 'Berbagi perangkat ajar teruji adalah langkah paling nyata untuk mempercepat pemerataan mutu pengajaran di ruang-ruang kelas Indonesia.',
                'closing' => 'Rangkaian seminar ditutup dengan sesi lokakarya paralel di Microteaching Lab, di mana para peserta mempraktikkan langsung penyusunan modul ajar diferensiasi serta evaluasi berbasis portofolio digital.',
            ],
            [
                'title' => 'Pembukaan Pendaftaran PPG Prajabatan Gelombang I Tahun 2027',
                'slug' => 'pembukaan-pendaftaran-ppg-prajabatan-gelombang-i-tahun-2027',
                'category' => 'Pengumuman',
                'published_at' => '15 Des 2026',
                'published_at_full' => '15 Desember 2026',
                'author' => 'Panitia Seleksi PPG',
                'read_time' => '3 menit baca',
                'excerpt' => 'Calon peserta dapat melengkapi berkas administrasi dan memilih bidang studi keguruan hingga 20 Januari 2027.',
                'thumbnail' => asset('images/berita-2.jpg'),
                'caption' => 'Informasi resmi pendaftaran Pendidikan Profesi Guru (PPG) Prajabatan Universitas Pendidikan Sarabakawa.',
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'bg_class' => 'bg-accent-container',
                'lead' => 'Lembaga Pendidikan Tenaga Kependidikan (LPTK) Universitas Pendidikan Sarabakawa resmi membuka pendaftaran Program Pendidikan Profesi Guru (PPG) Prajabatan Gelombang I Tahun Akademik 2027.',
                'paragraphs' => [
                    'Program ini ditujukan bagi lulusan sarjana kependidikan maupun non-kependidikan yang memiliki komitmen kuat untuk berkarier sebagai guru profesional bersertifikat pendidik.',
                    'Berkas administrasi meliputi ijazah terlegalisasi, transkrip nilai, surat keterangan sehat jasmani dan rohani, serta esai motivasi mengajar dapat diunggah melalui portal pendaftaran hingga 20 Januari 2027.',
                ],
                'subheading' => 'Tahapan Seleksi & Jadwal Orientasi',
                'subheading_paragraph' => 'Peserta yang lolos verifikasi administrasi akan mengikuti tes substantif berbasis komputer serta wawancara kompetensi pedagogik pada awal Februari 2027.',
                'quote' => 'Kami mencari calon pendidik yang berintegritas, adaptif terhadap teknologi, dan siap mengabdi untuk kemajuan pendidikan nasional.',
                'closing' => 'Informasi detail mengenai kuota bidang studi dan panduan pendaftaran tersedia pada layanan informasi akademik fakultas.',
            ],
            [
                'title' => 'Lokakarya Kolaboratif Pengembangan Bahan Ajar Inklusif',
                'slug' => 'lokakarya-kolaboratif-pengembangan-bahan-ajar-inklusif',
                'category' => 'Berita',
                'published_at' => '10 Des 2026',
                'published_at_full' => '10 Desember 2026',
                'author' => 'Tim Humas Akademik',
                'read_time' => '3 menit baca',
                'excerpt' => 'Mahasiswa semester akhir merancang modul ajar ramah disabilitas bersama dosen pembimbing sekolah mitra.',
                'thumbnail' => asset('images/berita-3.jpg'),
                'caption' => 'Mahasiswa dan dosen pembimbing berdiskusi dalam lokakarya pengembangan modul ajar inklusif.',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
                'lead' => 'Sebanyak 80 mahasiswa semester akhir Program Studi Pendidikan Guru Sekolah Dasar mengikuti lokakarya intensif penyusunan bahan ajar inklusif di Pusat Inovasi Kurikulum.',
                'paragraphs' => [
                    'Kegiatan ini menghadirkan praktisi pendidikan khusus dari sekolah mitra untuk memandu mahasiswa dalam merancang materi ajar yang dapat diakses oleh peserta didik dengan beragam gaya belajar dan kebutuhan khusus.',
                ],
                'subheading' => 'Publikasi Modul ke Repositori Kampus',
                'subheading_paragraph' => 'Seluruh modul ajar terpilih akan melalui proses kurasi tim dosen sebelum dipublikasikan secara terbuka di Repositori Perangkat Ajar Universitas Pendidikan Sarabakawa.',
                'quote' => null,
                'closing' => 'Melalui kolaborasi ini, mahasiswa diharapkan tidak hanya siap mengajar secara konseptual, tetapi juga peka terhadap prinsip keadilan akses dalam pendidikan.',
            ],
            [
                'title' => 'Perluasan Kerja Sama 24 Sekolah Mitra di Kalimantan Selatan',
                'slug' => 'perluasan-kerja-sama-24-sekolah-mitra-di-kalimantan-selatan',
                'category' => 'Berita',
                'published_at' => '04 Des 2026',
                'published_at_full' => '4 Desember 2026',
                'author' => 'Biro Kerja Sama Akademik',
                'read_time' => '3 menit baca',
                'excerpt' => 'Penandatanganan nota kesepahaman untuk penempatan praktik lapangan mahasiswa kependidikan semester genap.',
                'thumbnail' => asset('images/hero.jpg'),
                'caption' => 'Penandatanganan kerja sama antara pimpinan universitas dan perwakilan sekolah mitra.',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
                'lead' => 'Universitas Pendidikan Sarabakawa memperluas jejaring kemitraan pendidikan dengan menandatangani nota kesepahaman bersama 24 sekolah dasar dan menengah di wilayah Kalimantan Selatan.',
                'paragraphs' => [
                    'Kerja sama ini mencakup penempatan mahasiswa Program Pengenalan Lapangan Persekolahan (PLP), pendampingan guru pamong, serta uji coba perangkat ajar inovatif hasil riset dosen.',
                ],
                'subheading' => 'Sinergi Kampus dan Sekolah',
                'subheading_paragraph' => 'Guru pamong dari sekolah mitra juga mendapatkan akses penuh terhadap program pelatihan asesmen formatif digital yang diselenggarakan setiap semester.',
                'quote' => null,
                'closing' => 'Kemitraan berkelanjutan ini diharapkan memperkuat jembatan antara teori pedagogi di kampus dan praktik nyata di kelas.',
            ],
            [
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'category' => 'Pengumuman',
                'published_at' => '01 Des 2026',
                'published_at_full' => '1 Desember 2026',
                'author' => 'Biro Administrasi Akademik',
                'read_time' => '2 menit baca',
                'excerpt' => 'Mahasiswa aktif program S1 dan S2 wajib melakukan bimbingan akademik sebelum masa pengisian KRS dimulai.',
                'thumbnail' => asset('images/fasilitas-2.jpg'),
                'caption' => 'Pengumuman jadwal pengisian Kartu Rencana Studi (KRS) Semester Genap.',
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'bg_class' => 'bg-accent-container',
                'lead' => 'Diberitahukan kepada seluruh mahasiswa aktif jenjang Sarjana (S1) dan Magister (S2) bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 akan dilaksanakan pada 11–22 Januari 2027.',
                'paragraphs' => [
                    'Sebelum melakukan pengisian KRS, mahasiswa diwajibkan berkonsultasi dengan Dosen Pembimbing Akademik (DPA) masing-masing untuk menentukan beban studi dan mata kuliah pilihan.',
                ],
                'subheading' => 'Ketentuan Penting',
                'subheading_paragraph' => 'Perubahan atau pembatalan mata kuliah hanya dapat dilakukan selama masa revisi KRS pada minggu pertama perkuliahan.',
                'quote' => null,
                'closing' => 'Pastikan seluruh persyaratan administrasi semester berjalan telah diselesaikan sebelum periode pengisian dimulai.',
            ],
            [
                'title' => 'Hibah Penulisan Modul Ajar Terbuka bagi Dosen',
                'slug' => 'hibah-penulisan-modul-ajar-terbuka-bagi-dosen',
                'category' => 'Pengumuman',
                'published_at' => '25 Nov 2026',
                'published_at_full' => '25 November 2026',
                'author' => 'Lembaga Pengembangan Pembelajaran',
                'read_time' => '3 menit baca',
                'excerpt' => 'Lembaga Pengembangan Pembelajaran membuka pengajuan proposal penyusunan modul ajar digital untuk repositori kampus.',
                'thumbnail' => asset('images/fasilitas-1.jpg'),
                'caption' => 'Program hibah penulisan modul ajar terbuka untuk mendukung repositori digital kampus.',
                'badge_class' => 'bg-accent-container text-on-accent-container',
                'bg_class' => 'bg-accent-container',
                'lead' => 'Lembaga Pengembangan Pembelajaran (LPP) mengundang seluruh dosen tetap Universitas Pendidikan Sarabakawa untuk mengajukan proposal Hibah Penulisan Modul Ajar Terbuka Tahun 2027.',
                'paragraphs' => [
                    'Program ini bertujuan memperkaya koleksi perangkat ajar berkualitas tinggi pada repositori kampus yang mencakup RPS, modul praktikum, silabus, dan bahan ajar interaktif.',
                ],
                'subheading' => 'Batas Pengajuan Proposal',
                'subheading_paragraph' => 'Proposal dan draf kerangka modul dapat dikirimkan paling lambat 15 Januari 2027 melalui sekretariat LPP.',
                'quote' => null,
                'closing' => 'Setiap modul yang lolos seleksi akan memperoleh pendanaan penyusunan serta pendampingan tata letak digital.',
            ],
            [
                'title' => 'Tim Riset Pendidikan Sarabakawa Raih Hibah Penelitian Terapan',
                'slug' => 'tim-riset-pendidikan-sarabakawa-raih-hibah-penelitian-terapan',
                'category' => 'Berita',
                'published_at' => '19 Nov 2026',
                'published_at_full' => '19 November 2026',
                'author' => 'LPPM Sarabakawa',
                'read_time' => '3 menit baca',
                'excerpt' => 'Inovasi media pembelajaran berbasis simulasi interaktif untuk sekolah pelosok sukses mendapatkan pendanaan riset.',
                'thumbnail' => asset('images/fasilitas-3.jpg'),
                'caption' => 'Tim peneliti pendidikan Universitas Pendidikan Sarabakawa mempresentasikan purwarupa media pembelajaran.',
                'badge_class' => 'bg-primary-container text-on-primary-container',
                'bg_class' => 'bg-primary-container',
                'lead' => 'Tim peneliti lintas program studi Universitas Pendidikan Sarabakawa berhasil meraih hibah penelitian terapan atas pengembangan media pembelajaran berbasis simulasi interaktif untuk sekolah di wilayah terpencil.',
                'paragraphs' => [
                    'Purwarupa media ajar ini dirancang agar tetap berjalan optimal pada perangkat spesifikasi rendah tanpa ketergantungan koneksi internet berkecepatan tinggi.',
                ],
                'subheading' => null,
                'subheading_paragraph' => null,
                'quote' => null,
                'closing' => 'Hasil penelitian ini akan diujicobakan bersama sekolah mitra pada semester mendatang dan perangkat ajarnya akan dibagikan melalui repositori kampus.',
            ],
        ];
    }
}
