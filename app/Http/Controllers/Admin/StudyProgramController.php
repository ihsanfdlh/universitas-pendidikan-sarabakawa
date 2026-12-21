<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesUniqueSlug;
use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $studyPrograms = StudyProgram::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'search'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('study-programs', config('filesystems.media_disk', 'public'));
        }

        StudyProgram::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(StudyProgram::class, $validated['name']),
            'degree' => $validated['degree'],
            'faculty' => $validated['faculty'] ?? null,
            'accreditation' => $validated['accreditation'] ?? null,
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $studyProgram->image;
        if ($request->hasFile('image')) {
            $this->deleteStoredFile($studyProgram->image);
            $imagePath = $request->file('image')->store('study-programs', config('filesystems.media_disk', 'public'));
        }

        $studyProgram->update([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(StudyProgram::class, $validated['name'], $studyProgram->id),
            'degree' => $validated['degree'],
            'faculty' => $validated['faculty'] ?? null,
            'accreditation' => $validated['accreditation'] ?? null,
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteStoredFile($studyProgram->image);
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function deleteStoredFile(?string $path): void
    {
        $disk = config('filesystems.media_disk', 'public');
        if ($path && ! str_starts_with($path, 'images/') && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
