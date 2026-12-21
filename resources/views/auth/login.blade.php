<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Universitas Pendidikan Sarabakawa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background-light text-on-surface font-body antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center p-md md:p-lg bg-background-light">
        <div class="w-full max-w-md flex flex-col gap-lg">
            {{-- Kartu Login Terpusat --}}
            <section aria-labelledby="login-heading" class="bg-surface rounded-xl border border-outline-subtle shadow-md p-lg sm:p-xl flex flex-col gap-lg">
                {{-- Logo & Identitas Institusi --}}
                <div class="flex flex-col items-center text-center gap-md">
                    <div class="w-14 h-14 rounded-lg bg-deep-navy flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8 text-accent-gold" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3L2 8.5L12 14L22 8.5L12 3Z" fill="currentColor"></path>
                            <path d="M6 11.5V16.5C6 18.7 8.7 20.5 12 20.5C15.3 20.5 18 18.7 18 16.5V11.5L12 14.8L6 11.5Z" fill="#FFFFFF" fill-opacity="0.9"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col gap-xs">
                        <span class="font-label text-label-sm text-academic-blue">Panel Administrasi Portal</span>
                        <h1 id="login-heading" class="font-headline text-headline-md text-deep-navy text-balance">
                            Universitas Pendidikan Sarabakawa
                        </h1>
                        <p class="font-body text-body-sm text-on-surface-muted text-pretty">
                            Masuk menggunakan akun staf akademik atau administrator yang terdaftar.
                        </p>
                    </div>
                </div>

                {{-- Alert Error Validasi --}}
                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-error/30 bg-error/10 px-md py-sm flex items-start gap-sm text-error">
                        <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <div class="flex flex-col gap-xs font-body text-body-sm">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }" class="flex flex-col gap-md">
                    @csrf

                    {{-- Input Email --}}
                    <div class="flex flex-col gap-xs">
                        <label for="admin-email" class="font-label text-label-sm text-on-surface">Email Institusi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                            <input
                                id="admin-email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="admin@sarabakawa.ac.id"
                                class="w-full pl-2xl pr-md py-sm rounded border bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-academic-blue focus:ring-academic-blue/20' }}"
                            >
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div class="flex flex-col gap-xs">
                        <label for="admin-password" class="font-label text-label-sm text-on-surface">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-on-surface-muted text-title-md absolute left-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                            <input
                                id="admin-password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full pl-2xl pr-2xl py-sm rounded border bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-error focus:border-error focus:ring-error/20' : 'border-outline focus:border-academic-blue focus:ring-academic-blue/20' }}"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-sm top-1/2 -translate-y-1/2 p-xs rounded text-on-surface-muted hover:text-deep-navy transition-colors duration-150"
                            >
                                <span x-show="!showPassword" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                                <span x-show="showPassword" x-cloak class="material-symbols-outlined text-title-md" aria-hidden="true">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    {{-- Checkbox Ingat Saya --}}
                    <div class="flex items-center justify-between gap-sm pt-xs">
                        <label for="remember-me" class="inline-flex items-center gap-sm cursor-pointer">
                            <input
                                id="remember-me"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="w-4 h-4 rounded-sm border-outline text-deep-navy focus:ring-academic-blue"
                            >
                            <span class="font-body text-body-sm text-on-surface-muted">Ingat saya</span>
                        </label>
                    </div>

                    {{-- Tombol Masuk --}}
                    <button
                        type="submit"
                        class="mt-sm w-full inline-flex items-center justify-center gap-sm px-lg py-md rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-gold transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </button>
                </form>
            </section>

            {{-- Kembali ke Portal Utama --}}
            <div class="text-center">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-xs font-label text-label-sm text-on-surface-muted hover:text-deep-navy transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Website Utama</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
