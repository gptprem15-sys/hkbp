<x-layouts.landing>

    <div class="min-h-screen bg-white">
        <x-landing-navbar />

        <main class="pt-[72px]">
            <section class="relative overflow-hidden bg-[#073f87]">
                @php $heroImg = \App\Models\SiteSetting::get('about_image'); @endphp
                <div class="absolute inset-0 z-10 bg-[linear-gradient(90deg,rgba(3,34,82,0.98)_0%,rgba(6,58,122,0.95)_40%,rgba(9,70,147,0.6)_70%,rgba(9,70,147,0.3)_100%)]"></div>
                <img src="{{ $heroImg ? asset('storage/' . $heroImg) : asset('images/landing/hero-church.jpg') }}" alt="HKBP Braja Emas"
                    class="absolute inset-0 h-full w-full object-cover object-center">
                <div class="absolute -left-20 bottom-[-7rem] z-10 h-96 w-96 rounded-full border-[3rem] border-white/5"></div>

                <div class="relative z-20 mx-auto grid min-h-[320px] max-w-7xl items-center px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
                    <div class="max-w-lg text-white">
                        <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">Galeri</h1>
                        <p class="mt-4 text-base font-semibold text-blue-50 sm:text-lg">Momen pelayanan HKBP Braja Emas</p>
                        <p class="mt-4 max-w-md text-sm leading-7 text-blue-50/90 sm:text-base">
                            Berbagi momen iman dan pelayanan HKBP Braja Emas dalam kasih Tuhan selalu.
                        </p>
                    </div>
                </div>
            </section>

            <section id="daftar-galeri"
                x-data="{ activeFilter: 'Semua' }"
                class="relative z-10 -mt-8 rounded-t-3xl bg-white pb-24 pt-10 sm:-mt-10 sm:pt-12 sm:pb-28">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    {{-- Filters --}}
                    @if($categories->isNotEmpty())
                    <div class="flex gap-2 overflow-x-auto pb-2 sm:flex-wrap sm:gap-3 sm:overflow-visible sm:pb-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @foreach (['Semua', ...$categories->pluck('name')->toArray()] as $filter)
                            <button type="button"
                                data-filter="{{ $filter }}"
                                @click="activeFilter = $el.dataset.filter"
                                class="shrink-0 rounded-md px-4 py-2 text-sm font-semibold transition cursor-pointer"
                                :class="{
                                    'bg-[#1f63c5] text-white shadow-sm': activeFilter === $el.dataset.filter,
                                    'text-slate-500 hover:text-[#1f63c5] hover:bg-slate-50': activeFilter !== $el.dataset.filter
                                }">
                                {{ $filter }}
                            </button>
                        @endforeach
                    </div>
                    @endif

                    {{-- Gallery Grid --}}
                    <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $item)
                            <a href="{{ route('landing.gallery.detail', $item->slug) }}"
                                class="flex flex-col h-full group"
                                data-category="{{ $item->category?->name ?? '' }}"
                                x-show="activeFilter === 'Semua' || activeFilter === $el.dataset.category"
                                x-transition>
                                <div class="relative block overflow-hidden rounded-lg bg-white shadow-[0_14px_30px_rgba(15,23,42,0.08)] transition duration-300 group-hover:-translate-y-1 group-hover:shadow-[0_18px_36px_rgba(15,23,42,0.14)] shrink-0">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                        class="aspect-[270/143] w-full object-cover transition duration-500 group-hover:scale-105">
                                    {{-- Photo count badge --}}
                                    <span class="absolute right-3 bottom-3 flex items-center gap-1 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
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

                    {{-- FAQ Section --}}
                    <div class="mx-auto mt-24 max-w-4xl text-center">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#1473e6]">Q&amp;A Galeri</p>
                        <h2 class="mt-5 text-2xl font-bold text-[#0b326f] sm:text-3xl">Pertanyaan Seputar Galeri</h2>
                        <p class="mx-auto mt-4 max-w-3xl text-sm leading-7 text-slate-500 sm:text-base">
                            Informasi singkat tentang kategori, dokumentasi, dan pembaruan galeri kegiatan HKBP Braja
                            Emas.
                        </p>
                    </div>

                    <div class="mx-auto mt-8 max-w-3xl space-y-2.5 text-left">
                        @foreach ($faqs as $faq)
                            <details
                                class="group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:border-[#1473e6]/30">
                                <summary
                                    class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-3 text-[13px] font-semibold text-[#0b326f] sm:px-5">
                                    <span>{{ $faq->question }}</span>
                                    <span
                                        class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1473e6] transition group-open:rotate-180">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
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