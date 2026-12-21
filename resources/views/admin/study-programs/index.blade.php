@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Admin Sarabakawa')
@section('page_title', 'Kelola Program Studi')
@section('page_subtitle', 'Tambah, perbarui, dan kelola daftar program studi universitas')

@section('header_action')
    <a
        href="{{ route('admin.study-programs.create') }}"
        class="inline-flex items-center justify-center gap-xs px-md md:px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150 shrink-0"
    >
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span class="hidden sm:inline">Tambah Prodi</span>
        <span class="sm:hidden">Tambah</span>
    </a>
@endsection

@section('content')
    <section aria-label="Pencarian Data" class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-md">
        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
            <div class="flex flex-col sm:flex-row gap-sm flex-1">
                <div class="relative flex-1 sm:max-w-sm">
                    <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input name="q" type="search" value="{{ $search }}" placeholder="Cari nama program studi..." class="w-full pl-2xl pr-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
                </div>
                <button type="submit" class="inline-flex items-center justify-center px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Cari</button>
            </div>
            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">Total {{ $studyPrograms->total() }} program studi</span>
        </form>
    </section>

    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-background-light border-b border-outline-subtle">
                        <th class="px-lg py-md font-label text-label-sm text-on-surface-muted">Program Studi</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Jenjang</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Fakultas</th>
                        <th class="px-md py-md font-label text-label-sm text-on-surface-muted">Akreditasi</th>
                        <th class="px-lg py-md font-label text-label-sm text-on-surface-muted text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-subtle font-body text-body-sm">
                    @forelse ($studyPrograms as $prodi)
                        <tr>
                            <td class="px-lg py-md font-title text-title-md text-on-surface">{{ $prodi->name }}</td>
                            <td class="px-md py-md">
                                <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $prodi->degreeBadgeClass() }}">{{ $prodi->degree }}</span>
                            </td>
                            <td class="px-md py-md text-on-surface-muted">{{ $prodi->faculty ?? '-' }}</td>
                            <td class="px-md py-md text-on-surface-muted">{{ $prodi->accreditation ?? '-' }}</td>
                            <td class="px-lg py-md text-right">
                                <div class="inline-flex items-center gap-xs">
                                    <a href="{{ route('admin.study-programs.edit', $prodi) }}" class="px-sm py-xs rounded bg-surface text-academic-blue border border-outline-subtle hover:bg-primary-container font-label text-label-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.study-programs.destroy', $prodi) }}" onsubmit="return confirm('Hapus program studi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-sm py-xs rounded bg-surface text-error border border-outline-subtle hover:bg-error hover:text-on-error font-label text-label-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-lg py-xl text-center text-on-surface-muted">Belum ada data program studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($studyPrograms->hasPages())
            <div class="p-md border-t border-outline-subtle">{{ $studyPrograms->links() }}</div>
        @endif
    </section>
@endsection
