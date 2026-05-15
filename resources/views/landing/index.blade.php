<x-layouts.landing>
    @php
        $donationPoints = [
            ['title' => 'Transparan', 'description' => 'Laporan penggunaan dana disampaikan secara berkala dan terbuka.'],
            ['title' => 'Aman', 'description' => 'Donasi dikelola dengan tanggung jawab dan sistem pencatatan yang rapi.'],
            ['title' => 'Berkat', 'description' => 'Setiap persembahan menjadi bagian nyata dari pekerjaan Tuhan.'],
        ];
    @endphp

    <div class="relative overflow-x-hidden bg-white">

        <x-landing-navbar :transparent="true" />

        <main class="relative">
            <section id="beranda" class="relative bg-[#1459a8] pb-[7.5rem] pt-24 sm:pt-28 md:pb-[9.5rem] md:pt-32 lg:pb-[10.5rem] lg:pt-36">
                <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
                    <div class="relative grid items-center gap-8 sm:gap-10 lg:grid-cols-[0.95fr_1fr] lg:gap-16">
                        <div class="max-w-[36rem] text-white">
                            <p class="mb-3 text-xs font-medium text-blue-100/85 sm:mb-4 sm:text-sm">{{ $hero?->subtitle ?? 'HKBP Braja Emas' }}</p>
                            <h1 class="text-[1.75rem] font-bold leading-[1.15] sm:text-[2.5rem] md:text-[3rem] lg:text-[3.5rem]">
                                {!! nl2br(e($hero?->title ?? 'Melayani Tuhan, Bersaksi dalam kasih')) !!}
                            </h1>
                            <p class="mt-4 max-w-[34rem] text-[13px] leading-6 text-blue-100/85 sm:mt-6 sm:text-[15px] sm:leading-7">
                                {{ $hero?->description ?? 'Berakar pada Firman, Bertumbuh dalam kasih, Berdampak bagi sesama.' }}
                            </p>

                            <div class="mt-6 flex flex-row gap-3 sm:mt-8">
                                <a href="{{ $hero?->cta_url ?? route('landing.about') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-5 py-3 text-[13px] font-bold text-[#1b5ab3] shadow-[0_18px_40px_rgba(8,32,75,0.18)] transition hover:-translate-y-0.5 hover:bg-blue-50 sm:px-7 sm:py-3.5 sm:text-sm">
                                    {{ $hero?->cta_text ?? 'Tentang Kami' }}
                                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <a href="{{ $hero?->cta_url_secondary ?? '#berita' }}" class="inline-flex items-center justify-center rounded-md border border-white/45 px-5 py-3 text-[13px] font-bold text-white transition hover:bg-white/10 sm:px-7 sm:py-3.5 sm:text-sm">
                                    {{ $hero?->cta_text_secondary ?? 'Jadwal Ibadah' }}
                                </a>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="relative overflow-hidden rounded-2xl bg-[#2f78db] shadow-[0_30px_60px_rgba(7,27,67,0.22)] sm:rounded-[1.8rem]">
                                <img src="{{ $hero && $hero->image ? asset('storage/' . $hero->image) : asset('images/landing/hero-church.jpg') }}" alt="Gedung HKBP Braja Emas" class="aspect-[603/398] h-full w-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Service Highlights - overlapping at bottom of hero --}}
                <div class="absolute bottom-0 left-0 right-0 translate-y-1/2 px-3 sm:px-6 lg:px-8">
                    <div id="tentang-kami" class="scroll-mt-28 mx-auto max-w-[1100px] rounded-xl bg-white px-4 py-4 shadow-[0_16px_40px_rgba(15,23,42,0.10)] sm:rounded-2xl sm:px-5 sm:py-5 md:px-7 md:py-6">
                        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4 xl:gap-0 xl:divide-x xl:divide-slate-200/80">
                            @foreach ($highlights as $highlight)
                                <article class="flex items-start gap-2.5 sm:gap-3.5 xl:px-5 xl:first:pl-0 xl:last:pr-0">
                                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#1a5ebd] text-white sm:h-10 sm:w-10">
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            {!! $highlight->icon_svg !!}
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="text-[11px] font-bold text-[#1a5ebd] sm:text-[13px]">{{ $highlight->title }}</h2>
                                        <p class="mt-0.5 text-[10px] leading-[1.5] text-slate-500 sm:mt-1 sm:text-[12px] sm:leading-[1.55]">{{ $highlight->description }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>



            <section id="donasi" class="scroll-mt-28 pt-24 pb-16 sm:pt-28 sm:pb-20 md:pt-32 lg:pt-36">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="overflow-hidden rounded-2xl bg-[#1769c8] px-5 py-8 sm:rounded-[2.25rem] sm:px-10 sm:py-12 lg:px-16 lg:py-16">
                        <div class="grid items-center gap-8 sm:gap-10 lg:grid-cols-[1fr_520px] lg:gap-14">
                            <div class="text-white">
                                <p class="text-xs font-medium text-blue-100/85 sm:text-sm">Dukungan Renovasi Gereja</p>
                                <h2 class="mt-3 max-w-lg text-xl font-bold leading-snug sm:mt-4 sm:text-2xl md:text-[2.15rem] md:leading-[1.3]">
                                    Bersama Merawat<br class="hidden sm:block"> Rumah Tuhan
                                </h2>
                                <p class="mt-4 max-w-2xl text-[13px] leading-6 text-blue-50/90 sm:mt-5 sm:text-[15px] sm:leading-7">
                                    Mari ambil bagian dalam renovasi Gereja HKBP Braja Emas agar rumah ibadah ini tetap nyaman, aman, dan layak digunakan untuk ibadah serta pelayanan bagi jemaat dan generasi mendatang.
                                </p>

                                <div class="mt-8 space-y-4">
                                    @foreach ($donationPoints as $point)
                                        <div class="flex items-start gap-4">
                                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-white text-[#1769c8] shadow-[0_10px_25px_rgba(8,24,57,0.18)]">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5.75v12.5M6.75 9.5c0-2.07 2.35-3.75 5.25-3.75s5.25 1.68 5.25 3.75-2.35 3.75-5.25 3.75-5.25 1.68-5.25 3.75 2.35 3.75 5.25 3.75 5.25-1.68 5.25-3.75" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-[15px] font-bold">{{ $point['title'] }}</h3>
                                                <p class="mt-1 text-[13px] leading-6 text-blue-100/85">{{ $point['description'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-[1.5rem] bg-white p-4 shadow-[0_24px_60px_rgba(8,25,61,0.22)] sm:p-5">
                                <div class="overflow-hidden rounded-[1rem] bg-[#073f87]">
                                    <img src="{{ asset('storage/gallery/V9zKq901wE2FFVCGumBsCQnLVX3h2ViLwh7Ex9RL.jpeg') }}" alt="Renovasi Gereja HKBP Braja Emas" class="aspect-[548/292] h-full w-full object-cover">
                                </div>

                                <div class="px-2 pb-2 pt-5">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1769c8]">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-[14px] font-bold text-[#1769c8]">Renovasi untuk Kenyamanan Ibadah Bersama</p>
                                            <p class="mt-1 text-[12px] leading-relaxed text-slate-500">Pembaruan keramik, kursi ibadah, plafon gereja, serta fasilitas pendukung demi kenyamanan ibadah bersama.</p>
                                        </div>
                                    </div>

                                    <a href="{{ asset('storage/media/0xBa6lKxasMauyVJ4HJcph4AAgCLKMjiempfdjyN.pdf') }}" target="_blank" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#1769c8] px-5 py-4 text-sm font-semibold text-white transition hover:bg-[#1459a8]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download Proposal
                                    </a>

                                    <p class="mt-4 text-center text-xs text-slate-500">
                                        Dukungan Anda aman dan dikelola dengan penuh tanggung jawab.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="galeri" class="scroll-mt-28 py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#1a5ebd]">Galeri Kegiatan</p>
                            <h2 class="mt-2.5 text-xl font-bold tracking-tight text-slate-900 sm:text-[2rem]">Momen Iman &amp; Kebersamaan</h2>
                        </div>
                        <a href="{{ route('landing.gallery') }}" class="inline-flex shrink-0 items-center gap-1.5 text-[12px] font-semibold text-[#1f63c5] transition hover:text-[#184f9c] sm:gap-2 sm:text-sm">
                            Lihat Semua
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($galleryItems as $item)
                            <a href="{{ route('landing.gallery.detail', $item->slug) }}" class="flex flex-col h-full group">
                                <div class="relative block overflow-hidden rounded-lg bg-white shadow-[0_14px_30px_rgba(15,23,42,0.08)] transition duration-300 group-hover:-translate-y-1 group-hover:shadow-[0_18px_36px_rgba(15,23,42,0.14)] shrink-0">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="aspect-[270/143] w-full object-cover transition duration-500 group-hover:scale-105">
                                    <span class="absolute right-2 bottom-2 flex items-center gap-1 rounded-full bg-black/60 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $item->images_count }}
                                    </span>
                                </div>
                                <div class="pt-4 flex flex-col flex-grow text-left">
                                    <p class="text-[13px] font-semibold text-[#1f63c5]">{{ $item->category?->name ?? 'Galeri' }}</p>
                                    <div class="mt-1.5 block">
                                        <h3 class="text-[15px] font-bold leading-6 text-slate-900 group-hover:text-[#1f63c5] transition line-clamp-3">{{ $item->title }}</h3>
                                    </div>
                                    <p class="mt-1 text-[13px] text-slate-500">{{ $item->date_label }} <span class="px-2">&middot;</span> {{ $item->images_count }} Foto</p>
                                    <div class="mt-auto flex items-center gap-2 border-b border-slate-300/70 pb-5 pt-8">
                                        <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#1f63c5] group-hover:gap-2 transition-all">
                                            Lihat Detail
                                            <svg class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="jadwal-ibadah" class="scroll-mt-28 py-16 sm:py-20 md:pt-24 lg:pt-28 relative bg-[#edf5ff]">
                <div class="absolute inset-0 z-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] opacity-30"></div>

                <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
                        <div class="flex items-center justify-center gap-3 mb-4">
                            <div class="h-px w-10 bg-blue-200"></div>
                            <svg class="h-6 w-6 text-[#1769c8]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L1 12h3v9h6v-6h4v6h6v-9h3L12 2zm0 2.8L19.2 12H18v7h-2v-6H8v6H6v-7H4.8L12 4.8z"/>
                                <path d="M12 4V1h2v3z"/>
                            </svg>
                            <div class="h-px w-10 bg-blue-200"></div>
                        </div>
                        <h2 class="text-3xl font-bold tracking-tight text-[#0a3270] sm:text-4xl lg:text-[2.5rem]">
                            Jadwal Ibadah
                        </h2>
                        <p class="mt-4 text-[15px] leading-relaxed text-slate-500">
                            Mari datang dan bersekutu bersama dalam kasih Tuhan.
                        </p>
                    </div>

                    <div class="grid overflow-hidden rounded-2xl lg:grid-cols-[45%_55%]">

                        {{-- Left Side: Image & Quote --}}
                        <div class="relative min-h-[300px] lg:min-h-full">
                            <img src="{{ asset('storage/media/COTR7gGQtAkfn2cajynelod0jF6K49KH6PVB4N3E.png') }}" alt="Jadwal Ibadah HKBP" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

                            <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                                <svg class="mb-4 h-8 w-8 text-blue-400 opacity-90" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>
                                <p class="text-lg font-medium italic leading-relaxed text-white sm:text-xl md:text-2xl" style="font-family: Georgia, serif;">
                                    "Bersekutulah dalam kasih,<br>bertumbuh dalam iman,<br>dan menjadi berkat<br>bagi sesama."
                                </p>
                            </div>
                        </div>

                        {{-- Right Side: Info --}}
                        <div class="px-6 py-10 sm:px-10 sm:py-12 lg:p-14 flex flex-col justify-center">

                            <div class="space-y-8">
                                {{-- Item 1: Title --}}
                                <div class="flex items-center gap-5 border-b border-slate-100 pb-6">
                                    <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1769c8]">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                             <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1-11v6h2v-6h-2zm0-4v2h2V7h-2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-[#0a3270] sm:text-2xl">Ibadah Umum Minggu</h3>
                                    </div>
                                </div>

                                {{-- Item 2: Time --}}
                                <div class="flex items-center gap-5 border-b border-slate-100 pb-6">
                                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-slate-50 text-[#1769c8]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-lg font-bold text-[#0a3270]">10:00 WIB</p>
                                    </div>
                                </div>

                                {{-- Item 3: Location --}}
                                <div class="flex items-center gap-5">
                                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-slate-50 text-[#1769c8]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-lg font-bold text-[#0a3270]">HKBP Braja Emas</p>
                                    </div>
                                </div>
                            </div>

                            <p class="mt-8 text-[14px] leading-relaxed text-slate-500">
                                Mari bersekutu bersama dalam pujian, doa, dan firman Tuhan setiap hari Minggu.
                            </p>

                            <div class="mt-8">
                                <a href="https://maps.google.com/?q=HKBP+Braja+Emas" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#2f78db] px-6 py-3 text-[14px] font-semibold text-white transition hover:bg-[#1a5ebd] shadow-sm">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                         <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                    </svg>
                                    Lihat Lokasi
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <section id="berita" class="scroll-mt-28">
                <div class="bg-[#edf5ff] py-16 sm:py-20">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="w-full">
                            <div>
                                <div class="flex items-end justify-between gap-4">
                                    <div>
                                        <p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#1a5ebd]">Berita &amp; Aktivitas</p>
                                        <h2 class="mt-2.5 text-xl font-bold tracking-tight text-slate-900 sm:text-[2rem]">Informasi Terbaru</h2>
                                    </div>
                                    <a href="{{ route('landing.posts') }}" class="inline-flex shrink-0 items-center gap-1.5 text-[12px] font-semibold text-[#1f63c5] transition hover:text-[#184f9c] sm:gap-2 sm:text-sm">
                                        Lihat Semua
                                        <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($posts as $post)
                                        <article class="flex flex-col h-full">
                                            <a href="{{ route('landing.post', $post->slug) }}" class="block overflow-hidden rounded-lg bg-white shadow-[0_14px_30px_rgba(15,23,42,0.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.14)] cursor-pointer shrink-0">
                                                <img src="{{ asset($post->featured_image ? 'storage/' . $post->featured_image : 'images/landing/news-card.jpg') }}" alt="{{ $post->title }}" class="aspect-[270/143] w-full object-cover">
                                            </a>
                                            <div class="pt-4 flex flex-col flex-grow">
                                                <p class="text-[13px] font-semibold text-[#1f63c5]">{{ $post->category?->name ?? 'Berita' }}</p>
                                                <a href="{{ route('landing.post', $post->slug) }}" class="mt-1.5 block">
                                                    <h3 class="text-[15px] font-bold leading-6 text-slate-900 cursor-pointer hover:text-[#1f63c5] transition line-clamp-3">{{ $post->title }}</h3>
                                                </a>
                                                <p class="mt-1 text-[13px] text-slate-500">{{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }} <span class="px-2">&middot;</span> {{ $post->read_time ?? '3 menit' }}</p>
                                                <div class="mt-auto flex items-center gap-3 border-b border-slate-300/70 pb-5 pt-8">
                                                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-[10px] font-bold text-blue-600">{{ strtoupper(substr($post->author?->name ?? 'A', 0, 1)) }}</div>
                                                    <p class="text-sm font-semibold text-[#1f63c5] truncate">{{ $post->author?->name ?? 'Admin' }}</p>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="faq" class="scroll-mt-28 py-[4.5rem] sm:py-[5.5rem]">
                <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Q&amp;A</p>
                    <h2 class="mt-4 text-2xl font-bold text-[#0b326f] sm:text-3xl">Pertanyaan Umum Jemaat</h2>
                    <p class="mx-auto mt-3 max-w-3xl text-[13px] leading-6 text-slate-500">
                        Kami merangkum informasi yang paling sering ditanyakan seputar ibadah, pelayanan, kegiatan jemaat, dan pembangunan HKBP Braja Emas.
                    </p>

                    <div class="mx-auto mt-8 max-w-3xl space-y-2.5 text-left">
                        @foreach ($faqs as $faq)
                            <details class="group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:border-[#1473e6]/30">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-3 text-[13px] font-semibold text-[#0b326f] sm:px-5">
                                    <span>{{ $faq->question }}</span>
                                    <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1473e6] transition group-open:rotate-180">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="px-4 pb-4 pt-0 text-[12px] leading-relaxed text-slate-500 sm:px-5">
                                    {{ $faq->answer }}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <x-landing-footer />
    </div>
</x-layouts.landing>
