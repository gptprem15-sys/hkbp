<x-layouts.cms>
    <x-slot:title>Statistik</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Angka-angka statistik yang tampil di website.</p>
        <a href="{{ route('cms.statistics.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah</a>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($statistics as $s)
        <div class="rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm text-center">
            <p class="text-2xl font-extrabold text-[#0b326f]">{{ $s->value }}</p>
            <p class="mt-0.5 text-[12px] text-slate-500">{{ $s->label }}</p>
            <p class="mt-1 text-[9px] font-semibold text-slate-400 uppercase">{{ $s->page }}</p>
            <div class="mt-2.5 flex gap-1.5 border-t border-slate-100 pt-2.5">
                <a href="{{ route('cms.statistics.edit', $s) }}" class="flex-1 rounded-md bg-slate-50 py-1 text-center text-[10px] font-semibold text-slate-500 hover:bg-slate-100">Edit</a>
                <form method="POST" action="{{ route('cms.statistics.destroy', $s) }}" onsubmit="return confirm('Hapus?')" class="flex-1">@csrf @method('DELETE')<button class="w-full rounded-md bg-red-50 py-1 text-[10px] font-semibold text-red-500 hover:bg-red-100">Hapus</button></form>
            </div>
        </div>
        @empty<div class="col-span-full py-12 text-center text-[12px] text-slate-400">Belum ada statistik.</div>@endforelse
    </div>
</x-layouts.cms>
