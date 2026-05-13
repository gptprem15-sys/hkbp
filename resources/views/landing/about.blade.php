<x-layouts.landing>
    @php
        $values = [
            ['title' => 'Iman', 'description' => 'Berakar pada firman Tuhan'],
            ['title' => 'Kasih', 'description' => 'Melayani dengan ketulusan'],
            ['title' => 'Persekutuan', 'description' => 'Menjalin kebersamaan'],
            ['title' => 'Pelayanan', 'description' => 'Berkarya bagi sesama'],
        ];

        $timeline = [
            ['title' => 'Pendirian', 'year' => '2005', 'description' => 'HKBP Braja Emas resmi didirikan untuk melayani jemaat di wilayah Braja Emas.'],
            ['title' => 'Gedung Pertama', 'year' => '2008', 'description' => 'Pembangunan gedung gereja pertama sebagai tempat ibadah dan persekutuan.'],
            ['title' => 'Perkembangan', 'year' => '2015', 'description' => 'Bertambahnya program pelayanan dan kegiatan komunitas.'],
            ['title' => 'Visi Baru', 'year' => '2020', 'description' => 'Peneguhan visi dan misi untuk menjangkau generasi muda dan keluarga.'],
            ['title' => 'Pembangunan', 'year' => '2024', 'description' => 'Proyek pembangunan gereja baru yang lebih luas dan modern.'],
        ];

        $leaders = [
            ['name' => 'Pdt. [Nama Pendeta]', 'role' => 'Pendeta Resort'],
            ['name' => 'St. [Nama Ketua]', 'role' => 'Ketua Majelis'],
            ['name' => 'St. [Nama Sekretaris]', 'role' => 'Sekretaris'],
            ['name' => 'St. [Nama Bendahara]', 'role' => 'Bendahara'],
            ['name' => 'Tim Pelayan', 'role' => 'Komisi & Sie'],
        ];

        $stats = [
            ['value' => '1.200+', 'label' => 'Total Jemaat'],
            ['value' => '15+', 'label' => 'Komisi Pelayanan'],
            ['value' => '50+', 'label' => 'Kegiatan Aktif / Tahun'],
            ['value' => '20+', 'label' => 'Tahun Melayani'],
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
                        <h1 class="font-display text-5xl font-bold leading-tight sm:text-6xl">Tentang Kami</h1>
                        <p class="mt-5 text-xl font-semibold text-blue-50">Mengenal lebih dekat HKBP Braja Emas</p>
                        <p class="mt-6 max-w-lg text-base leading-8 text-blue-50/90">
                            Bersama membangun iman, pengharapan, dan kasih dalam komunitas yang melayani.
                        </p>
                        <div class="mt-9 flex flex-col gap-4 sm:flex-row">
                            <a href="{{ route('landing') }}#berita" class="inline-flex items-center justify-center gap-2 rounded-md bg-[#1473e6] px-7 py-4 text-sm font-bold text-white shadow-[0_16px_30px_rgba(4,28,67,0.22)] transition hover:bg-[#0f63c7]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Jadwal Ibadah
                            </a>
                            <a href="#visi-misi" class="inline-flex items-center justify-center rounded-md border border-white/70 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10">
                                Visi &amp; Misi
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-14 sm:py-16">
                <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                    <div class="overflow-hidden rounded-2xl shadow-[0_20px_45px_rgba(15,23,42,0.14)]">
                        <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="Ibadah HKBP Braja Emas" class="aspect-[560/390] h-full w-full object-cover">
                    </div>

                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Siapa Kami</p>
                        <h2 class="mt-4 font-display text-4xl font-bold text-[#0b326f]">HKBP Braja Emas</h2>
                        <p class="mt-6 text-base leading-8 text-slate-600">
                            HKBP Braja Emas adalah bagian dari gereja Huria Kristen Batak Protestan (HKBP) yang berkomitmen untuk memuliakan Tuhan dan melayani sesama dengan kasih Kristus.
                        </p>
                        <p class="mt-4 text-base leading-8 text-slate-600">
                            Kami hadir sebagai keluarga rohani yang terbuka, hangat, dan aktif dalam pembinaan iman, persekutuan, dan pelayanan sosial.
                        </p>

                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            @foreach ($values as $value)
                                <div class="flex items-center gap-4 rounded-xl border border-slate-100 bg-white p-4 shadow-[0_12px_28px_rgba(15,23,42,0.07)]">
                                    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 text-[#1473e6]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-4.35-7-10a4.3 4.3 0 014.35-4.35A4.8 4.8 0 0112 7.5a4.8 4.8 0 012.65-.85A4.3 4.3 0 0119 11c0 5.65-7 10-7 10z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-[#0b326f]">{{ $value['title'] }}</h3>
                                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $value['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#f3f8ff] py-14 sm:py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="flex items-end justify-between gap-6">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Sejarah Singkat</p>
                            <h2 class="mt-4 font-display text-4xl font-bold text-[#0b326f]">Perjalanan Pelayanan Kami</h2>
                        </div>
                        <a href="#pengurus" class="hidden rounded-md border border-[#1473e6] px-5 py-3 text-sm font-bold text-[#1473e6] sm:inline-flex">Selengkapnya</a>
                    </div>

                    <div class="mt-12 grid gap-8 lg:grid-cols-5">
                        @foreach ($timeline as $item)
                            <article class="relative text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border-8 border-blue-100 bg-[#1473e6] text-white shadow-[0_12px_24px_rgba(20,115,230,0.22)]">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 21V8l8-4 8 4v13M9 21v-6h6v6"/></svg>
                                </div>
                                <h3 class="mt-5 font-bold text-[#0b326f]">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm font-extrabold text-[#1473e6]">{{ $item['year'] }}</p>
                                <p class="mt-4 text-sm leading-6 text-slate-600">{{ $item['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="pengurus" class="py-14 sm:py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="flex items-end justify-between gap-6">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Pengurus &amp; Pelayan</p>
                            <h2 class="mt-4 font-display text-4xl font-bold text-[#0b326f]">Majelis &amp; Pelayan Jemaat</h2>
                        </div>
                        <a href="#visi-misi" class="hidden rounded-md border border-[#1473e6] px-5 py-3 text-sm font-bold text-[#1473e6] sm:inline-flex">Lihat Struktur</a>
                    </div>

                    <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach ($leaders as $index => $leader)
                            <article class="overflow-hidden rounded-xl bg-white shadow-[0_14px_32px_rgba(15,23,42,0.11)]">
                                <img src="{{ asset($index === 4 ? 'images/landing/hero-church.jpg' : 'images/landing/donation-person.jpg') }}" alt="{{ $leader['name'] }}" class="aspect-[220/190] h-full w-full object-cover">
                                <div class="p-4 text-center">
                                    <h3 class="font-bold text-[#0b326f]">{{ $leader['name'] }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $leader['role'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div id="visi-misi" class="mt-10 grid gap-6 lg:grid-cols-[1fr_1.45fr]">
                        <div class="rounded-xl bg-[#075ac4] p-8 text-white shadow-[0_20px_45px_rgba(7,90,196,0.24)]">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white/15">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                            </div>
                            <h3 class="mt-6 text-2xl font-bold">Visi</h3>
                            <p class="mt-5 text-xl font-bold leading-9">Menjadi gereja yang bertumbuh dalam iman, mengasihi dalam tindakan, dan berdampak bagi komunitas.</p>
                        </div>

                        <div class="grid overflow-hidden rounded-xl bg-white shadow-[0_14px_32px_rgba(15,23,42,0.1)] md:grid-cols-[1fr_260px]">
                            <div class="p-8">
                                <h3 class="text-2xl font-bold text-[#0b326f]">Misi</h3>
                                <ul class="mt-6 space-y-4 text-sm font-medium text-slate-600">
                                    <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#1473e6] text-white">✓</span> Memberitakan Injil Yesus Kristus dengan setia</li>
                                    <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#1473e6] text-white">✓</span> Membina jemaat melalui ibadah dan persekutuan</li>
                                    <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#1473e6] text-white">✓</span> Mengembangkan pelayanan bagi semua generasi</li>
                                    <li class="flex gap-3"><span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#1473e6] text-white">✓</span> Menjadi berkat bagi masyarakat sekitar</li>
                                </ul>
                            </div>
                            <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="Pelayanan jemaat" class="h-full min-h-[250px] w-full object-cover">
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#f3f8ff] py-14 sm:py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Statistik Jemaat</p>
                    <h2 class="mt-4 font-display text-4xl font-bold text-[#0b326f]">Bersama dalam Angka</h2>
                    <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($stats as $stat)
                            <div class="flex items-center gap-5 rounded-xl bg-white p-6 shadow-[0_14px_32px_rgba(15,23,42,0.08)]">
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#1473e6] text-white">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 118 0 4 4 0 01-8 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-3xl font-extrabold text-[#0b326f]">{{ $stat['value'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $stat['label'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="py-14 sm:py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="relative overflow-hidden rounded-xl bg-[#083d86] p-8 text-white sm:p-12">
                        <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
                        <div class="relative grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
                            <div>
                                <h2 class="font-display text-4xl font-bold leading-tight">Mari Berjalan Bersama dalam<br class="hidden sm:block"> Pelayanan &amp; Pembangunan</h2>
                                <p class="mt-6 max-w-2xl text-base leading-8 text-blue-50">Dukung pelayanan dan pembangunan Gereja HKBP Braja Emas melalui doa, partisipasi, dan donasi kasih.</p>
                            </div>
                            <div class="flex flex-col gap-4 sm:flex-row">
                                <a href="{{ route('landing') }}#donasi" class="inline-flex items-center justify-center rounded-md bg-white px-8 py-4 text-sm font-bold text-[#1473e6]">Donasi Pembangunan</a>
                                <a href="{{ route('landing') }}#galeri" class="inline-flex items-center justify-center rounded-md border border-white/80 px-8 py-4 text-sm font-bold text-white">Lihat Galeri Proyek</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <x-landing-footer />
    </div>
</x-layouts.landing>
