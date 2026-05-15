<x-layouts.cms>
    <x-slot:title>Berita / Artikel</x-slot:title>

    {{-- Header --}}
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola semua berita dan artikel website.</p>
        <a href="{{ route('cms.posts.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#154da0]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Berita
        </a>
    </div>

    {{-- Filters --}}
    <div class="mb-4 flex flex-col gap-2 sm:flex-row">
        <form method="GET" action="{{ route('cms.posts.index') }}" class="flex flex-1 flex-wrap gap-2">
            <div class="relative flex-1">
                <svg class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita..." class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-8 pr-3 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
            </div>
            <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
            <button type="submit" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Filter</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200/60 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-slate-100 bg-slate-50/50">
                    <tr>
                        <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Judul</th>
                        <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Kategori</th>
                        <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Status</th>
                        <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                        <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($posts as $post)
                    <tr class="transition hover:bg-slate-50/50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" class="h-8 w-8 rounded-md object-cover" alt="">
                                @else
                                <div class="flex h-8 w-8 items-center justify-center rounded-md bg-slate-100"><svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-[12px] font-semibold text-slate-700">{{ $post->title }}</p>
                                    @if($post->excerpt)<p class="mt-0.5 truncate text-[10px] text-slate-400">{{ Str::limit($post->excerpt, 50) }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($post->category)
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-600">{{ $post->category->name }}</span>
                            @else
                            <span class="text-[10px] text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold
                                {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                {{ $post->status === 'draft' ? 'bg-amber-50 text-amber-600' : '' }}
                                {{ $post->status === 'archived' ? 'bg-slate-100 text-slate-500' : '' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[11px] text-slate-400">{{ $post->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('landing.post', $post->slug) }}" target="_blank" class="rounded-md p-1.5 text-slate-400 transition hover:bg-blue-50 hover:text-blue-600" title="Lihat Artikel">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('cms.posts.edit', $post) }}" class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" title="Edit">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('cms.posts.destroy', $post) }}" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-md p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-500" title="Hapus">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-[12px] text-slate-400">Belum ada berita. <a href="{{ route('cms.posts.create') }}" class="font-semibold text-blue-600 hover:underline">Tambah sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
        <div class="border-t border-slate-100 px-4 py-3">{{ $posts->links() }}</div>
        @endif
    </div>
</x-layouts.cms>
