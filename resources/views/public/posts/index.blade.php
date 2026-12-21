@extends('layouts.app')

@section('title', 'Berita & Pengumuman — Universitas Pendidikan Sarabakawa')

@section('content')
    <section class="bg-deep-navy text-white py-xl border-b border-white/10">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-sm">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-white/75 flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-accent-gold">Beranda</a>
                <span>/</span>
                <span class="text-accent-gold">Berita &amp; Pengumuman</span>
            </nav>
            <h1 class="font-headline text-headline-md md:text-headline-lg font-bold">
                Berita &amp; Pengumuman Kampus
            </h1>
            <p class="font-body text-body-md text-white/85 max-w-2xl">
                Informasi kegiatan akademik, prestasi mahasiswa dan dosen, serta pengumuman resmi Universitas Pendidikan Sarabakawa.
            </p>
        </div>
    </section>

    <section class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg space-y-xl">
            {{-- Filter Tab & Pencarian --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-md bg-surface border border-outline-subtle rounded-xl p-md shadow-sm">
                <div class="flex flex-wrap items-center gap-xs">
                    @php
                        $currentType = request('tipe', '');
                        $tabs = [
                            '' => 'Semua',
                            'berita' => 'Berita',
                            'pengumuman' => 'Pengumuman',
                        ];
                    @endphp
                    @foreach ($tabs as $val => $label)
                        <a
                            href="{{ route('posts.index', array_filter(['tipe' => $val, 'q' => request('q')])) }}"
                            class="px-md py-sm rounded-md font-label text-label-lg transition-colors {{ $currentType === $val ? 'bg-deep-navy text-white' : 'bg-background-light text-on-surface-muted hover:bg-primary-container hover:text-on-primary-container' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('posts.index') }}" class="flex items-center gap-sm w-full md:w-auto">
                    @if ($currentType)
                        <input type="hidden" name="tipe" value="{{ $currentType }}">
                    @endif
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari berita atau pengumuman..."
                        class="flex-1 md:w-64 px-md py-sm rounded-md border border-outline bg-background-light text-on-surface font-body text-body-md focus:outline-none focus:ring-2 focus:ring-academic-blue"
                    >
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-md py-sm rounded-md bg-academic-blue text-white font-label text-label-lg hover:bg-deep-navy transition-colors"
                    >
                        Cari
                    </button>
                </form>
            </div>

            {{-- Grid Artikel --}}
            @if ($posts->isEmpty())
                <div class="bg-surface border border-outline-subtle rounded-xl p-2xl text-center space-y-sm">
                    <span class="material-symbols-outlined text-display-lg text-on-surface-muted" aria-hidden="true">newspaper</span>
                    <h2 class="font-headline text-title-lg font-bold text-deep-navy">Belum ada berita ditemukan</h2>
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-xs px-md py-sm rounded-md bg-primary-container text-on-primary-container font-label text-label-lg mt-sm">
                        Tampilkan Semua
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                    @foreach ($posts as $post)
                        <article class="bg-surface border border-outline-subtle rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col">
                            <a href="{{ route('posts.show', $post['slug']) }}" class="block overflow-hidden">
                                <img
                                    src="{{ $post['image'] }}"
                                    alt="{{ $post['title'] }}"
                                    class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300"
                                >
                            </a>
                            <div class="p-lg flex-1 flex flex-col justify-between space-y-md">
                                <div class="space-y-sm">
                                    <div class="flex items-center justify-between gap-sm">
                                        <span class="px-sm py-xs rounded-full font-label text-label-sm {{ $post['bg_container'] }} text-deep-navy">
                                            {{ $post['type_label'] }}
                                        </span>
                                        <span class="font-label text-label-sm text-on-surface-muted">{{ $post['date'] }}</span>
                                    </div>
                                    <h2 class="font-headline text-title-lg font-bold text-deep-navy leading-snug">
                                        <a href="{{ route('posts.show', $post['slug']) }}" class="hover:text-academic-blue">
                                            {{ $post['title'] }}
                                        </a>
                                    </h2>
                                    <p class="font-body text-body-md text-on-surface-muted leading-relaxed">
                                        {{ $post['excerpt'] }}
                                    </p>
                                </div>
                                <a href="{{ route('posts.show', $post['slug']) }}" class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-md">
                    {{ $posts->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
