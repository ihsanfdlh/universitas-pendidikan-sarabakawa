<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesUniqueSlug;
use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeachingMaterialController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        $materials = TeachingMaterial::query()
            ->with('studyProgram')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('lecturer_name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($category, ['RPS', 'Modul', 'Silabus', 'Bahan Ajar'], true),
                fn ($query) => $query->where('category', $category)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.teaching-materials.index', compact('materials', 'search', 'category'));
    }

    public function create(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        return view('admin.teaching-materials.create', compact('studyPrograms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'category' => ['required', 'in:RPS,Modul,Silabus,Bahan Ajar'],
            'lecturer_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:10240'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('file');
        $filePath = $file->store('materials', config('filesystems.media_disk', 'public'));
        $fileType = strtoupper($file->getClientOriginalExtension() ?: 'FILE');
        $fileSize = $this->formatBytes($file->getSize());

        TeachingMaterial::create([
            'user_id' => $request->user()->id,
            'study_program_id' => $validated['study_program_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug(TeachingMaterial::class, $validated['title']),
            'category' => $validated['category'],
            'lecturer_name' => $validated['lecturer_name'],
            'description' => $validated['description'],
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'download_count' => 0,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil ditambahkan.');
    }

    public function edit(TeachingMaterial $teachingMaterial): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        return view('admin.teaching-materials.edit', compact('teachingMaterial', 'studyPrograms'));
    }

    public function update(Request $request, TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'category' => ['required', 'in:RPS,Modul,Silabus,Bahan Ajar'],
            'lecturer_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:10240'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $filePath = $teachingMaterial->file_path;
        $fileType = $teachingMaterial->file_type;
        $fileSize = $teachingMaterial->file_size;

        if ($request->hasFile('file')) {
            $disk = config('filesystems.media_disk', 'public');
            if ($teachingMaterial->file_path && Storage::disk($disk)->exists($teachingMaterial->file_path)) {
                Storage::disk($disk)->delete($teachingMaterial->file_path);
            }

            $file = $request->file('file');
            $filePath = $file->store('materials', $disk);
            $fileType = strtoupper($file->getClientOriginalExtension() ?: 'FILE');
            $fileSize = $this->formatBytes($file->getSize());
        }

        $teachingMaterial->update([
            'study_program_id' => $validated['study_program_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug(TeachingMaterial::class, $validated['title'], $teachingMaterial->id),
            'category' => $validated['category'],
            'lecturer_name' => $validated['lecturer_name'],
            'description' => $validated['description'],
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil diperbarui.');
    }

    public function destroy(TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $disk = config('filesystems.media_disk', 'public');
        if ($teachingMaterial->file_path && Storage::disk($disk)->exists($teachingMaterial->file_path)) {
            Storage::disk($disk)->delete($teachingMaterial->file_path);
        }

        $teachingMaterial->delete();

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil dihapus.');
    }

    private function formatBytes(int|false $bytes): string
    {
        if (! $bytes || $bytes <= 0) {
            return '0 KB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        return max(1, (int) round($bytes / 1024)) . ' KB';
    }
}
