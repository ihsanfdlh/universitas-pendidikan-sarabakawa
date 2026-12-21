<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Universitas Pendidikan Sarabakawa')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-background-light text-on-surface font-body antialiased">
    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser?->isAdmin() ?? false;
        $initials = collect(explode(' ', trim($currentUser?->name ?? 'AD')))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="min-h-screen flex flex-col lg:flex-row"
    >
        {{-- Sidebar Kiri Deep Navy (Desktop) --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 min-h-screen bg-deep-navy text-on-deep-navy border-r border-surface/10 justify-between">
            <div class="flex flex-col">
                <a href="{{ route('admin.dashboard') }}" class="p-lg border-b border-surface/10 flex items-center gap-sm">
                    <div class="w-10 h-10 rounded bg-surface/10 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-accent-gold" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3L2 8.5L12 14L22 8.5L12 3Z" fill="currentColor"></path>
                            <path d="M6 11.5V16.5C6 18.7 8.7 20.5 12 20.5C15.3 20.5 18 18.7 18 16.5V11.5L12 14.8L6 11.5Z" fill="#FFFFFF" fill-opacity="0.9"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-deep-navy leading-tight">Sarabakawa</span>
                        <span class="font-label text-label-sm text-primary-container">Admin Panel</span>
                    </div>
                </a>

                <nav aria-label="Menu Admin" class="p-md flex flex-col gap-xs">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>

                    <a
                        href="{{ route('admin.posts.index') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.posts.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
                        <span>Berita &amp; Pengumuman</span>
                    </a>

                    <a
                        href="{{ route('admin.teaching-materials.index') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.teaching-materials.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                        <span>Perangkat Ajar</span>
                    </a>

                    @if ($isAdmin)
                        <a
                            href="{{ route('admin.study-programs.index') }}"
                            class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.study-programs.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                            <span>Program Studi</span>
                        </a>

                        <a
                            href="{{ route('admin.facilities.index') }}"
                            class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.facilities.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
                            <span>Fasilitas</span>
                        </a>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ request()->routeIs('admin.users.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                            <span>Manajemen User</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-md border-t border-surface/10 flex flex-col gap-xs">
                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-sm px-md py-sm rounded text-primary-container hover:bg-surface/10 font-label text-label-lg transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>Lihat Website</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-sm px-md py-sm rounded text-primary-container hover:bg-error hover:text-on-error font-label text-label-lg transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <header class="bg-surface border-b border-outline-subtle px-md md:px-xl py-md flex items-center justify-between gap-md">
                <div class="flex items-center gap-sm min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        :aria-expanded="sidebarOpen.toString()"
                        aria-controls="admin-mobile-drawer"
                        aria-label="Toggle menu admin"
                        class="lg:hidden inline-flex items-center justify-center p-sm rounded bg-surface text-on-surface border border-outline-subtle hover:bg-surface-subtle shrink-0"
                    >
                        <span x-show="!sidebarOpen" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                        <span x-show="sidebarOpen" x-cloak class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                    </button>

                    <div class="flex flex-col min-w-0">
                        <h1 class="font-headline text-title-lg md:text-headline-md text-on-surface truncate">
                            @yield('page_title', 'Dashboard Admin')
                        </h1>
                        @hasSection('page_subtitle')
                            <p class="font-body text-body-sm text-on-surface-muted hidden sm:block">
                                @yield('page_subtitle')
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-md shrink-0">
                    @yield('header_action')

                    <div class="hidden sm:flex items-center gap-sm">
                        <div class="flex flex-col items-end">
                            <span class="font-label text-label-lg text-on-surface">{{ $currentUser?->name }}</span>
                            <span class="font-body text-body-sm text-on-surface-muted capitalize">{{ $currentUser?->role }}</span>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-deep-navy text-on-deep-navy flex items-center justify-center font-label text-label-lg" aria-hidden="true">
                            {{ $initials }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Mobile Drawer Admin --}}
            <nav
                id="admin-mobile-drawer"
                aria-label="Menu Admin Mobile"
                x-show="sidebarOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                class="lg:hidden bg-deep-navy text-on-deep-navy p-md flex flex-col gap-xs"
            >
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.dashboard') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a
                    href="{{ route('admin.posts.index') }}"
                    class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.posts.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
                    <span>Berita &amp; Pengumuman</span>
                </a>
                <a
                    href="{{ route('admin.teaching-materials.index') }}"
                    class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.teaching-materials.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                    <span>Perangkat Ajar</span>
                </a>

                @if ($isAdmin)
                    <a
                        href="{{ route('admin.study-programs.index') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.study-programs.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                        <span>Program Studi</span>
                    </a>
                    <a
                        href="{{ route('admin.facilities.index') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.facilities.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
                        <span>Fasilitas</span>
                    </a>
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg {{ request()->routeIs('admin.users.*') ? 'bg-academic-blue text-on-academic-blue' : 'text-primary-container hover:bg-surface/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                        <span>Manajemen User</span>
                    </a>
                @endif

                <div class="border-t border-surface/10 mt-xs pt-xs flex flex-col gap-xs">
                    <a
                        href="{{ route('home') }}"
                        class="flex items-center gap-sm px-md py-sm rounded text-primary-container hover:bg-surface/10 font-label text-label-lg"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                        <span>Lihat Website</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full flex items-center gap-sm px-md py-sm rounded bg-error text-on-error font-label text-label-lg"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>

            {{-- Main Content --}}
            <main class="flex-1 p-md md:p-xl flex flex-col gap-lg">
                @if (session('success'))
                    <div role="status" class="rounded-lg border border-success/30 bg-success/10 px-md py-sm flex items-center gap-sm text-success">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="rounded-lg border border-error/30 bg-error/10 px-md py-sm flex items-center gap-sm text-error">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <span class="font-body text-body-md">{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-lg border border-error/30 bg-error/10 px-md py-sm flex items-start gap-sm text-error">
                        <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">warning</span>
                        <ul class="list-disc list-inside font-body text-body-sm space-y-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
