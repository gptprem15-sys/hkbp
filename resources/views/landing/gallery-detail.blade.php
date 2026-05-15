<x-layouts.landing>
    <div class="min-h-screen bg-[#fafbfc]">
        <x-landing-navbar />

        <main class="pt-[72px]">
            {{-- Header Banner --}}
            <section class="relative overflow-hidden bg-[#073f87]">
                @php $heroImg = \App\Models\SiteSetting::get('about_image'); @endphp
                <div class="absolute inset-0 z-10 bg-[linear-gradient(90deg,rgba(3,34,82,0.98)_0%,rgba(6,58,122,0.95)_40%,rgba(9,70,147,0.6)_70%,rgba(9,70,147,0.3)_100%)]"></div>
                <img src="{{ $heroImg ? asset('storage/' . $heroImg) : asset('images/landing/hero-church.jpg') }}" alt="HKBP Braja Emas"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <div class="relative z-20 mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                    {{-- Breadcrumbs --}}
                    <nav class="mb-6 flex text-[13px] text-blue-100/80">
                        <ol class="flex items-center space-x-2">
                            <li><a href="{{ route('landing') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><span class="mx-1.5 opacity-50">&rsaquo;</span></li>
                            <li><a href="{{ route('landing.gallery') }}" class="hover:text-white transition">Galeri</a></li>
                            <li><span class="mx-1.5 opacity-50">&rsaquo;</span></li>
                            <li class="text-white truncate max-w-[200px] sm:max-w-md">{{ $item->title }}</li>
                        </ol>
                    </nav>

                    <div class="max-w-3xl">
                        @if($item->category)
                            <span class="inline-flex items-center rounded bg-[#1f63c5] px-2.5 py-1 text-[11px] font-bold tracking-wider text-white mb-4">
                                {{ strtoupper($item->category->name) }}
                            </span>
                        @endif

                        <h1 class="text-3xl font-bold leading-tight text-white sm:text-4xl md:text-[2.75rem] md:leading-[1.15]">
                            {{ $item->title }}
                        </h1>

                        <div class="mt-6 flex flex-wrap items-center gap-4 text-[13px] text-blue-100/90 sm:text-sm">
                            @if($item->date_label)
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $item->date_label }}
                                </div>
                                <span class="opacity-40">&bull;</span>
                            @endif
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $item->images_count }} Foto
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Main Content --}}
            <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-16 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-[1fr_320px]">
                    {{-- Left Column --}}
                    <div>
                        {{-- Cover Image --}}
                        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full aspect-[16/9] object-cover">
                        </div>

                        {{-- Description / Body --}}
                        @if($item->body || $item->description)
                            <article class="mt-8 prose prose-slate max-w-none prose-a:text-[#1a5ebd] prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl">
                                @if($item->body)
                                    {!! $item->body !!}
                                @else
                                    <p>{{ $item->description }}</p>
                                @endif
                            </article>
                        @endif

                        {{-- ═══ IMAGE GALLERY GRID + LIGHTBOX ═══ --}}
                        @if($item->images->isNotEmpty())
                            <div class="mt-10" x-data="{
                                lightbox: false,
                                currentIndex: 0,
                                images: {{ Js::from($item->images->map(fn($img) => [
                                    'src' => asset('storage/' . $img->path),
                                    'caption' => $img->caption ?? '',
                                ])->values()) }},
                                openLightbox(idx) {
                                    this.currentIndex = idx;
                                    this.lightbox = true;
                                    document.body.style.overflow = 'hidden';
                                },
                                closeLightbox() {
                                    this.lightbox = false;
                                    document.body.style.overflow = '';
                                },
                                next() {
                                    if (this.currentIndex < this.images.length - 1) this.currentIndex++;
                                },
                                prev() {
                                    if (this.currentIndex > 0) this.currentIndex--;
                                }
                            }"
                            @keydown.escape.window="closeLightbox()"
                            @keydown.arrow-right.window="next()"
                            @keydown.arrow-left.window="prev()">

                                {{-- Section Header --}}
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#eef4ff]">
                                        <svg class="h-4.5 w-4.5 text-[#1f63c5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <h2 class="text-[17px] font-bold text-[#0b326f]">Dokumentasi Foto</h2>
                                        <p class="text-[12px] text-slate-400">Klik foto untuk memperbesar</p>
                                    </div>
                                </div>

                                {{-- Image Grid --}}
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
                                    @foreach ($item->images as $idx => $img)
                                        <button type="button"
                                            @click="openLightbox({{ $idx }})"
                                            class="group relative aspect-square overflow-hidden rounded-xl bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#1f63c5] focus:ring-offset-2 cursor-pointer">
                                            <img src="{{ asset('storage/' . $img->path) }}"
                                                alt="{{ $img->caption ?? $item->title }}"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                            {{-- Hover overlay --}}
                                            <div class="absolute inset-0 flex items-center justify-center bg-black/0 transition duration-300 group-hover:bg-black/30">
                                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-slate-700 opacity-0 shadow-lg transition duration-300 group-hover:opacity-100 group-hover:scale-100 scale-75">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                                </div>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>

                                {{-- ═══ LIGHTBOX MODAL ═══ --}}
                                <template x-if="lightbox">
                                    <div class="fixed inset-0 z-[99999] flex items-center justify-center" @click.self="closeLightbox()">
                                        {{-- Backdrop --}}
                                        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0"
                                            x-transition:enter-end="opacity-100"
                                            @click="closeLightbox()"></div>

                                        {{-- Modal Content --}}
                                        <div class="relative z-10 mx-4 flex max-h-[90vh] w-full max-w-[900px] flex-col overflow-hidden rounded-2xl bg-white shadow-2xl" @click.stop>
                                            {{-- Header --}}
                                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                                                <div class="flex items-center gap-3">
                                                    <h3 class="text-[15px] font-bold text-[#0b326f]">{{ $item->title }}</h3>
                                                    <span class="text-[13px] font-medium text-slate-400" x-text="(currentIndex + 1) + ' / ' + images.length"></span>
                                                </div>
                                                <button @click="closeLightbox()" class="flex h-8 w-8 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 cursor-pointer">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            {{-- Main Image Area --}}
                                            <div class="relative flex flex-1 items-center justify-center bg-slate-50 px-4 py-4 sm:px-8 sm:py-6">
                                                {{-- Prev --}}
                                                <button @click="prev()" x-show="currentIndex > 0"
                                                    class="absolute left-3 z-10 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-md transition hover:bg-slate-50 sm:left-4 cursor-pointer">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                                </button>

                                                {{-- Image --}}
                                                <img :src="images[currentIndex].src" alt=""
                                                    class="max-h-[55vh] max-w-full rounded-lg object-contain shadow-sm" :key="currentIndex">

                                                {{-- Next --}}
                                                <button @click="next()" x-show="currentIndex < images.length - 1"
                                                    class="absolute right-3 z-10 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-md transition hover:bg-slate-50 sm:right-4 cursor-pointer">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </button>
                                            </div>

                                            {{-- Caption --}}
                                            <template x-if="images[currentIndex].caption">
                                                <div class="border-t border-slate-100 bg-white px-5 py-2.5">
                                                    <p class="text-[13px] text-slate-500" x-text="images[currentIndex].caption"></p>
                                                </div>
                                            </template>

                                            {{-- Thumbnail Strip --}}
                                            <div class="border-t border-slate-100 bg-white px-4 py-3">
                                                <div class="flex gap-2 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                                    <template x-for="(img, idx) in images" :key="idx">
                                                        <button @click="currentIndex = idx"
                                                            class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-lg border-2 transition sm:h-16 sm:w-16 cursor-pointer"
                                                            :class="currentIndex === idx ? 'border-[#1267df] shadow-md' : 'border-transparent opacity-60 hover:opacity-100'">
                                                            <img :src="img.src" alt="" class="h-full w-full object-cover">
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @endif

                        {{-- Share --}}
                        <div class="mt-10 border-t border-slate-200 pt-8">
                            <div class="flex items-center gap-4">
                                <span class="text-[13px] font-semibold text-slate-500">Bagikan galeri ini:</span>
                                <div class="flex gap-2" x-data="{
                                    copyLink() {
                                        navigator.clipboard.writeText(window.location.href).then(() => {
                                            alert('Tautan galeri berhasil disalin!');
                                        });
                                    }
                                }">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('landing.gallery.detail', $item->slug)) }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1877F2] text-white transition hover:-translate-y-0.5"><svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($item->title . ' - ' . route('landing.gallery.detail', $item->slug)) }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#25D366] text-white transition hover:-translate-y-0.5"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
                                    <button @click="copyLink" title="Salin Tautan" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-slate-500 transition hover:bg-slate-300 hover:text-slate-700 cursor-pointer"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <aside class="space-y-10">
                        {{-- Gallery Info Card --}}
                        <div class="rounded-2xl bg-white p-6 shadow-sm">
                            <h3 class="mb-4 text-[17px] font-bold text-[#0b326f]">Info Galeri</h3>
                            <div class="space-y-4">
                                @if($item->date_label)
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#1f63c5]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal</p>
                                            <p class="text-[13px] font-bold text-slate-700">{{ $item->date_label }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if($item->category)
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#1f63c5]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kategori</p>
                                            <p class="text-[13px] font-bold text-slate-700">{{ $item->category->name }}</p>
                                        </div>
                                    </div>
                                @endif
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#1f63c5]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jumlah Foto</p>
                                        <p class="text-[13px] font-bold text-slate-700">{{ $item->images_count }} Foto</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Related Gallery --}}
                        @if($relatedItems->isNotEmpty())
                            <div>
                                <h3 class="mb-5 text-[17px] font-bold text-[#0b326f]">Galeri Lainnya</h3>
                                <div class="space-y-5">
                                    @foreach($relatedItems as $related)
                                        <a href="{{ route('landing.gallery.detail', $related->slug) }}" class="group flex items-center gap-4">
                                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}"
                                                class="h-[4.5rem] w-[4.5rem] shrink-0 rounded-xl object-cover shadow-sm transition group-hover:opacity-80">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="line-clamp-2 text-[14px] font-bold leading-snug text-[#0b326f] transition group-hover:text-[#1a5ebd]">{{ $related->title }}</h4>
                                                <p class="mt-1 text-[12px] text-slate-400">{{ $related->images_count }} Foto</p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Back to Gallery --}}
                        <a href="{{ route('landing.gallery') }}" class="group inline-flex items-center gap-2 rounded-xl bg-[#eef4ff] px-5 py-3 text-[13px] font-bold text-[#1f63c5] transition hover:bg-[#dde9fb]">
                            <svg class="h-4 w-4 transition group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Lihat Semua Galeri
                        </a>
                    </aside>
                </div>
            </section>
        </main>

        <x-landing-footer />
    </div>
</x-layouts.landing>
