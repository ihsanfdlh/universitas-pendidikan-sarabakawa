@extends('layouts.app')

@section('title', 'Program Studi — Universitas Pendidikan Sarabakawa')

@section('content')
    <section class="bg-deep-navy text-white py-xl border-b border-white/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-sm">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-white/75 flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-accent-gold">Beranda</a>
                <span>/</span>
                <span class="text-accent-gold">Program Studi</span>
            </nav>
            <h1 class="font-headline text-headline-md md:text-headline-lg font-bold">
                Program Studi Universitas Pendidikan Sarabakawa
            </h1>
            <p class="font-body text-body-md text-white/85 max-w-2xl">
                Pilihan jenjang Sarjana (S1), Magister (S2), dan Pendidikan Profesi Guru (PPG) yang terakreditasi dan relevan dengan kebutuhan dunia pendidikan.
            </p>
        </div>
    </section>

    <section class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($studyPrograms as $program)
                    <article class="bg-surface border border-outline-subtle rounded-xl p-xl shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col justify-between space-y-md">
                        <div class="space-y-md">
                            <div class="flex items-center justify-between gap-sm">
                                <span class="px-sm py-xs rounded-full font-label text-label-sm {{ $program['badge_class'] }}">
                                    {{ $program['degree'] }}
                                </span>
                                <span class="material-symbols-outlined text-headline-md text-academic-blue" aria-hidden="true">{{ $program['icon'] }}</span>
                            </div>
                            <div>
                                <h2 class="font-headline text-title-lg font-bold text-deep-navy">{{ $program['name'] }}</h2>
                                <p class="font-label text-label-sm text-on-surface-muted mt-xs">{{ $program['faculty'] }}</p>
                            </div>
                            <p class="font-body text-body-md text-on-surface-muted leading-relaxed">
                                {{ $program['description'] }}
                            </p>
                        </div>
                        <div class="pt-md border-t border-outline-subtle flex items-center justify-between">
                            <span class="font-label text-label-sm text-success flex items-center gap-xs">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                                {{ $program['accreditation'] }}
                            </span>
                            <a href="{{ route('teaching-materials.index', ['prodi' => $program['slug']]) }}" class="font-label text-label-sm text-academic-blue hover:underline">
                                Lihat Perangkat Ajar &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
