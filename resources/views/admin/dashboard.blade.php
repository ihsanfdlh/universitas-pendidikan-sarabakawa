@extends('layouts.admin')

@section('title', 'Dashboard Admin — Universitas Pendidikan Sarabakawa')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan aktivitas portal akademik & repositori perangkat ajar')

@section('content')
    {{-- 1. 4 Kartu Statistik --}}
    <section aria-label="Statistik Portal">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
            <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex items-center justify-between gap-md">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">Total Berita</span>
                    <span class="font-display text-headline-lg text-deep-navy tabular-nums">{{ number_format($totalPosts, 0, ',', '.') }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted">Berita &amp; Pengumuman</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-primary-container text-deep-navy flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">newspaper</span>
                </div>
            </article>

            <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex items-center justify-between gap-md">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">Total Perangkat Ajar</span>
                    <span class="font-display text-headline-lg text-deep-navy tabular-nums">{{ number_format($totalMaterials, 0, ',', '.') }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted">RPS, Modul &amp; Silabus</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-accent-container text-on-accent-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu_book</span>
                </div>
            </article>

            <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex items-center justify-between gap-md">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">Total Unduhan</span>
                    <span class="font-display text-headline-lg text-deep-navy tabular-nums">{{ number_format($totalDownloads, 0, ',', '.') }}</span>
                    <span class="font-body text-body-sm text-success">Akumulasi publik</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">download</span>
                </div>
            </article>

            <article class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg flex items-center justify-between gap-md">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">Total Program Studi</span>
                    <span class="font-display text-headline-lg text-deep-navy tabular-nums">{{ number_format($totalPrograms, 0, ',', '.') }}</span>
                    <span class="font-body text-body-sm text-on-surface-muted">S1, S2 &amp; PPG</span>
                </div>
                <div class="w-12 h-12 rounded-lg bg-primary-container text-academic-blue flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
                </div>
            </article>
        </div>
    </section>

    {{-- 2. Daftar Perangkat Ajar Terbaru & Terpopuler --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-lg items-start">
        <section class="xl:col-span-7 bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden min-w-0">
            <div class="p-md md:p-lg border-b border-outline-subtle flex items-center justify-between gap-md">
                <h2 class="font-headline text-title-lg text-on-surface">Perangkat Ajar Terbaru</h2>
                <a href="{{ route('admin.teaching-materials.index') }}" class="font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0">
                    Kelola Semua
                </a>
            </div>

            {{-- Mobile List View --}}
            <div class="md:hidden divide-y divide-outline-subtle">
                @forelse ($latestMaterials as $material)
                    <article class="p-md flex flex-col gap-sm">
                        <div class="flex flex-col gap-xs">
                            <h3 class="font-title text-title-md text-on-surface">{{ $material->title }}</h3>
                            <p class="font-body text-body-sm text-on-surface-muted">{{ $material->lecturer_name }}</p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-sm">
                            <div class="flex flex-wrap items-center gap-xs">
                                <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                                    {{ $material->category }}
                                </span>
                                <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->is_published ? 'bg-success text-on-success' : 'bg-surface-subtle text-on-surface-muted' }}">
                                    {{ $material->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                            <span class="font-label text-label-sm text-on-surface-muted tabular-nums">
                                {{ number_format($material->download_count, 0, ',', '.') }} unduhan
                            </span>
                        </div>
                    </article>
                @empty
                    <p class="p-lg text-center font-body text-body-sm text-on-surface-muted">Belum ada perangkat ajar.</p>
                @endforelse
            </div>

            {{-- Desktop Table View --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-background-light border-b border-outline-subtle">
                            <th class="px-lg py-sm font-label text-label-sm text-on-surface-muted">Judul</th>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-muted">Kategori</th>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-muted">Status</th>
                            <th class="px-lg py-sm font-label text-label-sm text-on-surface-muted text-right">Unduhan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-subtle font-body text-body-sm">
                        @forelse ($latestMaterials as $material)
                            <tr>
                                <td class="px-lg py-md">
                                    <p class="font-title text-title-md text-on-surface">{{ $material->title }}</p>
                                    <p class="text-body-sm text-on-surface-muted">{{ $material->lecturer_name }}</p>
                                </td>
                                <td class="px-md py-md">
                                    <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->badgeClass() }}">
                                        {{ $material->category }}
                                    </span>
                                </td>
                                <td class="px-md py-md">
                                    <span class="inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm {{ $material->is_published ? 'bg-success text-on-success' : 'bg-surface-subtle text-on-surface-muted' }}">
                                        {{ $material->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md text-right tabular-nums text-on-surface">
                                    {{ number_format($material->download_count, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-lg py-xl text-center text-on-surface-muted">Belum ada perangkat ajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Panel Unduhan Terbanyak --}}
        <section class="xl:col-span-5 bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden min-w-0">
            <div class="p-md md:p-lg border-b border-outline-subtle flex items-center justify-between gap-md">
                <h2 class="font-headline text-title-lg text-on-surface">Unduhan Terbanyak</h2>
                <span class="font-label text-label-sm text-on-surface-muted">Top 5</span>
            </div>

            <div class="divide-y divide-outline-subtle">
                @forelse ($topMaterials as $item)
                    <div class="p-md md:px-lg flex items-center justify-between gap-md">
                        <div class="min-w-0">
                            <p class="font-title text-title-md text-on-surface truncate">{{ $item->title }}</p>
                            <p class="font-body text-body-sm text-on-surface-muted truncate">
                                {{ $item->studyProgram?->name ?? 'Lintas Program Studi' }}
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                            <span>{{ number_format($item->download_count, 0, ',', '.') }}</span>
                        </span>
                    </div>
                @empty
                    <p class="p-lg text-center font-body text-body-sm text-on-surface-muted">Belum ada data unduhan.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
