@extends('layouts.app')

@section('title', 'Berita & Pengumuman — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- 1. Header Halaman & Breadcrumb --}}
    <section class="bg-deep-navy text-on-deep-navy py-xl md:py-2xl border-b border-surface/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs flex-wrap font-label text-label-sm text-primary-container">
                <a href="{{ route('home') }}" class="hover:text-accent-gold transition-colors duration-150">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-accent-gold" aria-current="page">Berita &amp; Pengumuman</span>
            </nav>

            <div class="max-w-2xl flex flex-col gap-sm">
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-deep-navy text-balance">
                    Berita &amp; Pengumuman
                </h1>
                <p class="font-body text-body-lg text-primary-container text-pretty">
                    Ikuti kabar terbaru kegiatan akademik, riset dosen, kerja sama sekolah mitra, serta pengumuman resmi Universitas Pendidikan Sarabakawa.
                </p>
            </div>
        </div>
    </section>

    {{-- 2. Filter Tab & Kolom Pencarian --}}
    <section aria-label="Filter dan Pencarian Berita" class="py-lg bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-md md:p-lg flex flex-col md:flex-row md:items-center justify-between gap-md">
                {{-- Filter Tab --}}
                <div role="tablist" aria-label="Kategori Artikel" class="flex flex-wrap items-center gap-sm">
                    @foreach ($categories as $category)
                        @php
                            $isActive = $selectedCategory === $category;
                            $tabUrl = route('posts.index', array_filter([
                                'kategori' => $category === 'Semua' ? null : $category,
                                'q' => $search !== '' ? $search : null,
                            ]));
                        @endphp
                        <a
                            href="{{ $tabUrl }}"
                            role="tab"
                            aria-selected="{{ $isActive ? 'true' : 'false' }}"
                            class="px-lg py-sm rounded-full font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-deep-navy text-on-deep-navy' : 'bg-background-light text-on-surface-muted border border-outline-subtle hover:bg-primary-container hover:text-deep-navy' }}"
                        >
                            {{ $category }}
                        </a>
                    @endforeach
                </div>

                {{-- Kolom Pencarian --}}
                <form method="GET" action="{{ route('posts.index') }}" class="w-full md:w-80 flex items-center gap-xs min-w-0">
                    @if ($selectedCategory !== 'Semua')
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <div class="relative flex-1 min-w-0">
                        <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="news-search-input"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            aria-label="Cari berita atau pengumuman"
                            placeholder="Cari judul artikel..."
                            class="w-full min-w-0 pl-2xl pr-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:outline-none focus:border-academic-blue focus:ring-2 focus:ring-academic-blue/20"
                        >
                    </div>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-md py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150 shrink-0"
                    >
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 3. Grid Kartu Artikel --}}
    <section aria-label="Daftar Artikel" class="pb-2xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
                <p class="font-body text-body-md text-on-surface-muted tabular-nums">
                    Menampilkan {{ $posts->count() }} dari {{ $posts->total() }} artikel
                </p>
                @if ($search !== '' || $selectedCategory !== 'Semua')
                    <a
                        href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-xs font-label text-label-sm text-academic-blue hover:text-deep-navy transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>

            @if ($posts->isEmpty())
                <div class="bg-surface rounded-lg border border-outline-subtle p-2xl text-center flex flex-col items-center gap-md">
                    <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-deep-navy">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">newspaper</span>
                    </div>
                    <div class="flex flex-col gap-xs max-w-md">
                        <h2 class="font-title text-title-lg text-on-surface">Artikel tidak ditemukan</h2>
                        <p class="font-body text-body-md text-on-surface-muted">
                            Coba ubah kata kunci pencarian atau pilih kategori lain.
                        </p>
                    </div>
                    <a
                        href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-xs px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150"
                    >
                        <span>Lihat Semua Artikel</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
                    @foreach ($posts as $post)
                        <a
                            href="{{ route('posts.show', $post->slug) }}"
                            class="group bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-150"
                        >
                            <div class="w-full aspect-video overflow-hidden {{ $post->bgClass() }}">
                                <img
                                    src="{{ $post->thumbnailUrl() }}"
                                    alt="{{ $post->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                >
                            </div>
                            <div class="p-lg flex flex-col gap-sm flex-1 justify-between">
                                <div class="flex flex-col gap-sm">
                                    <div class="flex items-center justify-between gap-sm">
                                        <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $post->badgeClass() }}">
                                            {{ $post->typeLabel() }}
                                        </span>
                                        <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                                            {{ ($post->published_at ?? $post->created_at)?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h2 class="font-title text-title-lg text-on-surface group-hover:text-academic-blue transition-colors duration-150 text-balance">
                                        {{ $post->title }}
                                    </h2>
                                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>

                                <span class="pt-sm inline-flex items-center gap-xs font-label text-label-lg text-academic-blue">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Paginasi --}}
                @if ($posts->hasPages())
                    <nav aria-label="Paginasi" class="pt-lg flex flex-col sm:flex-row items-center justify-between gap-md">
                        <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                            Halaman {{ $posts->currentPage() }} dari {{ $posts->lastPage() }}
                        </span>

                        <div class="flex flex-wrap items-center justify-center gap-xs">
                            @if ($posts->onFirstPage())
                                <span
                                    aria-disabled="true"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface-subtle text-on-surface-muted border border-outline-subtle font-label text-label-lg opacity-60 cursor-not-allowed"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                                    <span>Sebelumnya</span>
                                </span>
                            @else
                                <a
                                    href="{{ $posts->previousPageUrl() }}"
                                    rel="prev"
                                    class="inline-flex items-center gap-xs px-md py-sm rounded bg-surface text-deep-navy border border-outline-subtle hover:bg-primary-container font-label text-label-lg transition-colors duration-150"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                                    <span>Sebelumnya</span>
                                </a>
                            @endif

                            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                @if ($page === $posts->currentPage())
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

                            @if ($posts->hasMorePages())
                                <a
                                    href="{{ $posts->nextPageUrl() }}"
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
