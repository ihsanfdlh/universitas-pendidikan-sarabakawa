<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicController extends Controller
{
    public function home(): View
    {
        $rector = [
            'name' => 'Dr. Ihsan Fadhilah, M.Pd.',
            'title' => 'Rektor Universitas Pendidikan Sarabakawa',
            'headline' => 'Pendidikan Berkualitas Dimulai dari Pendidik yang Berdaya',
            'quote' => 'Di Universitas Pendidikan Sarabakawa, kami percaya bahwa transformasi ruang kelas berawal dari kesiapan guru dan dosen. Melalui kurikulum berbasis riset dan keterbukaan perangkat ajar digital, kami berkomitmen melahirkan pendidik yang adaptif, berintegritas, dan menginspirasi generasi penerus bangsa.',
            'image' => asset('images/rektor.jpg'),
        ];

        $vision = 'Menjadi universitas pendidikan unggul di tingkat nasional yang memelopori inovasi pedagogi, riset terapan, dan pengembangan sumber belajar digital berkelanjutan pada tahun 2035.';

        $missions = [
            'Menyelenggarakan pendidikan tinggi keguruan dan ilmu pendidikan yang adaptif terhadap perkembangan teknologi pembelajaran.',
            'Mengembangkan riset pedagogi dan mempublikasikan perangkat ajar terbuka yang dapat diakses luas oleh komunitas pendidik.',
            'Membangun kemitraan strategis dengan sekolah mitra dan pemerintah daerah untuk peningkatan mutu tenaga pendidik.',
            'Menanamkan etika profesi, kepemimpinan akademik, dan kepekaan sosial pada setiap lulusan calon pendidik.',
        ];

        $studyPrograms = StudyProgram::query()
            ->orderBy('id')
            ->take(3)
            ->get();

        $teachingMaterials = TeachingMaterial::query()
            ->with('studyProgram')
            ->where('is_published', true)
            ->latest()
            ->take(4)
            ->get();

        $posts = Post::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->take(3)
            ->get();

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
        $studyPrograms = StudyProgram::query()
            ->orderBy('id')
            ->paginate(6);

        return view('public.programs', compact('studyPrograms'));
    }

    public function facilities(): View
    {
        $facilities = Facility::query()
            ->orderBy('id')
            ->paginate(6);

        return view('public.facilities', compact('facilities'));
    }

    public function posts(Request $request): View
    {
        $selectedCategory = (string) $request->query('kategori', 'Semua');
        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('user')
            ->where('is_published', true)
            ->when($selectedCategory !== 'Semua', function ($query) use ($selectedCategory): void {
                $type = mb_strtolower($selectedCategory) === 'pengumuman' ? 'pengumuman' : 'berita';
                $query->where('type', $type);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = ['Semua', 'Berita', 'Pengumuman'];
        $totalAll = Post::query()->where('is_published', true)->count();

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
        $post = Post::query()
            ->with('user')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.posts.show', compact('post', 'relatedPosts'));
    }

    public function teachingMaterials(Request $request): View
    {
        return $this->materials($request);
    }

    public function materials(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedProdi = (string) $request->query('prodi', 'Semua');
        $selectedCategory = (string) $request->query('kategori', 'Semua');

        $materials = TeachingMaterial::query()
            ->with('studyProgram')
            ->where('is_published', true)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('lecturer_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('studyProgram', function ($prodiQuery) use ($search): void {
                            $prodiQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($selectedProdi !== 'Semua', function ($query) use ($selectedProdi): void {
                $query->whereHas('studyProgram', function ($prodiQuery) use ($selectedProdi): void {
                    $prodiQuery->where('name', $selectedProdi);
                });
            })
            ->when($selectedCategory !== 'Semua', function ($query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->pluck('name');

        $categories = ['Semua', 'RPS', 'Modul', 'Silabus', 'Bahan Ajar'];
        $totalAll = TeachingMaterial::query()->where('is_published', true)->count();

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
        $material = TeachingMaterial::query()
            ->with('studyProgram')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedMaterials = TeachingMaterial::query()
            ->with('studyProgram')
            ->where('is_published', true)
            ->where('id', '!=', $material->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.materials.show', compact('material', 'relatedMaterials'));
    }

    public function downloadTeachingMaterial(string $slug): StreamedResponse
    {
        $material = TeachingMaterial::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $material->increment('download_count');

        $disk = config('filesystems.media_disk', 'public');
        $extension = pathinfo($material->file_path, PATHINFO_EXTENSION) ?: strtolower($material->file_type);
        $downloadName = $material->slug . '.' . $extension;

        if ($disk !== 'public') {
            $baseUrl = config("filesystems.disks.{$disk}.url");
            $publicUrl = $baseUrl
                ? rtrim($baseUrl, '/') . '/' . ltrim($material->file_path, '/')
                : Storage::disk($disk)->url($material->file_path);

            return redirect()->away($publicUrl . '?download=' . urlencode($downloadName));
        }

        if (! Storage::disk($disk)->exists($material->file_path)) {
            abort(404, 'File perangkat ajar tidak ditemukan.');
        }

        return Storage::disk($disk)->download($material->file_path, $downloadName);
    }
}
