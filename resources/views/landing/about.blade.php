<x-layouts.landing>
    @php
        $rawValues = \App\Models\SiteSetting::get('about_values', '[]');
        $values = json_decode($rawValues, true);
        if(!is_array($values) || empty($values)) {
            $values = [
                ['title' => 'Iman', 'description' => 'Berakar pada firman Tuhan'],
                ['title' => 'Kasih', 'description' => 'Melayani dengan ketulusan'],
                ['title' => 'Persekutuan', 'description' => 'Menjalin kebersamaan'],
                ['title' => 'Pelayanan', 'description' => 'Berkarya bagi sesama'],
            ];
        }

        $aboutImage = \App\Models\SiteSetting::get('about_image');

        $rawHistory = \App\Models\SiteSetting::get('about_history', '[]');
        $timeline = json_decode($rawHistory, true);
        if(!is_array($timeline)) $timeline = [];

        $leaders = \App\Models\TeamMember::where('is_active', true)->orderBy('sort_order')->get();

        // $stats is passed dynamically from LandingController::about()
    @endphp

    <div class="min-h-screen bg-white">
        <x-landing-navbar />

        <main class="pt-[72px]">
            <section class="relative overflow-hidden bg-[#073f87]">
                <div class="absolute inset-0 z-10 bg-[linear-gradient(90deg,rgba(3,34,82,0.98)_0%,rgba(6,58,122,0.95)_40%,rgba(9,70,147,0.6)_70%,rgba(9,70,147,0.3)_100%)]"></div>
                <img src="{{ $aboutImage ? asset('storage/' . $aboutImage) : asset('images/landing/hero-church.jpg') }}" alt="HKBP Braja Emas"
                    class="absolute inset-0 h-full w-full object-cover object-center">
                <div class="absolute -left-20 bottom-[-7rem] z-10 h-96 w-96 rounded-full border-[3rem] border-white/5"></div>

                <div class="relative z-20 mx-auto grid min-h-[320px] max-w-7xl items-center px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
                    <div class="max-w-lg text-white">
                        <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">Tentang Kami</h1>
                        <p class="mt-4 text-base font-semibold text-blue-50 sm:text-lg">Mengenal lebih dekat HKBP Braja Emas</p>
                        <p class="mt-4 max-w-md text-sm leading-7 text-blue-50/90 sm:text-base">
                            Bersama membangun iman, pengharapan, dan kasih dalam komunitas yang melayani.
                        </p>
                    </div>
                </div>
            </section>

            <section class="relative z-10 -mt-8 rounded-t-3xl bg-white py-14 sm:-mt-10 sm:py-16">
                <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                    <div class="overflow-hidden rounded-2xl shadow-[0_20px_45px_rgba(15,23,42,0.14)]">
                        @if($aboutImage)
                            <img src="{{ asset('storage/' . $aboutImage) }}" alt="Tentang HKBP Braja Emas" class="aspect-[560/390] h-full w-full object-cover">
                        @else
                            <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="Ibadah HKBP Braja Emas" class="aspect-[560/390] h-full w-full object-cover">
                        @endif
                    </div>

                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Siapa Kami</p>
                        <h2 class="mt-4 text-2xl font-bold text-[#0b326f] sm:text-3xl">{{ \App\Models\SiteSetting::get('about_title', 'HKBP Braja Emas') }}</h2>
                        <div class="mt-6 space-y-4 text-base leading-8 text-slate-600">
                            {!! nl2br(e(\App\Models\SiteSetting::get('about_description', 'HKBP Braja Emas adalah bagian dari gereja Huria Kristen Batak Protestan (HKBP) yang berkomitmen untuk memuliakan Tuhan dan melayani sesama dengan kasih Kristus.' . "\n\n" . 'Kami hadir sebagai keluarga rohani yang terbuka, hangat, dan aktif dalam pembinaan iman, persekutuan, dan pelayanan sosial.'))) !!}
                        </div>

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

            <section id="visi-misi" class="bg-white pb-14 sm:pb-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid gap-8 lg:grid-cols-[1fr_1.45fr] items-stretch">
                        <!-- Visi Card -->
                        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0b326f] to-[#075ac4] p-10 text-white shadow-[0_20px_45px_rgba(7,90,196,0.24)] flex flex-col justify-center">
                            <div class="absolute -right-10 -top-10 h-64 w-64 rounded-full bg-white opacity-5 blur-3xl"></div>
                            
                            <div class="relative z-10">
                                
                                <h3 class="mt-8 text-3xl font-bold tracking-tight">Visi</h3>
                                <p class="mt-6 text-xl font-medium leading-relaxed text-blue-50">{{ \App\Models\SiteSetting::get('about_visi', 'Menjadi gereja yang bertumbuh dalam iman, mengasihi dalam tindakan, dan berdampak bagi komunitas.') }}</p>
                            </div>
                        </div>

                        @php
                            $misiText = \App\Models\SiteSetting::get('about_misi', "Memberitakan Injil Yesus Kristus dengan setia\nMembina jemaat melalui ibadah dan persekutuan\nMengembangkan pelayanan bagi semua generasi\nMenjadi berkat bagi masyarakat sekitar");
                            $misiArray = array_filter(array_map('trim', explode("\n", $misiText)));
                        @endphp
                        
                        <!-- Misi Card -->
                        <div class="grid overflow-hidden rounded-3xl bg-white border border-slate-200/60 shadow-[0_14px_32px_rgba(15,23,42,0.05)] md:grid-cols-[1.2fr_1fr]">
                            <div class="p-10 flex flex-col justify-center">
                                <h3 class="text-3xl font-bold text-[#0b326f]">Misi</h3>
                                <ul class="mt-8 space-y-6 text-[15px] font-medium text-slate-600">
                                    @foreach($misiArray as $misi)
                                        <li class="flex gap-4 items-start">
                                            <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1473e6]">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <span>{{ $misi }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="hidden md:flex items-center justify-center bg-gradient-to-br from-blue-50/50 to-[#edf5ff]">
                                <div class="relative flex h-48 w-48 items-center justify-center rounded-full bg-white shadow-[0_10px_30px_rgba(20,115,230,0.1)]">
                                    <div class="absolute inset-0 rounded-full border border-blue-100/50"></div>
                                    <svg class="h-20 w-20 text-[#1473e6]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-10 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="rounded-[2.5rem] bg-[#f4f9ff] px-6 py-14 sm:p-16 border border-blue-50 shadow-sm">
                        <div class="text-center mx-auto max-w-2xl">
                            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Sejarah Singkat</p>
                            <h2 class="mt-4 text-2xl font-bold text-[#0b326f] sm:text-3xl">Perjalanan Pelayanan Kami</h2>
                        </div>

                        <div class="mt-10 lg:mt-16 grid gap-8 lg:grid-cols-5 relative">
                            {{-- Garis vertikal khusus mobile --}}
                            <div class="absolute left-[7px] top-4 bottom-4 w-[2px] bg-blue-200 lg:hidden z-0"></div>

                            @foreach ($timeline as $item)
                                <article class="relative text-left lg:text-center z-10 pl-10 lg:pl-0">
                                    @if(!$loop->last)
                                        {{-- Garis horizontal khusus desktop --}}
                                        <div class="hidden lg:block absolute left-[50%] top-6 h-[2px] w-[calc(100%+2rem)] bg-blue-200 -z-10"></div>
                                    @endif
                                    
                                    {{-- Titik Lingkaran --}}
                                    <div class="absolute left-0 top-3 lg:relative lg:left-auto lg:top-auto lg:mx-auto lg:mb-6 lg:mt-4 flex h-4 w-4 items-center justify-center rounded-full bg-[#1473e6] ring-[8px] ring-[#f4f9ff] z-20">
                                        <div class="absolute -inset-2 rounded-full shadow-[0_0_15px_rgba(20,115,230,0.15)] -z-10"></div>
                                    </div>
                                    
                                    <div class="pt-1.5 lg:pt-0">
                                        <p class="text-sm lg:text-[15px] font-extrabold text-[#1473e6] lg:mt-5">{{ $item['year'] ?? '' }}</p>
                                        <h3 class="mt-1 font-bold text-[#0b326f] text-[15px] lg:text-base">{{ $item['title'] ?? '' }}</h3>
                                        <p class="mt-2 lg:mt-3 text-[13px] lg:text-sm leading-relaxed text-slate-600">{{ $item['description'] ?? '' }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="pengurus" class="relative py-16 sm:py-24 overflow-hidden">
                <!-- Decorative Background -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 h-96 w-96 rounded-full bg-blue-50/50 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 h-96 w-96 rounded-full bg-blue-50/50 blur-3xl"></div>
                
                <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-16">
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#1473e6]">Pengurus &amp; Pelayan</p>
                        <h2 class="mt-4 text-3xl font-bold text-[#0b326f] sm:text-4xl">Majelis &amp; Pelayan Jemaat</h2>
                    </div>

                    <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($leaders as $leader)
                            <article class="group relative flex flex-col items-center">
                                @php
                                    $photoUrl = asset('images/landing/donation-person.jpg');
                                    if ($leader->photo) {
                                        if (str_starts_with($leader->photo, 'http')) {
                                            $photoUrl = $leader->photo;
                                        } elseif (str_starts_with($leader->photo, 'images/')) {
                                            $photoUrl = asset($leader->photo);
                                        } else {
                                            $photoUrl = asset('storage/' . $leader->photo);
                                        }
                                    }
                                @endphp
                                
                                <div class="relative w-full overflow-hidden rounded-2xl bg-white shadow-[0_15px_35px_rgba(15,23,42,0.08)] transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_25px_50px_rgba(20,115,230,0.15)] aspect-[3/4]">
                                    <img src="{{ $photoUrl }}" alt="{{ $leader->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    
                                    <!-- Gradient Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0b326f] via-[#0b326f]/40 to-transparent opacity-80 transition-opacity duration-300 group-hover:opacity-95"></div>
                                    
                                    <!-- Text Content inside image -->
                                    <div class="absolute inset-x-0 bottom-0 p-5 text-center transform transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                                        <h3 class="text-[15px] font-bold text-white">{{ $leader->name }}</h3>
                                        <p class="mt-1.5 text-[11px] font-bold uppercase tracking-wider text-blue-200">{{ $leader->position ?? $leader->role ?? '' }}</p>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 mb-4 text-slate-400">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-500">Belum ada data pengurus.</p>
                            </div>
                        @endforelse
                    </div>

                    </div>
                </div>
            </section>

            <section class="bg-[#f3f8ff] py-14 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Statistik Jemaat</p>
                    <h2 class="mt-4 text-2xl font-bold text-[#0b326f] sm:text-3xl">Bersama dalam Angka</h2>
                    <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @forelse ($stats as $stat)
                            <div class="flex items-center gap-5 rounded-xl bg-white p-6 shadow-[0_14px_32px_rgba(15,23,42,0.08)]">
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#1473e6] text-white">
                                    @if($stat->icon_svg)
                                        {!! $stat->icon_svg !!}
                                    @else
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 118 0 4 4 0 01-8 0z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-3xl font-extrabold text-[#0b326f]">{{ $stat->value }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $stat->label }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-10 text-center text-sm text-slate-400">Belum ada data statistik.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="py-14 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="relative overflow-hidden rounded-xl bg-[#083d86] p-8 text-white sm:p-12">
                        <img src="{{ asset('images/landing/hero-church.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
                        <div class="relative grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
                            <div>
                                <h2 class="text-2xl font-bold leading-tight sm:text-3xl">Mari Berjalan Bersama dalam<br class="hidden sm:block"> Pelayanan &amp; Pembangunan</h2>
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
