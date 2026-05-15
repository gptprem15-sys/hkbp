<x-layouts.cms>
    <x-slot:title>Service Highlights</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">4 kartu layanan di halaman depan.</p>
        <a href="{{ route('cms.highlights.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah</a>
    </div>
    <div class="grid gap-3 sm:grid-cols-2">
        @forelse($highlights as $h)
        <div class="rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between"><div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $h->icon_svg !!}</svg></div>
            <div class="flex gap-1"><a href="{{ route('cms.highlights.edit', $h) }}" class="rounded-md p-1 text-slate-400 hover:bg-slate-100"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
            <form method="POST" action="{{ route('cms.highlights.destroy', $h) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="rounded-md p-1 text-slate-400 hover:bg-red-50 hover:text-red-500"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form></div></div>
            <h3 class="mt-2 text-[12px] font-semibold text-slate-700">{{ $h->title }}</h3>
            <p class="mt-0.5 text-[11px] text-slate-400">{{ $h->description }}</p>
        </div>
        @empty<div class="col-span-full py-12 text-center text-[12px] text-slate-400">Belum ada highlight.</div>@endforelse
    </div>
</x-layouts.cms>
