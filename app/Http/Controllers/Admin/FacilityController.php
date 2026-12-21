<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesUniqueSlug;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('facilities', config('filesystems.media_disk', 'public'));
        }

        Facility::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(Facility::class, $validated['name']),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $facility->image;
        if ($request->hasFile('image')) {
            $this->deleteStoredFile($facility->image);
            $imagePath = $request->file('image')->store('facilities', config('filesystems.media_disk', 'public'));
        }

        $facility->update([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(Facility::class, $validated['name'], $facility->id),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredFile($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function deleteStoredFile(?string $path): void
    {
        $disk = config('filesystems.media_disk', 'public');
        if ($path && ! str_starts_with($path, 'images/') && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
