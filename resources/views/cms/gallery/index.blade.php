<x-layouts.cms>
    <x-slot:title>Galeri</x-slot:title>

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola dokumentasi foto kegiatan gereja.</p>
        <a href="{{ route('cms.gallery.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#154da0]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Album
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($items as $item)
        <div class="group overflow-hidden rounded-xl border border-slate-200/60 bg-white shadow-sm transition hover:shadow-md">
            <div class="relative aspect-[4/3] overflow-hidden">
                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                <span class="absolute right-2 top-2 rounded-full px-2 py-0.5 text-[9px] font-semibold {{ $item->status === 'published' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">{{ ucfirst($item->status) }}</span>
                <span class="absolute left-2 bottom-2 rounded-full bg-black/60 px-2 py-0.5 text-[9px] font-semibold text-white">{{ $item->images_count }} foto</span>
            </div>
            <div class="p-3">
                <p class="truncate text-[12px] font-semibold text-slate-700">{{ $item->title }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $item->date_label }}</p>
                @if($item->category)
                <span class="mt-1.5 inline-block rounded-full bg-blue-50 px-1.5 py-0.5 text-[9px] font-semibold text-blue-600">{{ $item->category->name }}</span>
                @endif
                <div class="mt-2.5 flex gap-1.5 border-t border-slate-100 pt-2.5">
                    @if($item->status === 'published' && $item->slug)
                    <a href="{{ route('landing.gallery.detail', $item->slug) }}" target="_blank" class="flex-1 rounded-md bg-blue-50 py-1 text-center text-[10px] font-semibold text-blue-500 transition hover:bg-blue-100">View</a>
                    @endif
                    <a href="{{ route('cms.gallery.edit', $item) }}" class="flex-1 rounded-md bg-slate-50 py-1 text-center text-[10px] font-semibold text-slate-500 transition hover:bg-slate-100">Edit</a>
                    <form method="POST" action="{{ route('cms.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus album dan semua fotonya?')" class="flex-1">
                        @csrf @method('DELETE')
                        <button class="w-full rounded-md bg-red-50 py-1 text-[10px] font-semibold text-red-500 transition hover:bg-red-100">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-[12px] text-slate-400">Belum ada galeri. <a href="{{ route('cms.gallery.create') }}" class="font-semibold text-blue-600">Tambah sekarang</a></div>
        @endforelse
    </div>

    @if($items->hasPages())<div class="mt-4">{{ $items->links() }}</div>@endif
</x-layouts.cms>
