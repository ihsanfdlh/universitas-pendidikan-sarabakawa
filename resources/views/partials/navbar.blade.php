<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-50 bg-surface border-b border-outline-subtle shadow-sm"
>
    <div class="max-w-[1240px] mx-auto px-md md:px-lg">
        <div class="flex items-center justify-between py-md gap-sm md:gap-md">
            {{-- Logo & Nama Institusi --}}
            <a href="{{ url('/') }}" class="flex items-center gap-sm min-w-0 shrink">
                <div class="w-10 h-10 rounded bg-deep-navy flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-accent-gold" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3L2 8.5L12 14L22 8.5L12 3Z" fill="currentColor"></path>
                        <path d="M6 11.5V16.5C6 18.7 8.7 20.5 12 20.5C15.3 20.5 18 18.7 18 16.5V11.5L12 14.8L6 11.5Z" fill="#FFFFFF" fill-opacity="0.9"></path>
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-[14px] sm:text-title-md font-semibold text-deep-navy leading-tight">
                        Universitas Pendidikan Sarabakawa
                    </span>
                    <span class="font-label text-label-sm text-on-surface-muted hidden sm:block">
                        Pendidikan Tinggi &amp; Keguruan
                    </span>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-lg shrink-0">
                <a
                    href="{{ url('/') }}"
                    class="font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ request()->is('/') ? 'text-deep-navy border-b-2 border-accent-gold pb-xs' : 'text-on-surface-muted hover:text-deep-navy' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ url('/program-studi') }}"
                    class="font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ request()->is('program-studi*') ? 'text-deep-navy border-b-2 border-accent-gold pb-xs' : 'text-on-surface-muted hover:text-deep-navy' }}"
                >
                    Program Studi
                </a>
                <a
                    href="{{ url('/fasilitas') }}"
                    class="font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ request()->is('fasilitas*') ? 'text-deep-navy border-b-2 border-accent-gold pb-xs' : 'text-on-surface-muted hover:text-deep-navy' }}"
                >
                    Fasilitas
                </a>
                <a
                    href="{{ url('/berita') }}"
                    class="font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ request()->is('berita*') ? 'text-deep-navy border-b-2 border-accent-gold pb-xs' : 'text-on-surface-muted hover:text-deep-navy' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ url('/perangkat-ajar') }}"
                    class="inline-flex items-center gap-xs px-md py-xs rounded-full font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ request()->is('perangkat-ajar*') ? 'bg-accent-container text-on-accent-container' : 'bg-primary-container text-on-primary-container hover:bg-secondary-container' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                    <span>Perangkat Ajar</span>
                </a>
            </nav>

            {{-- Action & Mobile Toggle --}}
            <div class="flex items-center gap-sm shrink-0">
                <a
                    href="{{ url('/login') }}"
                    class="hidden sm:inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg whitespace-nowrap hover:bg-academic-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150 shrink-0"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>Login Admin</span>
                </a>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center p-sm rounded bg-surface text-on-surface border border-outline-subtle hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-academic-blue transition-colors duration-150 shrink-0"
                >
                    <span x-show="!open" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    <span x-show="open" x-cloak class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <nav
            id="mobile-nav-drawer"
            aria-label="Navigasi Mobile"
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="open = false"
            class="lg:hidden border-t border-outline-subtle py-md flex flex-col gap-sm"
        >
            <a
                href="{{ url('/') }}"
                class="px-sm py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->is('/') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:bg-surface-subtle hover:text-deep-navy' }}"
            >
                Beranda
            </a>
            <a
                href="{{ url('/program-studi') }}"
                class="px-sm py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->is('program-studi*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:bg-surface-subtle hover:text-deep-navy' }}"
            >
                Program Studi
            </a>
            <a
                href="{{ url('/fasilitas') }}"
                class="px-sm py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->is('fasilitas*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:bg-surface-subtle hover:text-deep-navy' }}"
            >
                Fasilitas
            </a>
            <a
                href="{{ url('/berita') }}"
                class="px-sm py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->is('berita*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-muted hover:bg-surface-subtle hover:text-deep-navy' }}"
            >
                Berita
            </a>
            <a
                href="{{ url('/perangkat-ajar') }}"
                class="inline-flex items-center gap-xs px-sm py-sm rounded font-label text-label-lg bg-accent-container text-on-accent-container transition-colors duration-150"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                <span>Perangkat Ajar</span>
            </a>
            <a
                href="{{ url('/login') }}"
                class="mt-xs inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue transition-colors duration-150"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Login Admin</span>
            </a>
        </nav>
    </div>
</header>
