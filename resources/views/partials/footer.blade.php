<footer class="bg-deep-navy text-on-deep-navy border-t border-surface/10">
    <div class="max-w-[1240px] mx-auto px-md md:px-lg py-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-xl">
            {{-- Identitas & Alamat --}}
            <div class="md:col-span-5 flex flex-col gap-md">
                <div class="flex items-center gap-sm">
                    <div class="w-10 h-10 rounded bg-surface/10 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-accent-gold" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3L2 8.5L12 14L22 8.5L12 3Z" fill="currentColor"></path>
                            <path d="M6 11.5V16.5C6 18.7 8.7 20.5 12 20.5C15.3 20.5 18 18.7 18 16.5V11.5L12 14.8L6 11.5Z" fill="#FFFFFF" fill-opacity="0.9"></path>
                        </svg>
                    </div>
                    <span class="font-headline text-title-lg text-on-deep-navy">Universitas Pendidikan Sarabakawa</span>
                </div>
                <p class="font-body text-body-md text-primary-container text-pretty">
                    Jl. Pendidikan Raya No. 45, Kompleks Akademik Sarabakawa, Kabupaten Tabalong, Kalimantan Selatan 71571, Indonesia.
                </p>
                <div class="flex flex-col gap-xs font-body text-body-sm text-primary-container">
                    <div class="flex items-center gap-sm">
                        <span class="material-symbols-outlined text-accent-gold text-title-md" aria-hidden="true">mail</span>
                        <span>humas@sarabakawa.ac.id</span>
                    </div>
                    <div class="flex items-center gap-sm tabular-nums">
                        <span class="material-symbols-outlined text-accent-gold text-title-md" aria-hidden="true">call</span>
                        <span>(0526) 202-4589</span>
                    </div>
                </div>
            </div>

            {{-- Tautan Cepat --}}
            <div class="md:col-span-3 flex flex-col gap-md">
                <h3 class="font-title text-title-md text-on-deep-navy">Tautan Cepat</h3>
                <ul class="flex flex-col gap-sm font-body text-body-sm text-primary-container">
                    <li>
                        <a href="{{ url('/') }}" class="hover:text-accent-gold transition-colors duration-150">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ url('/program-studi') }}" class="hover:text-accent-gold transition-colors duration-150">Program Studi</a>
                    </li>
                    <li>
                        <a href="{{ url('/fasilitas') }}" class="hover:text-accent-gold transition-colors duration-150">Fasilitas Kampus</a>
                    </li>
                    <li>
                        <a href="{{ url('/perangkat-ajar') }}" class="hover:text-accent-gold transition-colors duration-150">Repositori Perangkat Ajar</a>
                    </li>
                </ul>
            </div>

            {{-- Layanan & Informasi --}}
            <div class="md:col-span-4 flex flex-col gap-md">
                <h3 class="font-title text-title-md text-on-deep-navy">Layanan &amp; Informasi</h3>
                <ul class="flex flex-col gap-sm font-body text-body-sm text-primary-container">
                    <li>
                        <a href="{{ url('/berita') }}" class="hover:text-accent-gold transition-colors duration-150">Berita &amp; Pengumuman</a>
                    </li>
                    <li>
                        <a href="{{ url('/perangkat-ajar') }}" class="hover:text-accent-gold transition-colors duration-150">Panduan Unggah Perangkat Ajar</a>
                    </li>
                    <li>
                        <a href="{{ url('/login') }}" class="hover:text-accent-gold transition-colors duration-150">Portal Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-xl pt-lg border-t border-surface/15 flex flex-col sm:flex-row items-center justify-between gap-sm text-body-sm text-primary-container text-center sm:text-left">
            <p>&copy; {{ date('Y') }} Universitas Pendidikan Sarabakawa. Seluruh hak cipta dilindungi.</p>
            <p>Sistem Informasi Akademik &amp; Repositori Perangkat Ajar</p>
        </div>
    </div>
</footer>
