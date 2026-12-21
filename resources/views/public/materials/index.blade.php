@extends('layouts.app')

@section('title', 'Repositori Perangkat Ajar — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- 1. Header Halaman & Breadcrumb --}}
    <section class="bg-deep-navy text-on-deep-navy py-xl md:py-2xl border-b border-surface/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs flex-wrap font-label text-label-sm text-primary-container">
                <a href="{{ route('home') }}" class="hover:text-accent-gold transition-colors duration-150">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-accent-gold" aria-current="page">Perangkat Ajar</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md">
                <div class="max-w-2xl flex flex-col gap-sm">
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-deep-navy text-balance">
                        Repositori Perangkat Ajar
                    </h1>
                    <p class="font-body text-body-lg text-primary-container text-pretty">
                        Temukan dan unduh RPS, modul ajar, silabus, serta bahan ajar terkurasi yang disusun oleh dosen Universitas Pendidikan Sarabakawa.
                    </p>
                </div>

                <div class="inline-flex items-center gap-sm px-md py-sm rounded bg-surface/10 border border-surface/15 self-start md:self-auto shrink-0">
                    <span class="material-symbols-outlined text-accent-gold text-title-lg" aria-hidden="true">folder_open</span>
                    <span class="font-label text-label-lg text-on-deep-navy tabular-nums">
                        {{ $totalAll }} Dokumen Tersedia
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Bar Pencarian & Filter --}}
    <section aria-label="Pencarian dan Filter Perangkat Ajar" class="py-lg bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <form
                method="GET"
                action="{{ route('teaching-materials.index') }}"
                class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-md md:p-lg grid grid-cols-1 md:grid-cols-12 gap-md items-end"
            >
                {{-- Input Pencarian --}}
                <div class="md:col-span-5 flex flex-col gap-xs min-w-0">
                    <label for="search-input" class="font-label text-label-sm text-on-surface">Kata Kunci</label>
                    <div class="relative min-w-0">
                        <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="search-input"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            placeholder="Cari judul atau mata kuliah..."
                            class="w-full min-w-0 pl-2xl pr-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:outline-none focus:border-academic-blue focus:ring-2 focus:ring-academic-blue/20"
                        >
                    </div>
                </div>

                {{-- Dropdown Program Studi --}}
                <div class="md:col-span-3 flex flex-col gap-xs min-w-0">
                    <label for="prodi-filter" class="font-label text-label-sm text-on-surface">Program Studi</label>
                    <select
                        id="prodi-filter"
                        name="prodi"
                        class="w-full min-w-0 px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue focus:ring-2 focus:ring-academic-blue/20"
                    >
                        <option value="Semua" @selected($selectedProdi === 'Semua')>Semua Program Studi</option>
                        @foreach ($studyPrograms as $prodi)
                            <option value="{{ $prodi }}" @selected($selectedProdi === $prodi)>{{ $prodi }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dropdown Kategori --}}
                <div class="md:col-span-2 flex flex-col gap-xs min-w-0">
                    <label for="category-filter" class="font-label text-label-sm text-on-surface">Kategori</label>
                    <select
                        id="category-filter"
                        name="kategori"
                        class="w-full min-w-0 px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue focus:ring-2 focus:ring-academic-blue/20"
                    >
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Cari --}}
                <div class="md:col-span-2 min-w-0">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-xs px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Cari</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- 3. Daftar Perangkat Ajar --}}
    <section aria-label="Daftar Perangkat Ajar" class="pb-2xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
                <p class="font-body text-body-md text-on-surface-muted tabular-nums">
                    Menampilkan {{ $materials->count() }} dari {{ $materials->total() }} perangkat ajar
                </p>

                <div class="flex items-center gap-md">
                    @if ($search !== '' || $selectedProdi !== 'Semua' || $selectedCategory !== 'Semua')
                        <a
                            href="{{ route('teaching-materials.index') }}"
                            class="inline-flex items-center gap-xs font-label text-label-sm text-academic-blue hover:text-deep-navy transition-colors duration-150"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                            <span>Reset Filter</span>
                        </a>
                    @endif
                    <span class="font-label text-label-sm text-on-surface-muted">Diurutkan: Terbaru</span>
                </div>
            </div>

            @if ($materials->isEmpty())
                {{-- Empty State --}}
                <div class="bg-surface rounded-lg border border-outline-subtle p-2xl text-center flex flex-col items-center gap-md">
                    <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-deep-navy">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-xs max-w-md">
                        <h2 class="font-title text-title-lg text-on-surface">Perangkat ajar tidak ditemukan</h2>
                        <p class="font-body text-body-md text-on-surface-muted">
                            Coba ubah kata kunci pencarian atau pilih filter Program Studi dan Kategori lain.
                        </p>
                    </div>
                    <a
                        href="{{ route('teaching-materials.index') }}"
                        class="inline-flex items-center gap-xs px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150"
                    >
                        <span>Reset Filter</span>
                    </a>
                </div>
            @else
                {{-- Grid Kartu Perangkat Ajar --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
                    @foreach ($materials as $material)
                        <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex flex-col justify-between gap-lg hover:shadow-md transition-shadow duration-150">
                            <div class="flex flex-col gap-sm">
                                <div class="flex items-center justify-between gap-sm">
                                    <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                                        {{ $material->category }}
                                    </span>
                                    <span class="font-label text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $material->file_type }} &bull; {{ $material->file_size }}
                                    </span>
                                </div>

                                <header class="flex flex-col gap-xs pt-xs">
                                    <h2 class="font-title text-title-lg text-on-surface text-balance">
                                        <a
                                            href="{{ route('teaching-materials.show', $material->slug) }}"
                                            class="hover:text-academic-blue transition-colors duration-150"
                                        >
                                            {{ $material->title }}
                                        </a>
                                    </h2>
                                    <p class="font-body text-body-sm text-academic-blue">
                                        {{ $material->studyProgram?->name ?? 'Lintas Program Studi' }}
                                    </p>
                                </header>

                                <div class="flex items-center gap-xs text-on-surface-muted pt-xs">
                                    <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
                                    <span class="font-body text-body-sm">{{ $material->lecturer_name }}</span>
                                </div>
                            </div>

                            <footer class="pt-md border-t border-outline-subtle flex items-center justify-between gap-sm flex-wrap">
                                <div class="inline-flex items-center gap-xs text-on-surface-muted tabular-nums">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                    <span class="font-label text-label-sm">
                                        {{ number_format($material->download_count, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-sm">
                                    <a
                                        href="{{ route('teaching-materials.show', $material->slug) }}"
                                        class="inline-flex items-center justify-center px-md py-sm rounded bg-surface text-deep-navy border border-academic-blue font-label text-label-lg hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-academic-blue transition-colors duration-150"
                                    >
                                        <span>Detail</span>
                                    </a>
                                    <a
                                        href="{{ route('teaching-materials.download', $material->slug) }}"
                                        class="inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150"
                                    >
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            </footer>
                        </article>
                    @endforeach
                </div>

                {{-- 4. Paginasi --}}
                @if ($materials->hasPages())
                    <nav aria-label="Paginasi" class="pt-md flex flex-col sm:flex-row items-center justify-between gap-md">
                        <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                            Halaman {{ $materials->currentPage() }} dari {{ $materials->lastPage() }}
                        </span>

                        <div class="flex flex-wrap items-center justify-center gap-xs">
                            @if ($materials->onFirstPage())
                                <span
                                    aria-disabled="true"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface-subtle text-on-surface-muted border border-outline-subtle font-label text-label-lg opacity-60 cursor-not-allowed"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                                    <span>Sebelumnya</span>
                                </span>
                            @else
                                <a
                                    href="{{ $materials->previousPageUrl() }}"
                                    rel="prev"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface text-deep-navy border border-outline-subtle hover:bg-primary-container font-label text-label-lg transition-colors duration-150"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                                    <span>Sebelumnya</span>
                                </a>
                            @endif

                            @foreach ($materials->getUrlRange(1, $materials->lastPage()) as $page => $url)
                                @if ($page === $materials->currentPage())
                                    <span
                                        aria-current="page"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-deep-navy text-on-deep-navy font-label text-label-lg tabular-nums"
                                    >
                                        {{ $page }}
                                    </span>
                                @else
                                    <a
                                        href="{{ $url }}"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-surface text-on-surface border border-outline-subtle hover:bg-primary-container font-label text-label-lg tabular-nums transition-colors duration-150"
                                    >
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($materials->hasMorePages())
                                <a
                                    href="{{ $materials->nextPageUrl() }}"
                                    rel="next"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface text-deep-navy border border-outline-subtle hover:bg-primary-container font-label text-label-lg transition-colors duration-150"
                                >
                                    <span>Berikutnya</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                                </a>
                            @else
                                <span
                                    aria-disabled="true"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface-subtle text-on-surface-muted border border-outline-subtle font-label text-label-lg opacity-60 cursor-not-allowed"
                                >
                                    <span>Berikutnya</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                                </span>
                            @endif
                        </div>
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
