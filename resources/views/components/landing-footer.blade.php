<footer class="bg-[#133d7b] text-white">
    <div class="mx-auto max-w-7xl px-4 pt-16 pb-24 sm:px-6 sm:pb-20 lg:px-8 lg:pb-16">
        <div class="grid gap-12 md:grid-cols-[1.3fr_0.8fr_0.9fr_0.9fr]">
            @php $churchLogo = \App\Models\SiteSetting::get('church_logo'); @endphp
            <div>
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 overflow-hidden">
                        @if($churchLogo)
                            <img src="{{ asset('storage/' . $churchLogo) }}" alt="Logo HKBP" class="h-full w-full object-cover bg-white">
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v18M8 6.5h8M6.5 12h11M8 17.5h8" />
                                <circle cx="12" cy="12" r="8.25" stroke-width="1.4" opacity="0.55" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-semibold leading-4">{{ \App\Models\SiteSetting::get('site_name', 'HKBP') }}</p>
                        <p class="text-sm leading-4 text-blue-100/90">{{ \App\Models\SiteSetting::get('site_tagline', 'Braja Emas') }}</p>
                    </div>
                </a>

                <p class="mt-5 max-w-sm text-sm leading-7 text-blue-100/80">
                    {{ \App\Models\SiteSetting::get('site_description', 'HKBP Braja Emas adalah bagian dari gereja Huria Kristen Batak Protestan yang berkomitmen untuk memuliakan Tuhan dan melayani sesama.') }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if($fb = \App\Models\SiteSetting::get('social_facebook'))
                    <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if($ig = \App\Models\SiteSetting::get('social_instagram'))
                    <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    @endif
                    @if($yt = \App\Models\SiteSetting::get('social_youtube'))
                    <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.377.55a3.016 3.016 0 0 0-2.122 2.136C0 8.07 0 12 0 12s0 3.93.501 5.814a3.016 3.016 0 0 0 2.122 2.136C4.495 20.5 12 20.5 12 20.5s7.505 0 9.377-.55a3.016 3.016 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    @endif
                    @if($tw = \App\Models\SiteSetting::get('social_twitter'))
                    <a href="{{ $tw }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.005 4.15H5.059z"/></svg>
                    </a>
                    @endif
                    @if($tk = \App\Models\SiteSetting::get('social_tiktok'))
                    <a href="{{ $tk }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-blue-50 transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v8.12c0 2.26-.64 4.54-1.93 6.36-1.57 2.21-4.14 3.58-6.89 3.82-2.73.23-5.5-.33-7.55-1.92-2.13-1.64-3.41-4.15-3.59-6.81-.19-2.75.83-5.54 2.72-7.39 1.73-1.68 4.1-2.6 6.54-2.58v4.01c-1.17-.03-2.35.32-3.29 1.05-.96.75-1.54 1.88-1.65 3.08-.13 1.34.39 2.71 1.29 3.65 1.05 1.1 2.65 1.55 4.1 1.25 1.48-.3 2.7-1.4 3.12-2.85.19-.66.28-1.34.28-2.02V.02h3.04z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Navigasi</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    <li><a href="{{ route('landing') }}" class="transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('landing.about') }}" class="transition hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('landing.gallery') }}" class="transition hover:text-white">Galeri</a></li>
                    <li><a href="{{ route('landing.posts') }}" class="transition hover:text-white">Berita</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Kontak Kami</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    @if($email = \App\Models\SiteSetting::get('contact_email'))
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $email }}" class="transition hover:text-white">{{ $email }}</a>
                        </li>
                    @endif
                    @if($wa = \App\Models\SiteSetting::get('contact_whatsapp'))
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $wa) }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">{{ $wa }}</a>
                        </li>
                    @elseif($phone = \App\Models\SiteSetting::get('contact_phone'))
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="transition hover:text-white">{{ $phone }}</a>
                        </li>
                    @endif
                    
                    @php
                        $address = \App\Models\SiteSetting::get('contact_address');
                        $city = \App\Models\SiteSetting::get('church_city');
                        $province = \App\Models\SiteSetting::get('church_province');
                        $fullAddress = collect([$address, $city, $province])->filter()->implode(', ');
                    @endphp
                    @if($fullAddress)
                        <li class="flex gap-2">
                            <svg class="h-4 w-4 shrink-0 mt-1 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="leading-relaxed">{{ $fullAddress }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-100/80">Layanan</h3>
                <ul class="mt-5 space-y-3 text-sm text-blue-100/80">
                    <li><a href="{{ route('landing') }}#berita" class="transition hover:text-white">Informasi Ibadah</a></li>
                    <li><a href="{{ route('landing') }}#donasi" class="transition hover:text-white">Donasi Pembangunan</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-8 text-center text-sm text-blue-100/70 md:flex-row md:items-center md:justify-between md:text-left">
            <p>{!! \App\Models\SiteSetting::get('footer_text') ?: '&copy; ' . date('Y') . ' ' . \App\Models\SiteSetting::get('site_name', 'HKBP Braja Emas') . '. All Rights Reserved.' !!}</p>
            <p>Dibuat dengan kasih untuk kemuliaan Tuhan.</p>
        </div>
    </div>
</footer>
