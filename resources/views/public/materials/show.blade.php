@extends('layouts.app')

@section('title', $material->title . ' — Repositori Perangkat Ajar')

@section('content')
    {{-- 1. Header & Breadcrumb --}}
    <section class="bg-deep-navy text-on-deep-navy py-xl md:py-2xl border-b border-surface/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg flex flex-col gap-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-xs flex-wrap font-label text-label-sm text-primary-container">
                <a href="{{ route('home') }}" class="hover:text-accent-gold transition-colors duration-150">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <a href="{{ route('teaching-materials.index') }}" class="hover:text-accent-gold transition-colors duration-150">Perangkat Ajar</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-accent-gold truncate max-w-[260px] sm:max-w-[448px]" aria-current="page">{{ $material->title }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-sm pt-xs">
                <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                    {{ $material->category }}
                </span>
                <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-surface/10 border border-surface/20 font-label text-label-sm text-on-deep-navy">
                    <span class="material-symbols-outlined text-accent-gold text-title-md" aria-hidden="true">verified</span>
                    <span>Terverifikasi Akademik</span>
                </span>
            </div>

            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-deep-navy text-balance max-w-4xl">
                {{ $material->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-lg text-primary-container font-body text-body-md">
                <span class="inline-flex items-center gap-xs">
                    <span class="material-symbols-outlined text-accent-gold text-title-md" aria-hidden="true">school</span>
                    <span>{{ $material->studyProgram?->name ?? 'Lintas Program Studi' }}</span>
                </span>
                <span class="inline-flex items-center gap-xs">
                    <span class="material-symbols-outlined text-accent-gold text-title-md" aria-hidden="true">person</span>
                    <span>{{ $material->lecturer_name }}</span>
                </span>
            </div>
        </div>
    </section>

    {{-- 2. Detail Perangkat Ajar --}}
    <section class="py-section-y-mobile md:py-section-y bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
                {{-- Kolom Kiri: Deskripsi, Metadata, Info Dosen --}}
                <div class="lg:col-span-8 flex flex-col gap-lg">
                    {{-- Deskripsi Lengkap --}}
                    <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl flex flex-col gap-md">
                        <div class="flex items-center gap-sm">
                            <div class="w-10 h-10 rounded bg-primary-container text-deep-navy flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $material->iconName() }}</span>
                            </div>
                            <h2 class="font-headline text-headline-md text-on-surface">Deskripsi Perangkat Ajar</h2>
                        </div>

                        <p class="font-body text-body-lg text-on-surface-muted text-pretty">
                            {{ $material->description }}
                        </p>
                    </article>

                    {{-- Metadata File --}}
                    <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl flex flex-col gap-md">
                        <h2 class="font-headline text-headline-md text-on-surface">Metadata Dokumen</h2>

                        <div class="bg-background-light rounded-md border border-outline-subtle p-md md:p-lg grid grid-cols-2 sm:grid-cols-4 gap-lg">
                            <div class="flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-on-surface-muted">Format &amp; Ukuran</span>
                                <span class="font-title text-title-md text-on-surface tabular-nums">
                                    {{ $material->file_type }} &bull; {{ $material->file_size }}
                                </span>
                            </div>
                            <div class="flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-on-surface-muted">Kategori</span>
                                <span class="font-title text-title-md text-on-surface">
                                    {{ $material->category }}
                                </span>
                            </div>
                            <div class="flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-on-surface-muted">Tanggal Unggah</span>
                                <span class="font-title text-title-md text-on-surface tabular-nums">
                                    {{ $material->created_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div class="flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-on-surface-muted">Total Unduhan</span>
                                <span class="font-title text-title-md text-on-surface tabular-nums">
                                    {{ number_format($material->download_count, 0, ',', '.') }} kali
                                </span>
                            </div>
                        </div>
                    </article>

                    {{-- Info Dosen & Program Studi --}}
                    <article class="bg-primary-container/60 rounded-lg border border-outline-subtle p-lg flex flex-col sm:flex-row sm:items-center justify-between gap-md">
                        <div class="flex items-center gap-md">
                            <div class="w-12 h-12 rounded-full bg-deep-navy text-on-deep-navy flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">person</span>
                            </div>
                            <div class="flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-on-surface-muted">Dosen Pengampu</span>
                                <p class="font-title text-title-md text-on-surface">{{ $material->lecturer_name }}</p>
                                <p class="font-body text-body-sm text-academic-blue">{{ $material->studyProgram?->name ?? 'Lintas Program Studi' }}</p>
                            </div>
                        </div>

                        <span class="self-start sm:self-center inline-flex items-center gap-xs px-md py-xs rounded-full bg-surface border border-outline-subtle font-label text-label-sm text-on-surface shrink-0">
                            <span class="material-symbols-outlined text-academic-blue text-title-md" aria-hidden="true">verified</span>
                            <span>Terverifikasi Akademik</span>
                        </span>
                    </article>
                </div>

                {{-- Kolom Kanan: Panel Unduh Utama --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl flex flex-col gap-lg">
                        <div class="flex flex-col gap-xs">
                            <span class="font-label text-label-sm text-on-surface-muted">Siap Diunduh</span>
                            <h2 class="font-headline text-headline-md text-on-surface">Akses Dokumen</h2>
                        </div>

                        <div class="bg-background-light rounded-md border border-outline-subtle p-md flex flex-col gap-sm">
                            <div class="flex items-center justify-between text-body-sm">
                                <span class="text-on-surface-muted">Jenis File</span>
                                <span class="font-label text-on-surface">{{ $material->file_type }}</span>
                            </div>
                            <div class="flex items-center justify-between text-body-sm">
                                <span class="text-on-surface-muted">Ukuran Berkas</span>
                                <span class="font-label text-on-surface tabular-nums">{{ $material->file_size }}</span>
                            </div>
                            <div class="flex items-center justify-between text-body-sm">
                                <span class="text-on-surface-muted">Total Unduhan</span>
                                <span class="font-label text-on-surface tabular-nums">{{ number_format($material->download_count, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-sm">
                            <a
                                href="{{ route('teaching-materials.download', $material->slug) }}"
                                class="w-full inline-flex items-center justify-center gap-sm px-xl py-md rounded bg-accent-gold text-on-accent-gold font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy transition-opacity duration-150 shadow-sm"
                            >
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">download</span>
                                <span>Unduh Perangkat Ajar</span>
                            </a>

                            <a
                                href="{{ route('teaching-materials.index') }}"
                                class="w-full inline-flex items-center justify-center gap-xs px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle transition-colors duration-150"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Repositori</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 3. Perangkat Ajar Terkait --}}
    @if ($relatedMaterials->isNotEmpty())
        <section class="py-section-y-mobile md:py-section-y bg-surface border-t border-outline-subtle">
            <div class="max-w-[1240px] mx-auto px-md md:px-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-md mb-xl">
                    <div>
                        <h2 class="font-headline text-headline-md text-on-surface">Perangkat Ajar Lainnya</h2>
                        <p class="font-body text-body-md text-on-surface-muted mt-xs">
                            Dokumen pembelajaran terkurasi lain di repositori Universitas Pendidikan Sarabakawa.
                        </p>
                    </div>
                    <a
                        href="{{ route('teaching-materials.index') }}"
                        class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                    >
                        <span>Lihat Semua</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                    @foreach ($relatedMaterials as $item)
                        <article class="bg-background-light rounded-lg border border-outline-subtle shadow-sm p-lg flex flex-col justify-between gap-md hover:shadow-md transition-shadow duration-150">
                            <div class="flex flex-col gap-sm">
                                <div class="flex items-center justify-between gap-sm">
                                    <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $item->badgeClass() }}">
                                        {{ $item->category }}
                                    </span>
                                    <span class="font-label text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $item->file_type }} &bull; {{ $item->file_size }}
                                    </span>
                                </div>
                                <h3 class="font-title text-title-md text-on-surface">
                                    <a href="{{ route('teaching-materials.show', $item->slug) }}" class="hover:text-academic-blue transition-colors duration-150">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $item->lecturer_name }}</p>
                            </div>

                            <div class="pt-sm border-t border-outline-subtle flex items-center justify-between">
                                <span class="font-label text-label-sm text-on-surface-muted tabular-nums">
                                    {{ number_format($item->download_count, 0, ',', '.') }} unduhan
                                </span>
                                <a
                                    href="{{ route('teaching-materials.show', $item->slug) }}"
                                    class="font-label text-label-lg text-academic-blue hover:text-deep-navy inline-flex items-center gap-xs"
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
    @endif
@endsection
