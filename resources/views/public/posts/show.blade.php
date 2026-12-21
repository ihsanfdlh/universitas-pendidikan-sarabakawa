@extends('layouts.app')

@section('title', $post['title'] . ' — Universitas Pendidikan Sarabakawa')

@section('content')
    {{-- 1. Konten Utama Artikel --}}
    <article class="py-xl md:py-2xl bg-surface border-b border-outline-subtle">
        <div class="max-w-[920px] mx-auto px-md md:px-lg flex flex-col gap-lg">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-xs font-label text-label-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-deep-navy transition-colors duration-150">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <a href="{{ route('posts.index') }}" class="hover:text-deep-navy transition-colors duration-150">Berita &amp; Pengumuman</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-academic-blue" aria-current="page">Detail Artikel</span>
            </nav>

            {{-- Header Artikel --}}
            <header class="flex flex-col gap-md">
                <span class="self-start inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $post['badge_class'] }}">
                    {{ $post['category'] }}
                </span>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
                    {{ $post['title'] }}
                </h1>

                {{-- Metadata Artikel --}}
                <div class="flex flex-wrap items-center gap-md pt-xs text-on-surface-muted font-body text-body-sm">
                    <div class="flex items-center gap-xs">
                        <span class="material-symbols-outlined text-title-md text-academic-blue" aria-hidden="true">edit_note</span>
                        <span>{{ $post['author'] }}</span>
                    </div>
                    <span aria-hidden="true">&bull;</span>
                    <div class="flex items-center gap-xs tabular-nums">
                        <span class="material-symbols-outlined text-title-md text-academic-blue" aria-hidden="true">calendar_today</span>
                        <span>{{ $post['published_at_full'] }}</span>
                    </div>
                    <span aria-hidden="true">&bull;</span>
                    <div class="flex items-center gap-xs tabular-nums">
                        <span class="material-symbols-outlined text-title-md text-academic-blue" aria-hidden="true">schedule</span>
                        <span>{{ $post['read_time'] }}</span>
                    </div>
                </div>
            </header>

            {{-- Gambar Utama --}}
            <figure class="flex flex-col gap-xs">
                <div class="w-full aspect-video rounded-lg overflow-hidden border border-outline-subtle shadow-sm {{ $post['bg_class'] }}">
                    <img
                        src="{{ $post['thumbnail'] }}"
                        alt="{{ $post['title'] }}"
                        class="w-full h-full object-cover"
                    >
                </div>
                <figcaption class="font-body text-body-sm text-on-surface-muted">
                    {{ $post['caption'] }}
                </figcaption>
            </figure>

            {{-- Isi Artikel --}}
            <div class="max-w-prose mx-auto w-full flex flex-col gap-md pt-sm">
                <p class="font-body text-body-lg text-on-surface text-pretty">
                    {{ $post['lead'] }}
                </p>

                @foreach ($post['paragraphs'] as $paragraph)
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach

                @if (! empty($post['subheading']))
                    <h2 class="font-headline text-headline-md text-on-surface pt-sm">
                        {{ $post['subheading'] }}
                    </h2>
                @endif

                @if (! empty($post['subheading_paragraph']))
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        {{ $post['subheading_paragraph'] }}
                    </p>
                @endif

                @if (! empty($post['quote']))
                    <blockquote class="border-l-4 border-accent-gold pl-lg py-xs my-xs font-body text-body-lg text-deep-navy text-pretty">
                        “{{ $post['quote'] }}”
                    </blockquote>
                @endif

                @if (! empty($post['closing']))
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        {{ $post['closing'] }}
                    </p>
                @endif

                <div class="pt-lg border-t border-outline-subtle mt-md">
                    <a
                        href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Berita &amp; Pengumuman</span>
                    </a>
                </div>
            </div>
        </div>
    </article>

    {{-- 2. Bagian Berita Terkait --}}
    @if (count($relatedPosts) > 0)
        <section aria-label="Berita Terkait" class="py-section-y-mobile md:py-section-y bg-background-light">
            <div class="max-w-[1240px] mx-auto px-md md:px-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-md mb-xl">
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-on-surface">
                        Berita Terkait
                    </h2>
                    <a
                        href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-xs font-label text-label-lg text-academic-blue hover:text-deep-navy transition-colors duration-150 shrink-0"
                    >
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
                    @foreach ($relatedPosts as $related)
                        <a
                            href="{{ route('posts.show', $related['slug']) }}"
                            class="group bg-surface rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-150"
                        >
                            <div class="w-full aspect-video overflow-hidden {{ $related['bg_class'] }}">
                                <img
                                    src="{{ $related['thumbnail'] }}"
                                    alt="{{ $related['title'] }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                            <div class="p-lg flex flex-col gap-xs">
                                <div class="flex items-center justify-between gap-sm">
                                    <span class="inline-flex items-center px-md py-xs rounded-full font-label text-label-sm {{ $related['badge_class'] }}">
                                        {{ $related['category'] }}
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                                        {{ $related['published_at'] }}
                                    </span>
                                </div>
                                <h3 class="font-title text-title-md text-on-surface group-hover:text-academic-blue transition-colors duration-150 pt-xs">
                                    {{ $related['title'] }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
