<x-layouts.landing>
    <div class="min-h-screen bg-[#fafbfc]">
        <x-landing-navbar />

        <main class="pt-[72px]">
            {{-- Header Banner --}}
            <section class="relative overflow-hidden bg-[#073f87]">
                

                <div class="relative z-20 mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                    {{-- Breadcrumbs --}}
                    <nav class="mb-6 flex text-[13px] text-blue-100/80">
                        <ol class="flex items-center space-x-2">
                            <li><a href="{{ route('landing') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><span class="mx-1.5 opacity-50">&rsaquo;</span></li>
                            <li><a href="{{ route('landing.posts') }}" class="hover:text-white transition">Berita</a></li>
                            <li><span class="mx-1.5 opacity-50">&rsaquo;</span></li>
                            <li class="text-white truncate max-w-[200px] sm:max-w-md">{{ $post->title }}</li>
                        </ol>
                    </nav>

                    <div class="max-w-3xl">
                        @if($post->category)
                            <span class="inline-flex items-center rounded bg-[#1f63c5] px-2.5 py-1 text-[11px] font-bold tracking-wider text-white mb-4">
                                {{ strtoupper($post->category->name) }}
                            </span>
                        @endif
                        
                        <h1 class="text-3xl font-bold leading-tight text-white sm:text-4xl md:text-[2.75rem] md:leading-[1.15]">
                            {{ $post->title }}
                        </h1>
                        
                        <div class="mt-6 flex flex-wrap items-center gap-4 text-[13px] text-blue-100/90 sm:text-sm">
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                            </div>
                            <span class="opacity-40">&bull;</span>
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ $post->author?->name ?? 'Tim Redaksi' }}
                            </div>
                            <span class="opacity-40">&bull;</span>
                            <div class="flex items-center gap-1.5">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                {{ rand(100, 500) }} kali dilihat
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-16 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-[1fr_320px]">
                    {{-- Main Content --}}
                    <div>
                        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                            <img src="{{ asset($post->featured_image ? 'storage/' . $post->featured_image : 'images/landing/news-card.jpg') }}" alt="{{ $post->title }}" class="w-full aspect-[16/9] object-cover">
                        </div>
                        
                        @php
                            $body = $post->body;
                            $body = preg_replace_callback('/<p><a href="([^"]+)"[^>]*>(.*?)<\/a><\/p>/', function($matches) {
                                $url = $matches[1];
                                $text = $matches[2];
                                
                                // Cek apakah ini internal link
                                $isInternal = Str::contains($url, request()->getHost()) || Str::startsWith($url, '/') || Str::startsWith($url, 'http://localhost') || Str::startsWith($url, 'https://hkbpbrajaemas.com');
                                
                                if ($isInternal) {
                                    $slug = collect(explode('/', rtrim($url, '/')))->last();
                                    // Hilangkan query string jika ada
                                    $slug = explode('?', $slug)[0];
                                    
                                    $relatedPost = \App\Models\Post::where('slug', $slug)->first();
                                    
                                    if ($relatedPost) {
                                        return view('components.baca-juga-card', ['post' => $relatedPost])->render();
                                    }
                                }
                                
                                // External link atau internal yg tidak ketemu post-nya
                                return '<p><a href="' . $url . '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>' . $text . '</a></p>';
                            }, $body);
                        @endphp
                        
                        <article class="mt-8 prose prose-slate max-w-none prose-a:text-[#1a5ebd] prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl">
                            {!! $body !!}
                        </article>

                        {{-- Share & Navigation --}}
                        <div class="mt-10 border-t border-slate-200 pt-8">
                            <div class="flex items-center gap-4">
                                <span class="text-[13px] font-semibold text-slate-500">Bagikan artikel ini:</span>
                                <div class="flex gap-2" x-data="{
                                    copyLink() {
                                        navigator.clipboard.writeText(window.location.href).then(() => {
                                            alert('Tautan artikel berhasil disalin!');
                                        });
                                    }
                                }">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1877F2] text-white transition hover:-translate-y-0.5"><svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . request()->url()) }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#25D366] text-white transition hover:-translate-y-0.5"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
                                    <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0088cc] text-white transition hover:-translate-y-0.5"><svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg></a>
                                    <button @click="copyLink" title="Salin Tautan" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-slate-500 transition hover:bg-slate-300 hover:text-slate-700"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg></button>
                                </div>
                            </div>

                            <div class="mt-8 grid grid-cols-2 gap-4">
                                @if($prevPost)
                                    <a href="{{ route('landing.post', $prevPost->slug) }}" class="flex items-center gap-3 rounded-xl bg-blue-50/50 p-4 transition hover:bg-blue-50">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-blue-600 shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Artikel Sebelumnya</p>
                                            <p class="mt-0.5 truncate text-[13px] font-bold text-[#0b326f]">{{ $prevPost->title }}</p>
                                        </div>
                                    </a>
                                @else
                                    <div></div>
                                @endif

                                @if($nextPost)
                                    <a href="{{ route('landing.post', $nextPost->slug) }}" class="flex items-center justify-end gap-3 rounded-xl bg-blue-50/50 p-4 text-right transition hover:bg-blue-50">
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Artikel Selanjutnya</p>
                                            <p class="mt-0.5 truncate text-[13px] font-bold text-[#0b326f]">{{ $nextPost->title }}</p>
                                        </div>
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-blue-600 shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </div>
                                    </a>
                                @else
                                    <div></div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <aside class="space-y-10">
                        {{-- Popular Posts --}}
                        <div>
                            <h3 class="mb-5 text-[17px] font-bold text-[#0b326f]">Berita Populer</h3>
                            <div class="space-y-5">
                                @forelse($popularPosts as $pop)
                                    <a href="{{ route('landing.post', $pop->slug) }}" class="group flex items-center gap-4">
                                        <img src="{{ asset($pop->featured_image ? 'storage/' . $pop->featured_image : 'images/landing/news-card.jpg') }}" alt="" class="h-[4.5rem] w-[4.5rem] shrink-0 rounded-xl object-cover shadow-sm transition group-hover:opacity-80">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="line-clamp-2 text-[14px] font-bold leading-snug text-[#0b326f] transition group-hover:text-[#1a5ebd]">{{ $pop->title }}</h4>
                                            <p class="mt-1 text-[12px] text-slate-400">{{ $pop->published_at?->format('d M Y') ?? $pop->created_at->format('d M Y') }}</p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-[13px] text-slate-400">Belum ada berita populer.</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- Categories --}}
                        <div>
                            <h3 class="mb-5 text-[17px] font-bold text-[#0b326f]">Kategori</h3>
                            <ul class="space-y-3">
                                @foreach($categories as $cat)
                                    <li>
                                        <a href="{{ route('landing.posts') }}" class="group flex items-center justify-between py-1 transition">
                                            <span class="text-[14px] font-medium text-slate-600 group-hover:text-[#1a5ebd]">{{ $cat->name }}</span>
                                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#eef4ff] text-[12px] font-bold text-[#1a5ebd]">{{ $cat->posts_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Author Box --}}
                        <div>
                            <h3 class="mb-5 text-[17px] font-bold text-[#0b326f]">Tentang Penulis</h3>
                            <div class="flex items-start gap-5">
                                <div class="flex h-[3.25rem] w-[3.25rem] shrink-0 items-center justify-center rounded-full bg-[#1a5ebd] text-white shadow-md">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-[14px] font-bold text-[#1f63c5]">{{ $post->author?->name ?? 'Administrator' }}</h4>
                                    <p class="mt-1.5 text-[12px] leading-[1.6] text-slate-500">Tim yang bertanggung jawab dalam menyediakan informasi dan berita terkini seputar kegiatan, pelayanan, dan pembangunan di HKBP Braja Emas.</p>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>
        </main>
        
        <x-landing-footer />
    </div>
</x-layouts.landing>
