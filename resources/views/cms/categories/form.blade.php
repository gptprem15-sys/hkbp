<x-layouts.cms>
    <x-slot:title>{{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</x-slot:title>
    <div class="mx-auto max-w-lg">
        <a href="{{ route('cms.categories.index') }}" class="mb-4 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali</a>
        <form method="POST" action="{{ $category->exists ? route('cms.categories.update', $category) : route('cms.categories.store') }}">
            @csrf @if($category->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tipe</label>
                        <select name="type" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <option value="post" {{ old('type', $category->type) === 'post' ? 'selected' : '' }}>Berita</option>
                            <option value="gallery" {{ old('type', $category->type) === 'gallery' ? 'selected' : '' }}>Galeri</option>
                            <option value="event" {{ old('type', $category->type) === 'event' ? 'selected' : '' }}>Kegiatan</option>
                        </select></div>
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Warna</label>
                        <input type="color" name="color" value="{{ old('color', $category->color ?? '#2563eb') }}" class="h-[34px] w-full rounded-lg border border-slate-200 px-1.5 focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                </div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ old('description', $category->description) }}</textarea></div>
                <label class="flex cursor-pointer items-center gap-2"><input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->exists ? $category->is_active : true) ? 'checked' : '' }} class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600">
                    <span class="text-[12px] font-medium text-slate-600">Aktif</span></label>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.categories.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $category->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
