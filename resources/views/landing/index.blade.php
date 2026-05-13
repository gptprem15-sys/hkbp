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
                'date' => 'Maret 2024',
                'image' => 'images/landing/gallery-bhakti.jpg',
            ],
            [
                'title' => 'Bakti Sosial',
                'date' => 'Maret 2024',
                'image' => 'images/landing/gallery-bhakti.jpg',
            ],
            [
                'title' => 'Bakti Sosial',
                'date' => 'Maret 2024',
                'image' => 'images/landing/gallery-bhakti.jpg',
            ],
            [
                'title' => 'Bakti Sosial',
                'date' => 'Maret 2024',
                'image' => 'images/landing/gallery-bhakti.jpg',
            ],
            [
                'title' => 'Bakti Sosial',
                'date' => 'Maret 2024',
                'image' => 'images/landing/gallery-bhakti.jpg',
            ],
        ];

        $newsItems = [
            [
                'category' => 'Ibadah',
                'title' => 'Kebaktian Minggu Paskah',
                'date' => '25 September 2025',
                'read_time' => '7 mins read',
                'image' => 'images/landing/news-card.jpg',
            ],
            [
                'category' => 'Ibadah',
                'title' => 'Kebaktian Minggu Paskah',
                'date' => '25 September 2025',
                'read_time' => '7 mins read',
                'image' => 'images/landing/news-card.jpg',
            ],
            [
                'category' => 'Ibadah',
                'title' => 'Kebaktian Minggu Paskah',
                'date' => '25 September 2025',
                'read_time' => '7 mins read',
                'image' => 'images/landing/news-card.jpg',
            ],
        ];

        $faqs = [
            [
                'question' => 'Apa itu HKBP Braja Emas?',
                'answer' => 'HKBP Braja Emas adalah jemaat gereja Huria Kristen Batak Protestan yang melayani umat melalui ibadah, persekutuan, pembinaan iman, dan pelayanan kasih.',
            ],
            [
                'question' => 'Kapan jadwal ibadah di HKBP Braja Emas?',
                'answer' => 'Jadwal ibadah dapat dilihat melalui bagian informasi terbaru dan akan diperbarui sesuai kegiatan pelayanan jemaat.',
            ],
            [
                'question' => 'Apa saja kegiatan pelayanan yang tersedia?',
                'answer' => 'Kegiatan pelayanan meliputi ibadah minggu, sekolah minggu, persekutuan, pelayanan kategorial, kunjungan jemaat, kegiatan sosial, dan pelayanan pembangunan gereja.',
            ],
            [
                'question' => 'Bagaimana cara mendukung pembangunan gereja?',
                'answer' => 'Jemaat dan simpatisan dapat mendukung melalui doa, partisipasi dalam kegiatan, dan donasi pembangunan yang dikelola secara bertanggung jawab.',
            ],
        ];
    @endphp

    <div class="relative overflow-x-hidden bg-white">

        <x-landing-navbar :transparent="true" />

        <main class="relative">
            <section id="beranda" class="relative bg-[#1459a8] pb-[7.5rem] pt-24 sm:pt-28 md:pb-[9.5rem] md:pt-32 lg:pb-[10.5rem] lg:pt-36">
                <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
                    <div class="relative grid items-center gap-8 sm:gap-10 lg:grid-cols-[0.95fr_1fr] lg:gap-16">
                        <div class="max-w-[36rem] text-white">
                            <p class="mb-3 text-xs font-medium text-blue-100/85 sm:mb-4 sm:text-sm">HKBP Braja Emas</p>
                            <h1 class="text-[1.75rem] font-bold leading-[1.15] sm:text-[2.5rem] md:text-[3rem] lg:text-[3.5rem]">
                                Melayani Tuhan,
                                <span class="mt-1 block sm:mt-2">Bersaksi dalam kasih</span>
                            </h1>
                            <p class="mt-4 max-w-[34rem] text-[13px] leading-6 text-blue-100/85 sm:mt-6 sm:text-[15px] sm:leading-7">
                                Berakar pada Firman, Bertumbuh dalam kasih, Berdampak bagi sesama.
                            </p>

                            <div class="mt-6 flex flex-row gap-3 sm:mt-8">
                                <a href="#berita" class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-5 py-3 text-[13px] font-bold text-[#1b5ab3] shadow-[0_18px_40px_rgba(8,32,75,0.18)] transition hover:-translate-y-0.5 hover:bg-blue-50 sm:px-7 sm:py-3.5 sm:text-sm">
                                    Jadwal Ibadah
                                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <a href="#berita" class="inline-flex items-center justify-center rounded-md border border-white/45 px-5 py-3 text-[13px] font-bold text-white transition hover:bg-white/10 sm:px-7 sm:py-3.5 sm:text-sm">
                                    Jadwal Ibadah
                                </a>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="relative overflow-hidden rounded-2xl bg-[#2f78db] shadow-[0_30px_60px_rgba(7,27,67,0.22)] sm:rounded-[1.8rem]">
                                <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="Gedung HKBP Braja Emas" class="aspect-[603/398] h-full w-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Service Highlights - overlapping at bottom of hero --}}
                <div class="absolute bottom-0 left-0 right-0 translate-y-1/2 px-3 sm:px-6 lg:px-8">
                    <div id="tentang-kami" class="scroll-mt-28 mx-auto max-w-[1100px] rounded-xl bg-white px-4 py-4 shadow-[0_16px_40px_rgba(15,23,42,0.10)] sm:rounded-2xl sm:px-5 sm:py-5 md:px-7 md:py-6">
                        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-4 xl:gap-0 xl:divide-x xl:divide-slate-200/80">
                            @foreach ($serviceHighlights as $highlight)
                                <article class="flex items-start gap-2.5 sm:gap-3.5 xl:px-5 xl:first:pl-0 xl:last:pr-0">
                                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#1a5ebd] text-white sm:h-10 sm:w-10">
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            {!! $highlight['icon'] !!}
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="text-[11px] font-bold text-[#1a5ebd] sm:text-[13px]">{{ $highlight['title'] }}</h2>
                                        <p class="mt-0.5 text-[10px] leading-[1.5] text-slate-500 sm:mt-1 sm:text-[12px] sm:leading-[1.55]">{{ $highlight['description'] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="donasi" class="scroll-mt-28 py-16 sm:py-20 md:pt-32 lg:pt-36">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="overflow-hidden rounded-2xl bg-[#1769c8] px-5 py-8 sm:rounded-[2.25rem] sm:px-10 sm:py-12 lg:px-16 lg:py-16">
                        <div class="grid items-center gap-8 sm:gap-10 lg:grid-cols-[1fr_520px] lg:gap-14">
                            <div class="text-white">
                                <p class="text-xs font-medium text-blue-100/85 sm:text-sm">Donasi Renovasi Pembangunan Gereja</p>
                                <h2 class="mt-3 max-w-lg text-xl font-bold leading-tight sm:mt-4 sm:text-2xl md:text-[2.15rem]">
                                    Bersama Membangun Rumah Tuhan
                                </h2>
                                <p class="mt-4 max-w-2xl text-[13px] leading-6 text-blue-50/90 sm:mt-5 sm:text-[15px] sm:leading-7">
                                    Mari bergabung dalam gerakan kasih untuk mendukung pembangunan Gereja HKBP Braja Emas. Setiap kontribusi Anda adalah bagian penting dari pekerjaan Tuhan yang mulia ini.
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
                                <div class="overflow-hidden rounded-[1rem] bg-[#ef2d23]">
                                    <img src="{{ asset('images/landing/donation-person.jpg') }}" alt="Panitia pembangunan" class="aspect-[548/292] h-full w-full object-cover">
                                </div>

                                <div class="px-2 pb-2 pt-5">
                                    <div class="flex items-center justify-between text-sm font-medium text-slate-500">
                                        <span>Progress Pembangunan</span>
                                        <span>65%</span>
                                    </div>
                                    <div class="mt-4 h-4 rounded-full bg-[#eaf3fb]">
                                        <div class="h-4 rounded-full bg-[#1769c8]" style="width: 65%"></div>
                                    </div>

                                    <div class="mt-5 grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-xs text-slate-500 sm:text-sm">Terkumpul</p>
                                            <p class="mt-1 text-base font-bold text-slate-900 sm:text-xl md:text-2xl">Rp100.000.000</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-slate-500 sm:text-sm">Target</p>
                                            <p class="mt-1 text-base font-bold text-slate-900 sm:text-xl md:text-2xl">Rp1.000.000.000</p>
                                        </div>
                                    </div>

                                    <a href="#faq" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#1769c8] px-5 py-4 text-sm font-semibold text-white transition hover:bg-[#1459a8]">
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

            <section id="galeri" class="scroll-mt-28 py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#1a5ebd]">Galeri Kegiatan</p>
                            <h2 class="mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-[2rem]">Momen Iman &amp; Kebersamaan</h2>
                        </div>
                        <a href="#berita" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1f63c5] transition hover:text-[#184f9c]">
                            Lihat Semua
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <span class="rounded-md bg-[#1f63c5] px-4 py-2 text-sm font-semibold text-white">Semua</span>
                        <span class="px-4 py-2 text-sm font-semibold text-slate-500">Natal</span>
                        <span class="px-4 py-2 text-sm font-semibold text-slate-500">Pembangunan</span>
                    </div>

                    <div class="mt-7 grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
                        @foreach ($galleryItems as $item)
                            <article class="group">
                                <div class="overflow-hidden rounded-2xl bg-[#ef2d23] transition duration-300 group-hover:-translate-y-1">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="aspect-[238/145] h-full w-full object-cover">
                                </div>
                                <div class="pt-3.5">
                                    <h3 class="text-[15px] font-semibold text-slate-900">{{ $item['title'] }}</h3>
                                    <p class="mt-1 text-[13px] text-slate-500">{{ $item['date'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="berita" class="scroll-mt-28">
                <div class="bg-[#edf5ff] py-16 sm:py-20">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="grid gap-10 xl:grid-cols-[1.3fr_340px]">
                            <div>
                                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#1a5ebd]">Berita &amp; Aktivitas</p>
                                        <h2 class="mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-[2rem]">Informasi Terbaru</h2>
                                    </div>
                                    <a href="#faq" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1f63c5] transition hover:text-[#184f9c]">
                                        Lihat Semua
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="mt-7 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                    @foreach ($newsItems as $news)
                                        <article>
                                            <div class="overflow-hidden rounded-lg bg-white shadow-[0_14px_30px_rgba(15,23,42,0.08)]">
                                                <img src="{{ asset($news['image']) }}" alt="{{ $news['title'] }}" class="aspect-[270/143] h-full w-full object-cover">
                                            </div>
                                            <div class="pt-4">
                                                <p class="text-[13px] font-semibold text-[#1f63c5]">{{ $news['category'] }}</p>
                                                <h3 class="mt-1.5 text-[15px] font-bold leading-6 text-slate-900">{{ $news['title'] }}</h3>
                                                <p class="mt-1 text-[13px] text-slate-500">{{ $news['date'] }} <span class="px-2">&middot;</span> {{ $news['read_time'] }}</p>
                                                <div class="mt-8 flex items-center gap-3 border-b border-slate-300/70 pb-5">
                                                    <img src="{{ asset('images/landing/gallery-bhakti.jpg') }}" alt="Daniel Pamungkas" class="h-6 w-6 rounded-full object-cover">
                                                    <p class="text-sm font-semibold text-[#1f63c5]">Daniel Pamungkas</p>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>

                            <aside class="rounded-[1.3rem] bg-[#1f63c5] p-7 text-white shadow-[0_22px_48px_rgba(15,23,42,0.15)] sm:p-8">
                                <div class="space-y-6">
                                    <blockquote class="text-xl font-semibold leading-9">
                                        "Demikianlah kamu bukan lagi orang asing dan pendatang, melainkan kawan sewarga dari orang-orang kudus dan anggota-anggota keluarga Allah."
                                    </blockquote>
                                    <p class="text-base font-semibold text-blue-100">Efesus 2:19</p>
                                </div>
                            </aside>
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

                    <div class="mx-auto mt-10 max-w-4xl space-y-4 text-left">
                        @foreach ($faqs as $faq)
                            <details class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_18px_42px_rgba(15,23,42,0.08)]">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-5 px-5 py-4 text-[14px] font-semibold text-[#0b326f] sm:px-6">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1473e6] transition group-open:rotate-180">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="px-5 pb-5 pt-0 text-[13px] leading-6 text-slate-500 sm:px-6">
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
