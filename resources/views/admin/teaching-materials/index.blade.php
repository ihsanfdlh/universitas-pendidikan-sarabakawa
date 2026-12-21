@extends('layouts.admin')

@section('title', 'Kelola Perangkat Ajar — Admin Sarabakawa')
@section('page_title', 'Kelola Perangkat Ajar')
@section('page_subtitle', 'Tambah, perbarui, dan publikasikan dokumen RPS, modul, serta bahan ajar')

@section('header_action')
    <a
        href="{{ route('admin.teaching-materials.create') }}"
        class="inline-flex items-center justify-center gap-xs px-md md:px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150 shrink-0"
    >
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span class="hidden sm:inline">Tambah Perangkat Ajar</span>
        <span class="sm:hidden">Tambah</span>
    </a>
@endsection

@section('content')
    <section aria-label="Pencarian Data" class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-md">
        <form method="GET" action="{{ route('admin.teaching-materials.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-md">
            <div class="flex flex-col sm:flex-row gap-sm flex-1">
                <div class="relative flex-1 sm:max-w-sm">
                    <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari judul atau dosen..."
                        class="w-full pl-2xl pr-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue"
                    >
                </div>
                <select
                    name="category"
                    class="px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue"
                >
                    <option value="">Semua Kategori</option>
                    @foreach (['RPS', 'Modul', 'Silabus', 'Bahan Ajar'] as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150"
                >
                    Filter
                </button>
            </div>
            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                Total {{ $materials->total() }} dokumen
            </span>
        </form>
    </section>

    <section aria-label="Tabel Perangkat Ajar" class="bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-background-light border-b border-outline-subtle">
                        <th class="px-lg py-md font-label text-label-sm text-on-surface-muted">Judul</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Prodi</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Kategori</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">File</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted text-right">Unduhan</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Status</th>
                        <th class="px-lg py-md font-label text-label-sm text-on-surface-muted text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-subtle font-body text-body-sm">
                    @forelse ($materials as $material)
                        <tr>
                            <td class="px-lg py-md">
                                <p class="font-title text-title-md text-on-surface">{{ $material->title }}</p>
                                <p class="text-body-sm text-on-surface-muted">{{ $material->lecturer_name }}</p>
                            </td>
                            <td class="px-md py-md text-on-surface-muted">{{ $material->studyProgram?->name ?? 'Umum' }}</td>
                            <td class="px-md py-md">
                                <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                                    {{ $material->category }}
                                </span>
                            </td>
                            <td class="px-md py-md tabular-nums text-on-surface-muted">{{ $material->file_type }} &bull; {{ $material->file_size }}</td>
                            <td class="px-md py-md text-right tabular-nums text-on-surface">{{ number_format($material->download_count, 0, ',', '.') }}</td>
                            <td class="px-md py-md">
                                <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->is_published ? 'bg-success text-on-success' : 'bg-surface-subtle text-on-surface-muted' }}">
                                    {{ $material->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-lg py-md text-right">
                                <div class="inline-flex items-center gap-xs">
                                    <a
                                        href="{{ route('admin.teaching-materials.edit', $material) }}"
                                        class="px-sm py-xs rounded bg-surface text-academic-blue border border-outline-subtle hover:bg-primary-container font-label text-label-sm transition-colors duration-150"
                                    >
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.teaching-materials.destroy', $material) }}" onsubmit="return confirm('Hapus perangkat ajar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-sm py-xs rounded bg-surface text-error border border-outline-subtle hover:bg-error hover:text-on-error font-label text-label-sm transition-colors duration-150"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-lg py-xl text-center text-on-surface-muted">Belum ada perangkat ajar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($materials->hasPages())
            <div class="p-md border-t border-outline-subtle">
                {{ $materials->links() }}
            </div>
        @endif
    </section>
@endsection
