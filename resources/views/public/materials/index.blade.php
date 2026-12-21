@extends('layouts.app')

@section('title', 'Repositori Perangkat Ajar — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- Header Halaman --}}
    <section class="bg-deep-navy text-white py-xl border-b border-white/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-sm">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-white/75 flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-accent-gold">Beranda</a>
                <span>/</span>
                <span class="text-accent-gold">Perangkat Ajar</span>
            </nav>
            <h1 class="font-headline text-headline-md md:text-headline-lg font-bold">
                Repositori Perangkat Ajar
            </h1>
            <p class="font-body text-body-md text-white/85 max-w-2xl">
                Akses dan unduh RPS, modul praktikum, silabus, serta bahan ajar terkurasi dari seluruh program studi Universitas Pendidikan Sarabakawa.
            </p>
        </div>
    </section>

    {{-- Bar Pencarian & Filter --}}
    <section class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-xl">
            @if (session('info'))
                <div class="p-md rounded-lg bg-primary-container text-on-primary-container border border-outline-subtle font-body text-body-md flex items-center gap-sm">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">info</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <form method="GET" action="{{ route('teaching-materials.index') }}" class="bg-surface border border-outline-subtle rounded-xl p-lg shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-md items-end">
                    <div class="md:col-span-5">
                        <label for="q" class="block font-label text-label-sm text-on-surface-muted mb-xs">Cari Judul / Dosen</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Contoh: Pembelajaran Proyek, RPS, Asesmen..."
                            class="w-full px-md py-sm rounded-md border border-outline bg-background-light text-on-surface font-body text-body-md focus:outline-none focus:ring-2 focus:ring-academic-blue"
                        >
                    </div>
                    <div class="md:col-span-3">
                        <label for="prodi" class="block font-label text-label-sm text-on-surface-muted mb-xs">Program Studi</label>
                        <select
                            id="prodi"
                            name="prodi"
                            class="w-full px-md py-sm rounded-md border border-outline bg-background-light text-on-surface font-body text-body-md focus:outline-none focus:ring-2 focus:ring-academic-blue"
                        >
                            <option value="">Semua Program Studi</option>
                            @foreach ($studyProgramOptions as $option)
                                <option value="{{ $option['slug'] }}" @selected(request('prodi') === $option['slug'])>
                                    {{ $option['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="kategori" class="block font-label text-label-sm text-on-surface-muted mb-xs">Kategori</label>
                        <select
                            id="kategori"
                            name="kategori"
                            class="w-full px-md py-sm rounded-md border border-outline bg-background-light text-on-surface font-body text-body-md focus:outline-none focus:ring-2 focus:ring-academic-blue"
                        >
                            <option value="">Semua</option>
                            @foreach (['RPS', 'Modul', 'Silabus', 'Bahan Ajar'] as $cat)
                                <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-sm">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-xs px-md py-sm rounded-md bg-deep-navy text-white font-label text-label-lg hover:bg-academic-blue transition-colors"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Daftar Perangkat Ajar --}}
            @if ($materials->isEmpty())
                <div class="bg-surface border border-outline-subtle rounded-xl p-2xl text-center space-y-sm">
                    <span class="material-symbols-outlined text-display-lg text-on-surface-muted" aria-hidden="true">folder_off</span>
                    <h2 class="font-headline text-title-lg font-bold text-deep-navy">Perangkat ajar tidak ditemukan</h2>
                    <p class="font-body text-body-md text-on-surface-muted">Coba ubah kata kunci pencarian atau reset filter Anda.</p>
                    <a href="{{ route('teaching-materials.index') }}" class="inline-flex items-center gap-xs px-md py-sm rounded-md bg-primary-container text-on-primary-container font-label text-label-lg mt-sm">
                        Reset Filter
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                    @foreach ($materials as $material)
                        <article class="bg-surface border border-outline-subtle rounded-xl p-lg shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col justify-between space-y-md">
                            <div class="space-y-sm">
                                <div class="flex items-center justify-between gap-sm">
                                    <span class="px-sm py-xs rounded-full font-label text-label-sm {{ $material['badge_class'] }}">
                                        {{ $material['category'] }}
                                    </span>
                                    <span class="font-label text-label-sm text-on-surface-muted">
                                        {{ $material['file_type'] }} &bull; {{ $material['file_size'] }}
                                    </span>
                                </div>
                                <h2 class="font-headline text-title-lg font-bold text-deep-navy leading-snug">
                                    <a href="{{ route('teaching-materials.show', $material['slug']) }}" class="hover:text-academic-blue">
                                        {{ $material['title'] }}
                                    </a>
                                </h2>
                                <p class="font-label text-label-sm text-academic-blue">{{ $material['study_program'] }}</p>
                                <p class="font-body text-body-sm text-on-surface-muted flex items-center gap-xs">
                                    <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">person</span>
                                    <span>{{ $material['lecturer_name'] }}</span>
                                </p>
                                <p class="font-body text-body-md text-on-surface-muted line-clamp-2">
                                    {{ $material['description'] }}
                                </p>
                            </div>

                            <div class="pt-md border-t border-outline-subtle space-y-md">
                                <div class="flex items-center justify-between font-label text-label-sm text-on-surface-muted">
                                    <span class="flex items-center gap-xs">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                        {{ number_format($material['download_count'], 0, ',', '.') }} unduhan
                                    </span>
                                </div>
                                <div class="flex items-center gap-sm">
                                    <a href="{{ route('teaching-materials.show', $material['slug']) }}" class="flex-1 inline-flex items-center justify-center gap-xs px-md py-sm rounded-md bg-primary-container text-on-primary-container font-label text-label-lg hover:bg-secondary-container transition-colors">
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('teaching-materials.download', $material['slug']) }}" class="flex-1 inline-flex items-center justify-center gap-xs px-md py-sm rounded-md bg-accent-gold text-on-accent-gold font-label text-label-lg hover:brightness-110 transition-all">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-md">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
