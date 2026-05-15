<x-layouts.cms>
    <x-slot:title>Hero Banner</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola banner utama di halaman depan.</p>
        <a href="{{ route('cms.hero-sliders.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah</a>
    </div>
    <div class="space-y-2">
        @forelse($sliders as $s)
        <div class="flex items-center gap-4 rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
            @if($s->image)<img src="{{ asset('storage/' . $s->image) }}" class="h-12 w-20 rounded-lg object-cover" alt="">@endif
            <div class="min-w-0 flex-1">
                <p class="text-[12px] font-semibold text-slate-700">{{ $s->title }}</p>
                <p class="mt-0.5 text-[10px] text-slate-400">{{ $s->subtitle }} · {{ $s->is_active ? '✅ Active' : '⏸ Inactive' }}</p>
            </div>
            <div class="flex gap-1">
                <a href="{{ route('cms.hero-sliders.edit', $s) }}" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                <form method="POST" action="{{ route('cms.hero-sliders.destroy', $s) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-500"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
            </div>
        </div>
        @empty<div class="py-12 text-center text-[12px] text-slate-400">Belum ada hero banner.</div>@endforelse
    </div>
</x-layouts.cms>
