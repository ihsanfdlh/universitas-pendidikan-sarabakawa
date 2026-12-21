@extends('layouts.app')

@section('title', 'Program Studi — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- 1. Header Halaman & Breadcrumb --}}
    <section class="bg-deep-navy text-on-deep-navy py-xl md:py-2xl border-b border-surface/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs flex-wrap font-label text-label-sm text-primary-container">
                <a href="{{ route('home') }}" class="hover:text-accent-gold transition-colors duration-150">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-accent-gold" aria-current="page">Program Studi</span>
            </nav>

            <div class="max-w-2xl flex flex-col gap-sm">
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-deep-navy text-balance">
                    Program Studi Kependidikan
                </h1>
                <p class="font-body text-body-lg text-primary-container text-pretty">
                    Eksplorasi pilihan program studi terakreditasi dengan kurikulum berorientasi praktik kelas nyata, riset pedagogi, dan penguasaan perangkat ajar digital.
                </p>
            </div>
        </div>
    </section>

    {{-- 2. Daftar Program Studi --}}
    <section class="py-section-y-mobile md:py-section-y bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
                @foreach ($studyPrograms as $prodi)
                    <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow duration-150">
                        <div>
                            <div class="w-full aspect-[4/3] overflow-hidden bg-primary-container">
                                <img
                                    src="{{ $prodi->imageUrl() }}"
                                    alt="{{ $prodi->name }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                            <div class="p-lg flex flex-col gap-sm">
                                <div class="flex items-center justify-between gap-sm">
                                    <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $prodi->degreeBadgeClass() }}">
                                        {{ $prodi->degreeLabel() }}
                                    </span>
                                    @if ($prodi->accreditation)
                                        <span class="font-label text-label-sm text-academic-blue">
                                            {{ $prodi->accreditation }}
                                        </span>
                                    @endif
                                </div>
                                <h2 class="font-title text-title-lg text-on-surface pt-xs">
                                    {{ $prodi->name }}
                                </h2>
                                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                    {{ $prodi->description }}
                                </p>
                            </div>
                        </div>

                        <div class="px-lg py-md border-t border-outline-subtle bg-background-light flex items-center justify-between font-body text-body-sm text-on-surface-muted">
                            <span>{{ $prodi->faculty ?? 'Universitas Pendidikan Sarabakawa' }}</span>
                            <span>{{ $prodi->degree }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($studyPrograms->hasPages())
                <div class="mt-xl">
                    {{ $studyPrograms->links() }}
                </div>
            @endif

            {{-- Tautan Lanjutan --}}
            <div class="mt-2xl bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl flex flex-col md:flex-row md:items-center justify-between gap-md">
                <div class="flex flex-col gap-xs max-w-xl">
                    <h2 class="font-headline text-headline-md text-on-surface">
                        Jelajahi Sarana &amp; Perangkat Ajar Kampus
                    </h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        Lihat fasilitas pendukung perkuliahan atau akses repositori perangkat ajar terbuka dari masing-masing program studi.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-sm shrink-0">
                    <a
                        href="{{ route('facilities.index') }}"
                        class="inline-flex items-center justify-center gap-xs px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle transition-colors duration-150"
                    >
                        <span>Fasilitas Kampus</span>
                    </a>
                    <a
                        href="{{ route('teaching-materials.index') }}"
                        class="inline-flex items-center justify-center gap-xs px-lg py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                        <span>Perangkat Ajar</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
