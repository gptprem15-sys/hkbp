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
                        <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">Berita & Artikel</h1>
                        <p class="mt-4 text-base font-semibold text-blue-50 sm:text-lg">Informasi terbaru seputar pelayanan HKBP Braja Emas</p>
                        <p class="mt-4 max-w-md text-sm leading-7 text-blue-50/90 sm:text-base">
                            Kumpulan kabar, inspirasi rohani, dan agenda kegiatan gereja.
                        </p>
                    </div>
                </div>
            </section>

            <section id="daftar-berita"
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

                    {{-- Posts Grid --}}
                    <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @forelse ($posts as $post)
                            <article class="flex flex-col h-full"
                                data-category="{{ $post->category?->name ?? '' }}"
                                x-show="activeFilter === 'Semua' || activeFilter === $el.dataset.category"
                                x-transition>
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
                        @empty
                            <div class="col-span-full py-16 text-center text-sm font-medium text-slate-500">
                                Belum ada berita.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </main>
        
        <x-landing-footer />
    </div>

</x-layouts.landing>
