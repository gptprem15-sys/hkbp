<x-layouts.cms>
    <x-slot:title>Kategori</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola kategori untuk berita, galeri, dan kegiatan.</p>
        <a href="{{ route('cms.categories.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah</a>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200/60 bg-white shadow-sm">
        <table class="w-full text-left"><thead class="border-b border-slate-100 bg-slate-50/50"><tr>
            <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nama</th>
            <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Tipe</th>
            <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Status</th>
            <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400"></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($categories as $cat)
            <tr class="hover:bg-slate-50/50">
                <td class="px-4 py-3"><div class="flex items-center gap-2">@if($cat->color)<span class="h-2.5 w-2.5 rounded-full" style="background:{{ $cat->color }}"></span>@endif<span class="text-[12px] font-semibold text-slate-700">{{ $cat->name }}</span></div></td>
                <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">{{ $cat->type }}</span></td>
                <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $cat->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td class="px-4 py-3"><div class="flex gap-1">
                    <a href="{{ route('cms.categories.edit', $cat) }}" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    <form method="POST" action="{{ route('cms.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-500"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                </div></td>
            </tr>
            @empty<tr><td colspan="4" class="px-4 py-10 text-center text-[12px] text-slate-400">Belum ada kategori.</td></tr>@endforelse
        </tbody></table>
    </div>
</x-layouts.cms>
