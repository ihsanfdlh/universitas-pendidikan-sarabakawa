@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Universitas Pendidikan Sarabakawa')

@section('content')
    <section class="bg-deep-navy text-white py-xl border-b border-white/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-sm">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-white/75 flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-accent-gold">Beranda</a>
                <span>/</span>
                <span class="text-accent-gold">Fasilitas</span>
            </nav>
            <h1 class="font-headline text-headline-md md:text-headline-lg font-bold">
                Fasilitas Kampus Modern
            </h1>
            <p class="font-body text-body-md text-white/85 max-w-2xl">
                Sarana dan prasarana penunjang perkuliahan, riset pedagogi, serta praktik microteaching mahasiswa Universitas Pendidikan Sarabakawa.
            </p>
        </div>
    </section>

    <section class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($facilities as $facility)
                    <article class="bg-surface border border-outline-subtle rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col">
                        <img
                            src="{{ $facility['image'] }}"
                            alt="{{ $facility['name'] }}"
                            class="w-full h-56 object-cover"
                        >
                        <div class="p-lg flex-1 space-y-sm">
                            <span class="inline-block px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                                {{ $facility['category'] }}
                            </span>
                            <h2 class="font-headline text-title-lg font-bold text-deep-navy">{{ $facility['name'] }}</h2>
                            <p class="font-body text-body-md text-on-surface-muted leading-relaxed">
                                {{ $facility['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
