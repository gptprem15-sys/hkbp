<x-layouts.landing>
    @php
        $serviceHighlights = [
            [
                'title' => 'Firman Tuhan',
                'description' => 'Berakar pada Firman Tuhan sebagai dasar kehidupan dan pelayanan.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 5.75A2.75 2.75 0 019.75 3h7.5A2.75 2.75 0 0120 5.75v12.5A2.75 2.75 0 0117.25 21h-7.5A2.75 2.75 0 017 18.25V5.75z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.5 7.5h8M9.5 11h8M9.5 14.5h5.5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6.25v11.5A2.25 2.25 0 006.25 20H7"/>' ,
            ],
            [
                'title' => 'Persekutuan',
                'description' => 'Berakar pada Firman Tuhan sebagai dasar kehidupan dan pelayanan.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 11a3 3 0 116 0 3 3 0 01-6 0zM4.5 18.25a5.75 5.75 0 0111.5 0"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9.25a2.25 2.25 0 112.33 3.8M18.5 18.25a4.6 4.6 0 00-2.46-4.08"/>' ,
            ],
            [
                'title' => 'Pelayanan',
                'description' => 'Berakar pada Firman Tuhan sebagai dasar kehidupan dan pelayanan.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.5l1.55 3.14 3.47.5-2.51 2.44.59 3.45L12 12.5l-3.1 1.63.59-3.45-2.51-2.44 3.47-.5L12 4.5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16.25h10M8.25 19.5h7.5"/>' ,
            ],
            [
                'title' => 'Misi',
                'description' => 'Berakar pada Firman Tuhan sebagai dasar kehidupan dan pelayanan.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v18M6.25 6.5h10.5M4.5 12h15M6.25 17.5h10.5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3.75c-1.7 1.98-2.75 4.89-2.75 8.25S7.3 18.27 9 20.25M15 3.75c1.7 1.98 2.75 4.89 2.75 8.25S16.7 18.27 15 20.25"/>' ,
            ],
        ];

        $donationPoints = [
            [
                'title' => 'Transparan',
                'description' => 'Laporan penggunaan dana disampaikan secara berkala dan terbuka.',
            ],
            [
                'title' => 'Aman',
                'description' => 'Donasi dikelola dengan tanggung jawab dan sistem pencatatan yang rapi.',
            ],
            [
                'title' => 'Berkat',
                'description' => 'Setiap persembahan menjadi bagian nyata dari pekerjaan Tuhan.',
            ],
        ];

        $galleryItems = [
            [
                'title' => 'Bakti Sosial',
                'date' => 'April 2026',
                'badge' => 'Pelayanan',
                'background' => 'linear-gradient(135deg, #ff5f45 0%, #ff7c3d 48%, #f9a13a 100%)',
            ],
            [
                'title' => 'Ibadah Natal',
                'date' => 'Desember 2025',
                'badge' => 'Perayaan',
                'background' => 'linear-gradient(135deg, #0c4aa6 0%, #1f6ed4 52%, #59a5ff 100%)',
            ],
            [
                'title' => 'Renovasi Aula',
                'date' => 'Maret 2026',
                'badge' => 'Pembangunan',
                'background' => 'linear-gradient(135deg, #16355f 0%, #21579c 55%, #5b8fe0 100%)',
            ],
            [
                'title' => 'Sekolah Minggu',
                'date' => 'Februari 2026',
                'badge' => 'Anak',
                'background' => 'linear-gradient(135deg, #0b7f6e 0%, #1ca18d 52%, #8ee0cf 100%)',
            ],
            [
                'title' => 'Persekutuan Pemuda',
                'date' => 'Januari 2026',
                'badge' => 'Komunitas',
                'background' => 'linear-gradient(135deg, #4438ca 0%, #5d4fe1 48%, #9b94ff 100%)',
            ],
        ];

        $newsItems = [
            [
                'category' => 'Ibadah',
                'title' => 'Kebaktian Minggu Keluarga',
                'date' => '12 Mei 2026',
                'read_time' => '7 mins read',
            ],
            [
                'category' => 'Pelayanan',
                'title' => 'Doa Syafaat dan Kunjungan Jemaat',
                'date' => '10 Mei 2026',
                'read_time' => '5 mins read',
            ],
            [
                'category' => 'Komunitas',
                'title' => 'Latihan Koor Menjelang Ibadah Raya',
                'date' => '8 Mei 2026',
                'read_time' => '6 mins read',
            ],
        ];

        $faqs = [
            [
                'question' => 'Bagaimana cara mengetahui jadwal ibadah mingguan?',
                'answer' => 'Jadwal ibadah ditampilkan pada bagian informasi terbaru dan dapat diperbarui setiap minggu oleh pengurus gereja.',
            ],
            [
                'question' => 'Apakah donasi pembangunan tercatat dengan aman?',
                'answer' => 'Ya. Setiap donasi dicatat dan dirangkum dalam laporan pembangunan sehingga jemaat dapat memantau progresnya dengan jelas.',
            ],
            [
                'question' => 'Apakah galeri dan berita bisa diperbarui rutin oleh admin?',
                'answer' => 'Bisa. Struktur landing page ini dibuat modular sehingga konten galeri, berita, dan FAQ dapat diganti dari Blade atau dihubungkan ke data dinamis berikutnya.',
            ],
            [
                'question' => 'Apakah halaman ini sudah responsif untuk mobile?',
                'answer' => 'Sudah. Layout disusun responsif untuk ponsel, tablet, dan desktop dengan penyesuaian grid, spacing, dan menu navigasi.',
            ],
        ];
    @endphp

    <div class="relative overflow-x-hidden bg-white">

        <x-landing-navbar :transparent="true" />

        <main class="relative">
            <section id="beranda" class="pb-14 pt-6 sm:pt-8 md:pb-24">
                <div class="mx-auto max-w-[1260px] px-4 sm:px-6">
                    <div class="relative overflow-hidden bg-[linear-gradient(135deg,#0b56b5_0%,#145ab6_45%,#1a66cd_100%)] px-8 pb-10 pt-28 shadow-[0_40px_90px_rgba(12,62,143,0.22)] sm:px-10 md:pb-28 md:pt-32 lg:px-16 lg:pb-40 lg:pt-36">
                        <div class="absolute -left-24 top-12 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                        <div class="absolute right-[-5rem] top-10 h-72 w-72 rounded-full bg-[#84c2ff]/20 blur-3xl"></div>
                        <div class="absolute bottom-16 left-1/2 h-40 w-2/3 -translate-x-1/2 rounded-full bg-[#103f87]/40 blur-3xl"></div>

                        <div class="relative grid items-center gap-12 lg:grid-cols-[1.02fr_1fr] lg:gap-16">
                            <div class="max-w-[33rem] text-white">
                                <p class="mb-5 text-sm font-medium text-blue-100/80 sm:text-base">HKBP Braja Emas</p>
                                <h1 class="font-display text-[2.6rem] font-semibold leading-[1.12] sm:text-5xl lg:text-[4rem]">
                                    Melayani Tuhan,
                                    <span class="mt-2 block">Bersaksi dalam kasih</span>
                                </h1>
                                <p class="mt-8 max-w-xl text-base leading-8 text-blue-100/90 sm:text-[1.08rem]">
                                    Berakar pada Firman, Bertumbuh dalam kasih, Bedampak bagi sesama.
                                </p>

                                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                                    <a href="#berita" class="inline-flex items-center justify-center gap-3 rounded-xl bg-white px-7 py-4 text-[15px] font-semibold text-[#1b5ab3] shadow-[0_18px_40px_rgba(8,32,75,0.22)] transition hover:-translate-y-0.5 hover:bg-blue-50">
                                        Jadwal Ibadah
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                    <a href="#berita" class="inline-flex items-center justify-center rounded-xl border border-white/35 px-7 py-4 text-[15px] font-semibold text-white transition hover:bg-white/10">
                                        Jadwal Ibadah
                                    </a>
                                </div>
                            </div>

                            <div class="relative lg:pl-2">
                                <div class="relative overflow-hidden rounded-[1.9rem] bg-[#2f78db] shadow-[0_30px_60px_rgba(7,27,67,0.28)]">
                                    <svg viewBox="0 0 720 470" class="block h-full w-full" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="hero-sky" x1="75" y1="53" x2="598" y2="426" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#92c8ff" />
                                                <stop offset="0.46" stop-color="#4b89e5" />
                                                <stop offset="1" stop-color="#173f7f" />
                                            </linearGradient>
                                            <linearGradient id="hero-cloud" x1="158" y1="133" x2="614" y2="230" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="white" stop-opacity="0.36" />
                                                <stop offset="1" stop-color="white" stop-opacity="0.03" />
                                            </linearGradient>
                                            <linearGradient id="hero-wall" x1="194" y1="121" x2="525" y2="366" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#fdfefe" />
                                                <stop offset="1" stop-color="#c1d1eb" />
                                            </linearGradient>
                                            <linearGradient id="hero-tower" x1="361" y1="96" x2="361" y2="375" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#284f95" />
                                                <stop offset="1" stop-color="#0f2b5b" />
                                            </linearGradient>
                                            <linearGradient id="hero-window" x1="0" y1="0" x2="1" y2="1">
                                                <stop stop-color="#f4cb7c" />
                                                <stop offset="1" stop-color="#704113" />
                                            </linearGradient>
                                        </defs>
                                        <rect width="720" height="470" rx="30" fill="url(#hero-sky)" />
                                        <path d="M0 0H720V208C648 176 564 156 467 156C293 156 129 217 0 324V0Z" fill="url(#hero-cloud)" />
                                        <path d="M0 338H720V470H0V338Z" fill="#21416E" />
                                        <path d="M0 387H720V470H0V387Z" fill="#17355C" />
                                        <path d="M145 335C204 299 278 281 360 281C442 281 520 299 578 335V365H145V335Z" fill="#ecf2fb" />
                                        <path d="M175 185L266 125H454L545 185V365H175V185Z" fill="url(#hero-wall)" />
                                        <path d="M208 205H298V365H208V205Z" fill="#edf3fc" />
                                        <path d="M422 205H512V365H422V205Z" fill="#edf3fc" />
                                        <path d="M291 95H429L469 145V365H251V145L291 95Z" fill="url(#hero-tower)" />
                                        <path d="M313 150H408V365H313V150Z" fill="#13366f" />
                                        <path d="M332 231H389V365H332V231Z" fill="#e7c883" />
                                        <path d="M235 192H264V290H235V192Z" fill="url(#hero-window)" />
                                        <path d="M457 192H486V290H457V192Z" fill="url(#hero-window)" />
                                        <path d="M317 178H404V211H317V178Z" fill="#dde7f8" />
                                        <path d="M301 94H421L396 57H327L301 94Z" fill="#335fa7" />
                                        <path d="M362 44V86" stroke="#f0d79a" stroke-width="6" stroke-linecap="round" />
                                        <path d="M349 57H375" stroke="#f0d79a" stroke-width="6" stroke-linecap="round" />
                                        <path d="M302 365L327 279H394L419 365H302Z" fill="#f8faff" />
                                        <path d="M185 306C196 285 211 274 230 274C250 274 265 286 276 306V365H185V306Z" fill="#305f39" />
                                        <path d="M444 306C455 285 470 274 489 274C509 274 524 286 535 306V365H444V306Z" fill="#305f39" />
                                        <path d="M154 365H566" stroke="#d7e3f7" stroke-width="11" stroke-linecap="round" />
                                        <path d="M120 386H601" stroke="#c2d1e9" stroke-width="13" stroke-linecap="round" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div id="tentang-kami" class="scroll-mt-28 mt-14 rounded-[2rem] bg-white p-6 shadow-[0_28px_70px_rgba(15,23,42,0.14)] md:absolute md:bottom-[-4.5rem] md:left-8 md:right-8 md:mt-0 md:px-8 md:py-7 lg:left-14 lg:right-14">
                            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                                @foreach ($serviceHighlights as $highlight)
                                    <article class="flex items-start gap-4">
                                        <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-[#1f63c5] text-white shadow-[0_12px_24px_rgba(31,99,197,0.22)]">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                {!! $highlight['icon'] !!}
                                            </svg>
                                        </div>
                                        <div>
                                            <h2 class="text-[1.05rem] font-semibold text-[#1a5ebd]">{{ $highlight['title'] }}</h2>
                                            <p class="mt-1.5 max-w-[14rem] text-sm leading-6 text-slate-600">{{ $highlight['description'] }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="donasi" class="scroll-mt-28 py-20 sm:py-24 md:pt-28 lg:pt-32">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="overflow-hidden rounded-[2.75rem] bg-[#1f63c5] px-6 py-8 sm:px-10 sm:py-12 lg:px-14">
                        <div class="grid items-center gap-10 lg:grid-cols-[1fr_420px] lg:gap-12">
                            <div class="text-white">
                                <p class="text-sm uppercase tracking-[0.28em] text-blue-100/80">Donasi Renovasi Pembangunan Gereja</p>
                                <h2 class="mt-5 max-w-lg font-display text-3xl font-semibold leading-tight sm:text-4xl">
                                    Bersama Membangun Rumah Tuhan
                                </h2>
                                <p class="mt-6 max-w-2xl text-base leading-8 text-blue-50/90">
                                    Mari bergabung dalam gerakan kasih untuk mendukung pembangunan Gereja HKBP Braja Emas. Setiap kontribusi Anda adalah bagian penting dari pekerjaan Tuhan yang mulia ini.
                                </p>

                                <div class="mt-10 space-y-6">
                                    @foreach ($donationPoints as $point)
                                        <div class="flex items-start gap-4">
                                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white text-[#1f63c5] shadow-[0_10px_25px_rgba(8,24,57,0.18)]">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5.75v12.5M6.75 9.5c0-2.07 2.35-3.75 5.25-3.75s5.25 1.68 5.25 3.75-2.35 3.75-5.25 3.75-5.25 1.68-5.25 3.75 2.35 3.75 5.25 3.75 5.25-1.68 5.25-3.75" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-semibold">{{ $point['title'] }}</h3>
                                                <p class="mt-1 text-sm leading-6 text-blue-100/80">{{ $point['description'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="rounded-[2rem] bg-white p-4 shadow-[0_24px_60px_rgba(8,25,61,0.22)] sm:p-5">
                                <div class="overflow-hidden rounded-[1.5rem] bg-[#ef2d23] px-6 pt-6">
                                    <div class="rounded-[1.25rem] bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-white/90">
                                        Panitia Pembangunan
                                    </div>
                                    <div class="mt-5 flex h-64 items-end justify-center">
                                        <svg viewBox="0 0 240 250" class="h-full w-full max-w-[220px]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <circle cx="120" cy="64" r="38" fill="#FFD5BF" />
                                            <path d="M84 98C84 81.4315 97.4315 68 114 68H126C142.569 68 156 81.4315 156 98V104H84V98Z" fill="#2B2B2B" />
                                            <path d="M75 238C78.7754 177.49 95.6394 144 120 144C144.361 144 161.225 177.49 165 238H75Z" fill="#1F1F1F" />
                                            <path d="M97 147L120 166L143 147" stroke="#FAFAFA" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M81 233H159" stroke="#2B2B2B" stroke-width="12" stroke-linecap="round" />
                                            <path d="M114 63C125.46 63 136.298 58.1647 141.752 50.0439C147.089 42.0974 146.74 31.9988 140.585 24.75C135.801 19.1176 128.511 16 120.892 16C107.246 16 95.7725 24.9523 94.4094 37.9832C85.0252 40.5618 78 49.1468 78 59.5C78 67.3571 82.1858 74.428 88.84 78.4098C93.8716 68.8756 103.885 63 114 63Z" fill="#242424" />
                                            <rect x="147" y="172" width="26" height="26" rx="7" fill="#ED3C2C" />
                                            <path d="M155 184H165M160 179V189" stroke="white" stroke-width="3.5" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="px-2 pb-2 pt-6">
                                    <div class="flex items-center justify-between text-sm font-medium text-slate-500">
                                        <span>Progress Pembangunan</span>
                                        <span>65%</span>
                                    </div>
                                    <div class="mt-4 h-3 rounded-full bg-slate-100">
                                        <div class="h-3 rounded-full bg-[#1f63c5]" style="width: 65%"></div>
                                    </div>

                                    <div class="mt-6 grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-slate-500">Terkumpul</p>
                                            <p class="mt-1 text-2xl font-bold text-slate-900">Rp100.000.000</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm text-slate-500">Target</p>
                                            <p class="mt-1 text-2xl font-bold text-slate-900">Rp1.000.000.000</p>
                                        </div>
                                    </div>

                                    <a href="#faq" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1f63c5] px-5 py-4 text-sm font-semibold text-white transition hover:bg-[#184f9c]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s-6.75-4.35-6.75-10.05A4.2 4.2 0 019.5 6.75c1.14 0 2.18.44 3 1.17a4.15 4.15 0 013-1.17 4.2 4.2 0 014.25 4.2C19.75 16.65 13 21 13 21h-1z" />
                                        </svg>
                                        Donasi Sekarang
                                    </a>

                                    <p class="mt-4 text-center text-xs text-slate-500">
                                        Donasi Anda aman dan dikelola dengan penuh tanggung jawab.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="galeri" class="scroll-mt-28 py-8 sm:py-10">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-[#1f63c5]">Galeri Kegiatan</p>
                            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Momen Iman &amp; Kebersamaan</h2>
                        </div>
                        <a href="#berita" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1f63c5] transition hover:text-[#184f9c]">
                            Lihat Semua
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="rounded-full bg-[#1f63c5] px-4 py-2 text-sm font-semibold text-white">Semua</span>
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-slate-500 shadow-[0_10px_24px_rgba(15,23,42,0.08)]">Natal</span>
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-slate-500 shadow-[0_10px_24px_rgba(15,23,42,0.08)]">Pembangunan</span>
                    </div>

                    <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
                        @foreach ($galleryItems as $item)
                            <article class="group">
                                <div class="overflow-hidden rounded-[1.6rem] bg-white p-3 shadow-[0_18px_40px_rgba(15,23,42,0.09)] transition duration-300 group-hover:-translate-y-1">
                                    <div class="relative overflow-hidden rounded-[1.25rem] p-5 text-white" style="background: {{ $item['background'] }};">
                                        <div class="flex items-center justify-between">
                                            <span class="rounded-full bg-white/20 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em]">{{ $item['badge'] }}</span>
                                            <svg class="h-5 w-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2 1.586-1.586a2 2 0 012.828 0L20 14" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 8h.01" />
                                            </svg>
                                        </div>
                                        <div class="mt-12 flex h-28 items-end justify-between">
                                            <div class="space-y-2">
                                                <div class="h-3 w-16 rounded-full bg-white/30"></div>
                                                <div class="h-3 w-24 rounded-full bg-white/30"></div>
                                            </div>
                                            <div class="h-20 w-20 rounded-[1.4rem] border border-white/25 bg-white/10"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-1 pt-4">
                                    <h3 class="text-base font-semibold text-slate-900">{{ $item['title'] }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $item['date'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="berita" class="scroll-mt-28 py-20 sm:py-24">
                <div class="bg-[#edf3fb] py-16 sm:py-20">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="grid gap-10 xl:grid-cols-[1.3fr_360px]">
                            <div>
                                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-[#1f63c5]">Berita &amp; Aktivitas</p>
                                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Informasi Terbaru</h2>
                                    </div>
                                    <a href="#faq" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1f63c5] transition hover:text-[#184f9c]">
                                        Lihat Semua
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                    @foreach ($newsItems as $news)
                                        <article class="overflow-hidden rounded-[1.6rem] bg-white shadow-[0_18px_40px_rgba(15,23,42,0.09)]">
                                            <div class="bg-gradient-to-r from-[#ff6249] via-[#ff7560] to-[#f5b16e] p-5 text-white">
                                                <div class="flex items-start justify-between gap-4">
                                                    <div>
                                                        <span class="inline-flex rounded-full bg-white/20 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em]">
                                                            {{ $news['category'] }}
                                                        </span>
                                                        <p class="mt-4 max-w-[14rem] text-sm leading-6 text-white/90">
                                                            Pedoman, penguatan iman, dan pelayanan untuk jemaat.
                                                        </p>
                                                    </div>
                                                    <div class="h-20 w-20 rounded-[1.25rem] border border-white/20 bg-white/10"></div>
                                                </div>
                                            </div>
                                            <div class="p-5">
                                                <p class="text-sm font-semibold text-[#1f63c5]">{{ $news['category'] }}</p>
                                                <h3 class="mt-2 text-lg font-semibold leading-7 text-slate-900">{{ $news['title'] }}</h3>
                                                <p class="mt-3 text-sm text-slate-500">{{ $news['date'] }} &middot; {{ $news['read_time'] }}</p>
                                                <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-4">
                                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#1f63c5] text-sm font-bold text-white">DP</div>
                                                    <p class="text-sm text-slate-600">Daniel Pamungkas</p>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>

                            <aside class="rounded-[2rem] bg-[#1f63c5] p-8 text-white shadow-[0_22px_48px_rgba(15,23,42,0.15)] sm:p-10">
                                <div class="space-y-8">
                                    <div class="h-12 w-12 rounded-2xl bg-white/10"></div>
                                    <blockquote class="font-display text-2xl leading-10">
                                        "Demikianlah kamu bukan lagi orang asing dan pendatang, melainkan kawan sewarga dari orang-orang kudus dan anggota-anggota keluarga Allah."
                                    </blockquote>
                                    <p class="text-lg font-semibold text-blue-100">Efesus 2:19</p>
                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
            </section>

            <section id="faq" class="scroll-mt-28 pb-20 pt-6 sm:pb-24">
                <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Pertanyaan Umum Jemaat</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-slate-500 sm:text-base">
                        Kami merangkum pertanyaan yang paling sering diajukan agar informasi seputar ibadah, kegiatan, dan donasi lebih mudah dipahami.
                    </p>

                    <div class="mt-10 space-y-4 text-left">
                        @foreach ($faqs as $faq)
                            <details class="group overflow-hidden rounded-2xl bg-white shadow-[0_14px_34px_rgba(15,23,42,0.08)]">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 text-sm font-semibold text-slate-900 sm:text-base">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="px-6 pb-6 pt-1 text-sm leading-7 text-slate-600 sm:text-base">
                                    {{ $faq['answer'] }}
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
