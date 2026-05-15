<x-layouts.cms>
    <x-slot:title>Tim / Pengurus</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola data pengurus dan pelayan jemaat.</p>
        <a href="{{ route('cms.team.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah</a>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($members as $m)
        <div class="rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-3">
                @if($m->photo)<img src="{{ str_starts_with($m->photo, 'http') ? $m->photo : (str_starts_with($m->photo, 'images/') ? asset($m->photo) : asset('storage/' . $m->photo)) }}" class="h-10 w-10 rounded-full object-cover">
                @else<div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-[11px] font-bold text-blue-600">{{ strtoupper(substr($m->name, 0, 2)) }}</div>@endif
                <div class="min-w-0 flex-1"><p class="truncate text-[12px] font-semibold text-slate-700">{{ $m->name }}</p><p class="text-[10px] text-slate-400">{{ $m->role }}</p></div>
            </div>
            <div class="mt-3 flex gap-1.5 border-t border-slate-100 pt-2.5">
                <a href="{{ route('cms.team.edit', $m) }}" class="flex-1 rounded-md bg-slate-50 py-1 text-center text-[10px] font-semibold text-slate-500 hover:bg-slate-100">Edit</a>
                <form method="POST" action="{{ route('cms.team.destroy', $m) }}" onsubmit="return confirm('Hapus?')" class="flex-1">@csrf @method('DELETE')<button class="w-full rounded-md bg-red-50 py-1 text-[10px] font-semibold text-red-500 hover:bg-red-100">Hapus</button></form>
            </div>
        </div>
        @empty<div class="col-span-full py-12 text-center text-[12px] text-slate-400">Belum ada anggota tim.</div>@endforelse
    </div>
</x-layouts.cms>
