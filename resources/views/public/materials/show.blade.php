@extends('layouts.app')

@section('title', $material['title'] . ' — Repositori Perangkat Ajar')

@section('content')
    <section class="bg-deep-navy text-white py-xl border-b border-white/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-sm">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-white/75 flex flex-wrap items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-accent-gold">Beranda</a>
                <span>/</span>
                <a href="{{ route('teaching-materials.index') }}" class="hover:text-accent-gold">Perangkat Ajar</a>
                <span>/</span>
                <span class="text-accent-gold truncate max-w-xs sm:max-w-md">{{ $material['title'] }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-sm pt-xs">
                <span class="px-sm py-xs rounded-full font-label text-label-sm {{ $material['badge_class'] }}">
                    {{ $material['category'] }}
                </span>
                <span class="font-label text-label-sm text-white/80">{{ $material['study_program'] }}</span>
            </div>
            <h1 class="font-headline text-headline-md md:text-headline-lg font-bold">
                {{ $material['title'] }}
            </h1>
        </div>
    </section>

    <section class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            @if (session('info'))
                <div class="mb-lg p-md rounded-lg bg-primary-container text-on-primary-container border border-outline-subtle font-body text-body-md flex items-center gap-sm">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">info</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">
                {{-- Konten Utama --}}
                <div class="lg:col-span-8 bg-surface border border-outline-subtle rounded-xl p-xl shadow-sm space-y-lg">
                    <div>
                        <h2 class="font-headline text-title-lg font-bold text-deep-navy mb-sm">Deskripsi Perangkat Ajar</h2>
                        <p class="font-body text-body-lg text-on-surface-muted leading-relaxed">
                            {{ $material['description'] }}
                        </p>
                    </div>

                    <div class="border-t border-outline-subtle pt-lg grid grid-cols-1 sm:grid-cols-2 gap-md">
                        <div class="p-md rounded-lg bg-background-light border border-outline-subtle">
                            <p class="font-label text-label-sm text-on-surface-muted">Dosen Pengampu</p>
                            <p class="font-headline text-title-md font-semibold text-deep-navy mt-xs">{{ $material['lecturer_name'] }}</p>
                        </div>
                        <div class="p-md rounded-lg bg-background-light border border-outline-subtle">
                            <p class="font-label text-label-sm text-on-surface-muted">Program Studi</p>
                            <p class="font-headline text-title-md font-semibold text-deep-navy mt-xs">{{ $material['study_program'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Sidebar Unduhan --}}
                <aside class="lg:col-span-4 space-y-lg">
                    <div class="bg-surface border border-outline-subtle rounded-xl p-xl shadow-sm space-y-md">
                        <h2 class="font-headline text-title-lg font-bold text-deep-navy">Informasi Berkas</h2>
                        <dl class="space-y-sm font-body text-body-md">
                            <div class="flex justify-between py-xs border-b border-outline-subtle">
                                <dt class="text-on-surface-muted">Format</dt>
                                <dd class="font-semibold text-deep-navy">{{ $material['file_type'] }}</dd>
                            </div>
                            <div class="flex justify-between py-xs border-b border-outline-subtle">
                                <dt class="text-on-surface-muted">Ukuran File</dt>
                                <dd class="font-semibold text-deep-navy">{{ $material['file_size'] }}</dd>
                            </div>
                            <div class="flex justify-between py-xs">
                                <dt class="text-on-surface-muted">Total Unduhan</dt>
                                <dd class="font-semibold text-deep-navy">{{ number_format($material['download_count'], 0, ',', '.') }}x</dd>
                            </div>
                        </dl>

                        <a
                            href="{{ route('teaching-materials.download', $material['slug']) }}"
                            class="w-full inline-flex items-center justify-center gap-xs px-lg py-md rounded-md bg-accent-gold text-on-accent-gold font-label text-label-lg font-semibold hover:brightness-110 transition-all shadow-sm"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">download</span>
                            <span>Unduh Perangkat Ajar</span>
                        </a>

                        <a
                            href="{{ route('teaching-materials.index') }}"
                            class="w-full inline-flex items-center justify-center gap-xs px-lg py-sm rounded-md bg-primary-container text-on-primary-container font-label text-label-lg hover:bg-secondary-container transition-colors"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
