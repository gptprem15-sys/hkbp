<x-layouts.landing>
    @php
        $filters = ['Semua', 'Natal', 'Aktivitas', 'Pembangunan', 'Ibadah', 'Pelayanan Sosial', 'Retreat'];

        $galleryItems = [
            ['category' => 'Natal', 'title' => 'Perayaan Natal 2023', 'date' => '25 Desember 2023', 'count' => '48 Foto', 'image' => 'images/landing/news-card.jpg'],
            ['category' => 'Natal', 'title' => 'Paduan Suara Natal', 'date' => '25 Desember 2023', 'count' => '32 Foto', 'image' => 'images/landing/donation-person.jpg'],
            ['category' => 'Natal', 'title' => 'Malam Natal', 'date' => '24 Desember 2023', 'count' => '26 Foto', 'image' => 'images/landing/hero-church.jpg'],
            ['category' => 'Natal', 'title' => 'Natal Bersama Anak', 'date' => '17 Desember 2023', 'count' => '35 Foto', 'image' => 'images/landing/gallery-bhakti.jpg'],
            ['category' => 'Pembangunan', 'title' => 'Progress Pembangunan Mei 2024', 'date' => '12 Mei 2024', 'count' => '30 Foto', 'image' => 'images/landing/hero-church.jpg'],
            ['category' => 'Pembangunan', 'title' => 'Progress Pembangunan April 2024', 'date' => '18 April 2024', 'count' => '28 Foto', 'image' => 'images/landing/hero-church.jpg'],
            ['category' => 'Pembangunan', 'title' => 'Progress Pembangunan Maret 2024', 'date' => '15 Maret 2024', 'count' => '25 Foto', 'image' => 'images/landing/hero-church.jpg'],
            ['category' => 'Pembangunan', 'title' => 'Peletakan Batu Pertama', 'date' => '10 Februari 2024', 'count' => '22 Foto', 'image' => 'images/landing/gallery-bhakti.jpg'],
            ['category' => 'Aktivitas', 'title' => 'Retreat Remaja 2024', 'date' => '2-4 Februari 2024', 'count' => '40 Foto', 'image' => 'images/landing/donation-person.jpg'],
            ['category' => 'Aktivitas', 'title' => 'Gotong Royong Bersih Gereja', 'date' => '27 Januari 2024', 'count' => '18 Foto', 'image' => 'images/landing/gallery-bhakti.jpg'],
            ['category' => 'Ibadah', 'title' => 'Ibadah Minggu', 'date' => '5 Mei 2024', 'count' => '15 Foto', 'image' => 'images/landing/hero-church.jpg'],
            ['category' => 'Pelayanan Sosial', 'title' => 'Bakti Sosial', 'date' => '20 April 2024', 'count' => '20 Foto', 'image' => 'images/landing/gallery-bhakti.jpg'],
        ];

        $galleryFaqs = [
            [
                'question' => 'Apa saja kegiatan yang ditampilkan di galeri?',
                'answer' => 'Galeri memuat dokumentasi ibadah, perayaan gerejawi, pelayanan sosial, retreat, aktivitas jemaat, dan progres pembangunan gereja.',
            ],
            [
                'question' => 'Apakah foto galeri bisa dilihat berdasarkan kategori?',
                'answer' => 'Bisa. Foto dikelompokkan berdasarkan kategori seperti Natal, Aktivitas, Pembangunan, Ibadah, Pelayanan Sosial, dan Retreat.',
            ],
            [
                'question' => 'Apakah informasi tanggal dan jumlah foto tersedia?',
                'answer' => 'Setiap album menampilkan judul kegiatan, tanggal dokumentasi, dan jumlah foto agar jemaat mudah menemukan momen yang dicari.',
            ],
            [
                'question' => 'Apakah galeri akan diperbarui secara berkala?',
                'answer' => 'Ya. Galeri dapat diperbarui ketika ada kegiatan baru atau dokumentasi pelayanan yang perlu ditampilkan untuk jemaat.',
            ],
        ];
    @endphp

    <div class="min-h-screen bg-white">
        <x-landing-navbar />

        <main class="pt-[72px]">
            <section class="relative overflow-hidden bg-[#073f87]">
                <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(3,34,82,0.96)_0%,rgba(6,58,122,0.86)_48%,rgba(9,70,147,0.28)_100%)]"></div>
                <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="HKBP Braja Emas" class="absolute inset-y-0 right-0 h-full w-full object-cover opacity-70 lg:w-[58%]">
                <div class="absolute -left-20 bottom-[-7rem] h-96 w-96 rounded-full border-[3rem] border-white/5"></div>

                <div class="relative mx-auto grid min-h-[370px] max-w-7xl items-center px-4 py-16 sm:px-6 lg:px-8">
                    <div class="max-w-xl text-white">
                        <h1 class="font-display text-5xl font-bold leading-tight sm:text-6xl">Galeri</h1>
                        <p class="mt-5 text-xl font-semibold text-blue-50">Momen pelayanan HKBP Braja Emas</p>
                        <p class="mt-6 max-w-lg text-base leading-8 text-blue-50/90">
                            Berbagai momen berharga dalam kehidupan gereja HKBP Braja Emas. Bersyukur atas kasih dan penyertaan Tuhan dalam setiap langkah pelayanan dan pembangunan.
                        </p>
                    </div>
                </div>
            </section>

            <section id="daftar-galeri" class="relative z-10 -mt-1 rounded-t-2xl bg-white pb-24 pt-12 sm:pb-28">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] sm:-mx-6 sm:px-6 lg:mx-0 lg:px-0 [&::-webkit-scrollbar]:hidden">
                        <div class="flex w-max gap-3 lg:mx-auto lg:w-auto lg:flex-wrap lg:justify-center lg:gap-5">
                            @foreach ($filters as $filter)
                                <button type="button" class="{{ $loop->first ? 'bg-[#1267df] text-white shadow-[0_12px_24px_rgba(18,103,223,0.22)]' : 'border border-slate-200 bg-white text-[#0b326f] hover:border-[#1267df] hover:text-[#1267df]' }} shrink-0 whitespace-nowrap rounded-lg px-6 py-3 text-sm font-bold transition sm:px-7">
                                    {{ $filter }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($galleryItems as $item)
                            <article class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_12px_28px_rgba(15,23,42,0.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.14)]">
                                <div class="relative overflow-hidden">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="aspect-[300/195] h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <span class="absolute left-4 top-4 rounded-md bg-[#0f559d] px-3 py-1.5 text-xs font-bold text-white shadow-[0_8px_18px_rgba(4,28,67,0.22)]">
                                        {{ $item['category'] }}
                                    </span>
                                </div>
                                <div class="p-5">
                                    <div class="flex items-end justify-between gap-4">
                                        <div>
                                            <h2 class="text-lg font-extrabold leading-6 text-[#0b326f]">{{ $item['title'] }}</h2>
                                            <p class="mt-2 text-sm font-medium text-slate-500">{{ $item['date'] }} <span class="px-1.5">&middot;</span> {{ $item['count'] }}</p>
                                        </div>
                                        <button type="button" class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-md text-[#1267df] transition hover:bg-blue-50">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.5-4.5a2 2 0 012.8 0L16 16m-2-2 1.5-1.5a2 2 0 012.8 0L20 14M5 5h14v14H5z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mx-auto mt-24 max-w-4xl text-center">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Q&amp;A Galeri</p>
                        <h2 class="mt-5 font-display text-4xl font-bold text-[#0b326f] sm:text-5xl">Pertanyaan Seputar Galeri</h2>
                        <p class="mx-auto mt-5 max-w-3xl text-base leading-8 text-slate-500">
                            Informasi singkat tentang kategori, dokumentasi, dan pembaruan galeri kegiatan HKBP Braja Emas.
                        </p>
                    </div>

                    <div class="mx-auto mt-12 max-w-4xl space-y-6">
                        @foreach ($galleryFaqs as $faq)
                            <details class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_18px_42px_rgba(15,23,42,0.08)]">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-5 px-7 py-6 text-left text-lg font-extrabold text-[#0b326f] sm:px-8">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1473e6] transition group-open:rotate-180">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="px-7 pb-7 pt-0 text-base leading-8 text-slate-600 sm:px-8">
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
