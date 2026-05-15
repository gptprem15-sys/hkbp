@props(['transparent' => false])

<nav
    x-data="{ mobileOpen: false }"
    class="fixed inset-x-0 top-0 z-50 w-full bg-[#1551a2]/95 shadow-[0_10px_32px_rgba(8,25,61,0.18)] backdrop-blur-md"
>
    <div class="mx-auto flex h-[72px] max-w-[1260px] items-center justify-between px-4 sm:px-6 lg:px-8">
        {{-- Logo --}}
        <a href="{{ route('landing') }}" class="flex items-center gap-3 text-white">
            @php $churchLogo = \App\Models\SiteSetting::get('church_logo'); @endphp
            <div class="flex h-11 w-11 items-center justify-center rounded-full border border-white/25 bg-white/10 overflow-hidden">
                @if($churchLogo)
                    <img src="{{ asset('storage/' . $churchLogo) }}" alt="Logo HKBP" class="h-full w-full object-cover bg-white">
                @else
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v18M8 6.5h8M6.5 12h11M8 17.5h8" />
                        <circle cx="12" cy="12" r="8.25" stroke-width="1.4" opacity="0.5" />
                    </svg>
                @endif
            </div>
            <div>
                <p class="text-sm font-semibold leading-4">HKBP</p>
                <p class="text-sm leading-4 text-blue-100/90">Braja Emas</p>
            </div>
        </a>

        {{-- Desktop Nav Links --}}
        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'border-b-2 border-white text-white' : 'text-blue-100/90 hover:text-white' }} px-1 pb-1 text-sm font-medium transition">Beranda</a>
            <a href="{{ route('landing.about') }}" class="{{ request()->routeIs('landing.about') ? 'border-b-2 border-white text-white' : 'text-blue-100/90 hover:text-white' }} px-1 pb-1 text-sm font-medium transition">Tentang Kami</a>
            <a href="{{ route('landing.gallery') }}" class="{{ request()->routeIs('landing.gallery') ? 'border-b-2 border-white text-white' : 'text-blue-100/90 hover:text-white' }} px-1 pb-1 text-sm font-medium transition">Galeri</a>
            <a href="{{ route('landing.posts') }}" class="{{ request()->routeIs('landing.posts') ? 'border-b-2 border-white text-white' : 'text-blue-100/90 hover:text-white' }} px-1 pb-1 text-sm font-medium transition">Berita</a>
        </div>

        {{-- Desktop Actions --}}
        <div class="hidden items-center gap-3 md:flex">
            @auth
                {{-- <a href="{{ route('dashboard') }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                    Dashboard
                </a> --}}
            @endauth
            <a href="{{ route('landing') }}#donasi" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-[#1c56ab] transition hover:bg-blue-50">
                Berikan Bantuan
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s-6.75-4.35-6.75-10.05A4.2 4.2 0 019.5 6.75c1.14 0 2.18.44 3 1.17a4.15 4.15 0 013-1.17 4.2 4.2 0 014.25 4.2C19.75 16.65 13 21 13 21h-1z" />
                </svg>
            </a>
        </div>

        {{-- Mobile Hamburger --}}
        <button @click="mobileOpen = !mobileOpen" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white md:hidden">
            <svg x-show="!mobileOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-white/10 bg-[#1551a2] md:hidden"
    >
        <div class="mx-auto max-w-[1260px] px-4 py-4 sm:px-6">
            <div class="flex flex-col gap-2">
                <a @click="mobileOpen = false" href="{{ route('landing') }}" class="rounded-xl px-4 py-3 text-sm font-medium text-white hover:bg-white/10">Beranda</a>
                <a @click="mobileOpen = false" href="{{ route('landing.about') }}" class="rounded-xl px-4 py-3 text-sm font-medium text-white hover:bg-white/10">Tentang Kami</a>
                <a @click="mobileOpen = false" href="{{ route('landing.gallery') }}" class="rounded-xl px-4 py-3 text-sm font-medium text-white hover:bg-white/10">Galeri</a>
                <a @click="mobileOpen = false" href="{{ route('landing.posts') }}" class="rounded-xl px-4 py-3 text-sm font-medium text-white hover:bg-white/10">Berita</a>
                @auth
                    {{-- <a @click="mobileOpen = false" href="{{ route('dashboard') }}" class="mt-2 rounded-xl border border-white/20 px-4 py-3 text-center text-sm font-semibold text-white">
                        Dashboard
                    </a> --}}
                @else
                    <a @click="mobileOpen = false" href="{{ route('login') }}" class="mt-2 rounded-xl border border-white/20 px-4 py-3 text-center text-sm font-semibold text-white">
                        Masuk Pelayan
                    </a>
                @endauth
                <a @click="mobileOpen = false" href="{{ route('landing') }}#donasi" class="rounded-xl bg-white px-4 py-3 text-center text-sm font-semibold text-[#1c56ab]">
                    Berikan Bantuan
                </a>
            </div>
        </div>
    </div>
</nav>
