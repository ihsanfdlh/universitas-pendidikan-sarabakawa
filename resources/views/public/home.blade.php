@extends('layouts.app')

@section('title', 'Beranda — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- 1. Hero Section --}}
    <section id="beranda" class="relative bg-deep-navy text-on-deep-navy overflow-hidden">
        <div class="absolute inset-0">
            <img
                src="{{ asset('images/hero.jpg') }}"
                alt="Kampus Universitas Pendidikan Sarabakawa"
                class="w-full h-full object-cover object-center opacity-35"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-deep-navy via-deep-navy/90 to-academic-blue/75"></div>
        </div>

        <div class="relative max-w-[1240px] mx-auto px-md md:px-lg py-2xl md:py-3xl">
            <div class="max-w-2xl flex flex-col gap-lg">
                <div class="inline-flex items-center gap-xs self-start px-md py-xs rounded-full bg-surface/10 border border-surface/20">
                    <span class="w-2 h-2 rounded-full bg-accent-gold shrink-0" aria-hidden="true"></span>
                    <span class="font-label text-label-sm text-on-deep-navy">Pusat Inovasi Keguruan &amp; Pendidikan Nasional</span>
                </div>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-deep-navy text-balance">
                    Mencetak Tenaga Pendidik Unggul &amp; Inovasi Pembelajaran Masa Depan
                </h1>

                <p class="font-body text-body-md md:text-body-lg text-primary-container text-pretty">
                    Universitas Pendidikan Sarabakawa memadukan riset pedagogi mutakhir, praktik pengajaran terstandar, dan repositori perangkat ajar terbuka bagi pendidik di seluruh Indonesia.
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-md pt-xs">
                    <a
                        href="{{ route('teaching-materials.index') }}"
                        class="inline-flex items-center justify-center gap-xs px-lg py-md rounded bg-accent-gold text-on-accent-gold font-label text-label-lg hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surface transition-opacity duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">library_books</span>
                        <span>Jelajahi Perangkat Ajar</span>
                    </a>

                    <a
                        href="{{ route('study-programs.index') }}"
                        class="inline-flex items-center justify-center gap-xs px-lg py-md rounded bg-surface/10 border border-surface/30 text-on-deep-navy font-label text-label-lg hover:bg-surface/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150"
                    >
                        <span>Program Studi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Rektor --}}
    <section id="sambutan" class="py-section-y-mobile md:py-section-y bg-surface border-b border-outline-subtle">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
                {{-- Foto Rektor --}}
                <div class="lg:col-span-4 flex flex-col items-center lg:items-start">
                    <div class="w-full max-w-[320px] rounded-lg overflow-hidden border border-outline-subtle shadow-sm bg-background-light">
                        <img
                            src="{{ $rector['image'] }}"
                            alt="{{ $rector['name'] }}"
                            class="w-full aspect-[4/5] object-cover object-top"
                        >
                    </div>
                </div>

                {{-- Kutipan Sambutan --}}
                <div class="lg:col-span-8 flex flex-col gap-md">
                    <span class="inline-flex items-center self-start px-md py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                        Sambutan Rektor
                    </span>

                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface text-balance">
                        {{ $rector['headline'] }}
                    </h2>

                    <blockquote class="font-body text-body-md md:text-body-lg text-on-surface-muted text-pretty border-l-4 border-accent-gold pl-md md:pl-lg py-xs">
                        &ldquo;{{ $rector['quote'] }}&rdquo;
                    </blockquote>

                    <div class="pt-sm flex flex-col gap-xs">
                        <p class="font-title text-title-lg text-deep-navy">{{ $rector['name'] }}</p>
                        <p class="font-body text-body-sm text-on-surface-muted">{{ $rector['title'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Visi & Misi --}}
    <section id="visi-misi" class="py-section-y-mobile md:py-section-y bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="mb-xl max-w-2xl">
                <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface mb-sm">Visi &amp; Misi Institusi</h2>
                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                    Arah strategis Universitas Pendidikan Sarabakawa dalam menyelenggarakan pendidikan tinggi keguruan yang unggul dan berdampak.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-stretch">
                {{-- Kartu Visi --}}
                <article class="lg:col-span-5 bg-deep-navy text-on-deep-navy rounded-lg p-lg md:p-xl shadow-sm flex flex-col justify-between gap-lg">
                    <div class="flex flex-col gap-md">
                        <div class="w-12 h-12 rounded bg-surface/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-accent-gold text-headline-md" aria-hidden="true">visibility</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-on-deep-navy">Visi Universitas</h3>
                        <p class="font-body text-body-md md:text-body-lg text-primary-container text-pretty">
                            {{ $vision }}
                        </p>
                    </div>
                    <div class="pt-md border-t border-surface/15 flex items-center gap-sm text-accent-gold">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">verified</span>
                        <span class="font-label text-label-sm text-primary-container">Terakreditasi Unggul &bull; Berbasis Riset Keguruan</span>
                    </div>
                </article>

                {{-- Kartu Misi --}}
                <article class="lg:col-span-7 bg-surface rounded-lg border border-outline-subtle p-lg md:p-xl shadow-sm flex flex-col gap-lg">
                    <div class="flex items-center gap-sm">
                        <div class="w-10 h-10 rounded bg-primary-container flex items-center justify-center text-deep-navy shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-on-surface">Misi Utama</h3>
                    </div>

                    <ul class="flex flex-col gap-md">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-md">
                                <span class="material-symbols-outlined text-academic-blue text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                    {{ $mission }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. Program Studi Unggulan --}}
    <section id="program-studi" class="py-section-y-mobile md:py-section-y bg-surface border-y border-outline-subtle">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
                <div class="max-w-2xl">
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface mb-sm">Program Studi Unggulan</h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        Pilihan jenjang sarjana, magister, dan profesi guru yang dirancang untuk menjawab kebutuhan sekolah modern.
                    </p>
                </div>
                <a
                    href="{{ route('study-programs.index') }}"
                    class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                >
                    <span>Lihat Semua Prodi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="bg-background-light rounded-lg border border-outline-subtle shadow-sm p-lg flex flex-col justify-between gap-md hover:shadow-md transition-shadow duration-150">
                        <div class="flex flex-col gap-md">
                            <div class="flex items-center justify-between gap-sm">
                                <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $program->degreeBadgeClass() }}">
                                    {{ $program->degreeLabel() }}
                                </span>
                                <span class="material-symbols-outlined text-headline-md {{ $program->iconClass() }}" aria-hidden="true">
                                    {{ $program->iconName() }}
                                </span>
                            </div>
                            <header class="flex flex-col gap-xs">
                                <h3 class="font-title text-title-lg text-on-surface">{{ $program->name }}</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $program->faculty }}</p>
                            </header>
                            <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                {{ $program->description }}
                            </p>
                        </div>
                        <div class="pt-sm border-t border-outline-subtle flex items-center justify-between gap-sm">
                            <span class="font-label text-label-sm text-on-surface-muted">{{ $program->accreditation }}</span>
                            <a
                                href="{{ route('study-programs.index') }}"
                                class="font-label text-label-lg text-academic-blue hover:text-deep-navy inline-flex items-center gap-xs shrink-0"
                            >
                                <span>Detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Highlight Repositori Perangkat Ajar --}}
    <section id="perangkat-ajar" class="py-section-y-mobile md:py-section-y bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
                <div class="max-w-2xl">
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface mb-sm">Repositori Perangkat Ajar Terbaru</h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        Akses dan unduh dokumen pembelajaran terkurasi karya dosen Universitas Pendidikan Sarabakawa.
                    </p>
                </div>
                <a
                    href="{{ route('teaching-materials.index') }}"
                    class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                >
                    <span>Lihat Semua Perangkat</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg items-stretch">
                @foreach ($teachingMaterials as $material)
                    <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex flex-col justify-between gap-md hover:shadow-md transition-shadow duration-150">
                        <div class="flex flex-col gap-sm">
                            <div class="flex items-center justify-between gap-sm">
                                <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                                    {{ $material->category }}
                                </span>
                                <span class="material-symbols-outlined text-on-surface-muted text-title-lg" aria-hidden="true">
                                    {{ $material->iconName() }}
                                </span>
                            </div>
                            <header class="flex flex-col gap-xs pt-xs">
                                <h3 class="font-title text-title-md text-on-surface">
                                    <a href="{{ route('teaching-materials.show', $material->slug) }}" class="hover:text-academic-blue transition-colors duration-150">
                                        {{ $material->title }}
                                    </a>
                                </h3>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $material->lecturer_name }}</p>
                            </header>
                        </div>

                        <div class="flex flex-col gap-md">
                            <div class="flex items-center justify-between text-body-sm text-on-surface-muted tabular-nums">
                                <span>{{ $material->file_size }}</span>
                                <span>{{ number_format($material->download_count, 0, ',', '.') }} unduhan</span>
                            </div>
                            <footer class="pt-sm border-t border-outline-subtle">
                                <a
                                    href="{{ route('teaching-materials.download', $material->slug) }}"
                                    class="w-full inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150"
                                >
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                    <span>Unduh</span>
                                </a>
                            </footer>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Berita & Pengumuman Terbaru --}}
    <section id="berita" class="py-section-y-mobile md:py-section-y bg-surface border-y border-outline-subtle">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
                <div class="max-w-2xl">
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface mb-sm">Berita &amp; Pengumuman Terbaru</h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        Informasi agenda akademik, pencapaian dosen, serta pengumuman resmi kampus.
                    </p>
                </div>
                <a
                    href="{{ route('posts.index') }}"
                    class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                >
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                @foreach ($posts as $post)
                    <a
                        href="{{ route('posts.show', $post->slug) }}"
                        class="group bg-background-light rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-150"
                    >
                        <div class="w-full aspect-video overflow-hidden {{ $post->bgClass() }}">
                            <img
                                src="{{ $post->thumbnailUrl() }}"
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            >
                        </div>
                        <div class="p-lg flex flex-col gap-sm flex-1">
                            <div class="flex items-center justify-between gap-sm">
                                <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $post->badgeClass() }}">
                                    {{ $post->typeLabel() }}
                                </span>
                                <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                                    {{ ($post->published_at ?? $post->created_at)?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <header>
                                <h3 class="font-title text-title-lg text-on-surface group-hover:text-academic-blue transition-colors duration-150">
                                    {{ $post->title }}
                                </h3>
                            </header>
                            <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Showcase Fasilitas Kampus --}}
    <section id="fasilitas" class="py-section-y-mobile md:py-section-y bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
                <div class="max-w-2xl">
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface mb-sm">Fasilitas Kampus</h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        Lingkungan belajar modern yang mendukung praktik pengajaran, riset akademik, dan kegiatan ilmiah civitas akademika.
                    </p>
                </div>
                <a
                    href="{{ route('facilities.index') }}"
                    class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                >
                    <span>Lihat Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-150">
                        <div class="w-full aspect-[4/3] overflow-hidden bg-surface-subtle">
                            <img
                                src="{{ $facility->imageUrl() }}"
                                alt="{{ $facility->name }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="p-lg flex flex-col gap-xs">
                            <h3 class="font-title text-title-lg text-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                {{ $facility->description }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
