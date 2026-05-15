<x-layouts.cms>
    <x-slot:title>FAQ</x-slot:title>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[12px] text-slate-400">Kelola pertanyaan yang sering diajukan.</p>
        <a href="{{ route('cms.faqs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#1a5ebd] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah FAQ</a>
    </div>
    <div class="space-y-2">
        @forelse($faqs as $faq)
        <div class="flex items-start gap-3 rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[11px] font-bold text-blue-600">{{ $loop->iteration }}</div>
            <div class="min-w-0 flex-1">
                <p class="text-[12px] font-semibold text-slate-700">{{ $faq->question }}</p>
                <p class="mt-0.5 text-[11px] leading-relaxed text-slate-400">{{ Str::limit($faq->answer, 100) }}</p>
                <div class="mt-1.5 flex gap-1.5">
                    <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-semibold text-slate-500">{{ $faq->page }}</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $faq->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">{{ $faq->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>
            <div class="flex gap-1">
                <a href="{{ route('cms.faqs.edit', $faq) }}" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                <form method="POST" action="{{ route('cms.faqs.destroy', $faq) }}" onsubmit="return confirm('Hapus FAQ ini?')">@csrf @method('DELETE')<button class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-500"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
            </div>
        </div>
        @empty
        <div class="py-12 text-center text-[12px] text-slate-400">Belum ada FAQ.</div>
        @endforelse
    </div>
</x-layouts.cms>
