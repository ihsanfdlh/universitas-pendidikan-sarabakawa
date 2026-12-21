@extends('layouts.app')

@section('title', $post['title'] . ' — Universitas Pendidikan Sarabakawa')

@section('content')
    <article class="py-xl bg-background-light">
        <div class="max-w-[1240px] mx-auto px-md md:px-lg">
            <nav aria-label="Breadcrumb" class="font-label text-label-sm text-on-surface-muted flex flex-wrap items-center gap-xs mb-lg">
                <a href="{{ route('home') }}" class="hover:text-deep-navy">Beranda</a>
                <span>/</span>
                <a href="{{ route('posts.index') }}" class="hover:text-deep-navy">Berita &amp; Pengumuman</a>
                <span>/</span>
                <span class="text-deep-navy font-semibold truncate max-w-xs sm:max-w-md">{{ $post['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">
                {{-- Konten Artikel --}}
                <div class="lg:col-span-8 bg-surface border border-outline-subtle rounded-xl overflow-hidden shadow-sm">
                    <img
                        src="{{ $post['image'] }}"
                        alt="{{ $post['title'] }}"
                        class="w-full h-64 sm:h-96 object-cover"
                    >
                    <div class="p-lg sm:p-xl space-y-lg">
                        <div class="flex flex-wrap items-center gap-md">
                            <span class="px-sm py-xs rounded-full font-label text-label-sm {{ $post['bg_container'] }} text-deep-navy">
                                {{ $post['type_label'] }}
                            </span>
                            <span class="font-label text-label-sm text-on-surface-muted flex items-center gap-xs">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_today</span>
                                {{ $post['date'] }}
                            </span>
                            <span class="font-label text-label-sm text-on-surface-muted flex items-center gap-xs">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                                {{ $post['author'] }}
                            </span>
                        </div>

                        <h1 class="font-headline text-headline-md md:text-headline-lg font-bold text-deep-navy leading-tight">
                            {{ $post['title'] }}
                        </h1>

                        <div class="space-y-md font-body text-body-lg text-on-surface leading-relaxed">
                            @foreach (explode("\n\n", $post['content']) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Berita Terkait --}}
                <aside class="lg:col-span-4 space-y-lg">
                    <div class="bg-surface border border-outline-subtle rounded-xl p-lg shadow-sm space-y-md">
                        <h2 class="font-headline text-title-lg font-bold text-deep-navy border-b border-outline-subtle pb-sm">
                            Berita Terkait
                        </h2>
                        <div class="space-y-md">
                            @foreach ($relatedPosts as $related)
                                <a href="{{ route('posts.show', $related['slug']) }}" class="flex items-start gap-md group">
                                    <img
                                        src="{{ $related['image'] }}"
                                        alt="{{ $related['title'] }}"
                                        class="w-20 h-16 rounded-md object-cover shrink-0"
                                    >
                                    <div class="space-y-xs min-w-0">
                                        <span class="font-label text-label-sm text-academic-blue">{{ $related['type_label'] }}</span>
                                        <h3 class="font-headline text-title-md font-semibold text-deep-navy group-hover:text-academic-blue line-clamp-2 leading-snug">
                                            {{ $related['title'] }}
                                        </h3>
                                        <p class="font-label text-label-sm text-on-surface-muted">{{ $related['date'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </article>
@endsection
