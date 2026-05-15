<x-layouts.cms>
    <x-slot:title>Dashboard</x-slot:title>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($stats as $stat)
        <div class="rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg
                    {{ $stat['color'] === 'blue' ? 'bg-blue-50 text-blue-600' : '' }}
                    {{ $stat['color'] === 'purple' ? 'bg-purple-50 text-purple-600' : '' }}
                    {{ $stat['color'] === 'amber' ? 'bg-amber-50 text-amber-600' : '' }}
                    {{ $stat['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-600' : '' }}">
                    @if($stat['icon'] === 'document')
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                    @elseif($stat['icon'] === 'photo')
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @elseif($stat['icon'] === 'calendar')
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @else
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01"/></svg>
                    @endif
                </div>
                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-600">{{ $stat['published'] }} published</span>
            </div>
            <p class="mt-3 text-xl font-bold text-slate-800">{{ $stat['value'] }}</p>
            <p class="mt-0.5 text-[11px] text-slate-400">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Recent Content --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        {{-- Recent Posts --}}
        <div class="rounded-xl border border-slate-200/60 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <h3 class="text-[12px] font-semibold text-slate-700">Berita Terbaru</h3>
                <a href="{{ route('cms.posts.index') }}" class="text-[11px] font-medium text-blue-600 hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentPosts as $post)
                <a href="{{ route('cms.posts.edit', $post) }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-slate-50">
                    @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="" class="h-8 w-8 rounded-md object-cover">
                    @else
                    <div class="flex h-8 w-8 items-center justify-center rounded-md bg-slate-100 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[12px] font-semibold text-slate-700">{{ $post->title }}</p>
                        <p class="text-[10px] text-slate-400">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                        {{ $post->status }}
                    </span>
                </a>
                @empty
                <div class="px-4 py-6 text-center text-[12px] text-slate-400">Belum ada berita</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Gallery --}}
        <div class="rounded-xl border border-slate-200/60 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <h3 class="text-[12px] font-semibold text-slate-700">Galeri Terbaru</h3>
                <a href="{{ route('cms.gallery.index') }}" class="text-[11px] font-medium text-blue-600 hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentGallery as $item)
                <a href="{{ route('cms.gallery.edit', $item) }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-slate-50">
                    <img src="{{ asset($item->image) }}" alt="" class="h-8 w-8 rounded-md object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[12px] font-semibold text-slate-700">{{ $item->title }}</p>
                        <p class="text-[10px] text-slate-400">{{ $item->date_label }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                        {{ $item->status }}
                    </span>
                </a>
                @empty
                <div class="px-4 py-6 text-center text-[12px] text-slate-400">Belum ada galeri</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.cms>
