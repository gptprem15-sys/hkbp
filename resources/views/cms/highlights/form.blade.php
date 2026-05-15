<x-layouts.cms>
    <x-slot:title>{{ $highlight->exists ? 'Edit Highlight' : 'Tambah Highlight' }}</x-slot:title>
    <div class="mx-auto max-w-lg">
        <a href="{{ route('cms.highlights.index') }}" class="mb-4 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali</a>
        <form method="POST" action="{{ $highlight->exists ? route('cms.highlights.update', $highlight) : route('cms.highlights.store') }}">
            @csrf @if($highlight->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Judul</label><input type="text" name="title" value="{{ old('title', $highlight->title) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi</label><textarea name="description" rows="2" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ old('description', $highlight->description) }}</textarea></div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Icon SVG</label><textarea name="icon_svg" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 font-mono text-[11px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder='<path d="..."/>'>{{ old('icon_svg', $highlight->icon_svg) }}</textarea><p class="mt-0.5 text-[10px] text-slate-400">Paste SVG path content (tanpa &lt;svg&gt; wrapper)</p></div>
                <label class="flex cursor-pointer items-center gap-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $highlight->exists ? $highlight->is_active : true) ? 'checked' : '' }} class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600"><span class="text-[12px] font-medium text-slate-600">Aktif</span></label>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.highlights.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $highlight->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
