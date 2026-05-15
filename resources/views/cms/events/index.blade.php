<x-layouts.cms>
    <x-slot:title>Jadwal / Kegiatan</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola jadwal ibadah dan kegiatan jemaat.</p>
        <a href="{{ route('cms.events.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Kegiatan
        </a>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200/60 bg-white shadow-sm">
        <table class="w-full text-left">
            <thead class="border-b border-slate-100 bg-slate-50/50">
                <tr>
                    <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Kegiatan</th>
                    <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Waktu</th>
                    <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Lokasi</th>
                    <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Status</th>
                    <th class="px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($events as $event)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-3"><p class="text-[12px] font-semibold text-slate-700">{{ $event->title }}</p>@if($event->category)<span class="text-[10px] text-slate-400">{{ $event->category->name }}</span>@endif</td>
                    <td class="px-4 py-3 text-[11px] text-slate-500">{{ $event->start_date->format('d M Y') }}<br><span class="text-slate-400">{{ $event->time_label }}</span></td>
                    <td class="px-4 py-3 text-[11px] text-slate-400">{{ $event->location ?? '—' }}</td>
                    <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $event->status === 'published' ? 'bg-emerald-50 text-emerald-600' : ($event->status === 'cancelled' ? 'bg-red-50 text-red-500' : 'bg-amber-50 text-amber-600') }}">{{ ucfirst($event->status) }}</span></td>
                    <td class="px-4 py-3"><div class="flex gap-1">
                        <a href="{{ route('cms.events.edit', $event) }}" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                        <form method="POST" action="{{ route('cms.events.destroy', $event) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-500"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                    </div></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-[12px] text-slate-400">Belum ada kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($events->hasPages())<div class="border-t border-slate-100 px-4 py-3">{{ $events->links() }}</div>@endif
    </div>
</x-layouts.cms>
