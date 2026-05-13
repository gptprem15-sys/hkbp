<footer class="bg-[#133d7b] text-white">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 md:grid-cols-[1.3fr_0.8fr_0.9fr_0.9fr]">
            <div>
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v18M8 6.5h8M6.5 12h11M8 17.5h8" />
                            <circle cx="12" cy="12" r="8.25" stroke-width="1.4" opacity="0.55" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold leading-4">HKBP</p>
                        <p class="text-sm leading-4 text-blue-100/90">Braja Emas</p>
                    </div>
                </a>

                <p class="mt-5 max-w-sm text-sm leading-7 text-blue-100/80">
                    HKBP Braja Emas adalah bagian dari gereja Huria Kristen Batak Protestan yang berkomitmen untuk memuliakan Tuhan dan melayani sesama.
                </p>

                <div class="mt-6 flex items-center gap-3">
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12.07C22 6.5 17.52 2 12 2S2 6.5 2 12.07c0 5.03 3.66 9.2 8.44 9.93v-7.02H7.9v-2.9h2.54V9.85c0-2.52 1.49-3.92 3.78-3.92 1.1 0 2.25.2 2.25.2v2.48h-1.27c-1.25 0-1.64.78-1.64 1.58v1.89h2.79l-.45 2.9h-2.34V22c4.78-.73 8.44-4.9 8.44-9.93z" />
                        </svg>
                    </a>
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M15.12 5H8.88A3.88 3.88 0 005 8.88v6.24A3.88 3.88 0 008.88 19h6.24A3.88 3.88 0 0019 15.12V8.88A3.88 3.88 0 0015.12 5zm2.63 10.12a2.63 2.63 0 01-2.63 2.63H8.88a2.63 2.63 0 01-2.63-2.63V8.88a2.63 2.63 0 012.63-2.63h6.24a2.63 2.63 0 012.63 2.63v6.24z" />
                            <path d="M12 8.23A3.77 3.77 0 108.23 12 3.77 3.77 0 0012 8.23zm0 6.29A2.52 2.52 0 1114.52 12 2.52 2.52 0 0112 14.52zm3.91-6.78a.9.9 0 11-.9-.9.9.9 0 01.9.9z" />
                        </svg>
                    </a>
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21.58 7.19a4.56 4.56 0 01-1.3.37 2.28 2.28 0 001-1.26 4.5 4.5 0 01-1.44.57 2.25 2.25 0 00-3.84 2.05A6.38 6.38 0 013.72 6.1a2.25 2.25 0 00.7 3A2.23 2.23 0 013.41 8.8v.03a2.25 2.25 0 001.8 2.2 2.26 2.26 0 01-1.02.04 2.25 2.25 0 002.1 1.56A4.53 4.53 0 013 17.05a6.38 6.38 0 003.45 1.01c4.14 0 6.4-3.52 6.4-6.58v-.3a4.7 4.7 0 001.15-1.21z" />
                        </svg>
                    </a>
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.62 3H4.38A1.38 1.38 0 003 4.38v15.24A1.38 1.38 0 004.38 21h8.21v-6.6H10.4v-2.57h2.19V9.94c0-2.16 1.32-3.34 3.24-3.34.94 0 1.92.17 1.92.17v2.11h-1.08c-1.06 0-1.39.66-1.39 1.34v1.61h2.37l-.38 2.57h-1.99V21h4.34A1.38 1.38 0 0021 19.62V4.38A1.38 1.38 0 0019.62 3z" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Navigasi</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    <li><a href="{{ route('landing') }}" class="transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('landing.about') }}" class="transition hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('landing.gallery') }}" class="transition hover:text-white">Galeri</a></li>
                    <li><a href="{{ route('landing') }}#faq" class="transition hover:text-white">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Kontak Kami</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    <li><a href="mailto:greenlavintalestari@gmail.com" class="transition hover:text-white">greenlavintalestari@gmail.com</a></li>
                    <li><a href="tel:+6285176529820" class="transition hover:text-white">+62 851 7652 9820</a></li>
                    <li>Jl. Braja Emas, Lampung Timur</li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Layanan</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    <li><a href="{{ route('landing') }}#berita" class="transition hover:text-white">Informasi Ibadah</a></li>
                    <li><a href="{{ route('landing') }}#donasi" class="transition hover:text-white">Donasi Pembangunan</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard Admin</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk Pelayan</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-blue-100/70 md:flex-row md:items-center md:justify-between">
            <p>{{ date('Y') }} HKBP Braja Emas. All Rights Reserved.</p>
            <p>Dibuat dengan kasih untuk kemuliaan Tuhan.</p>
        </div>
    </div>
</footer>
