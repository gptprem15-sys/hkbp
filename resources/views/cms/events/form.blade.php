<x-layouts.cms>
    <x-slot:title>{{ $event->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan' }}</x-slot:title>
    <div class="mx-auto max-w-xl">
        <a href="{{ route('cms.events.index') }}" class="mb-4 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali</a>
        <form method="POST" action="{{ $event->exists ? route('cms.events.update', $event) : route('cms.events.store') }}" enctype="multipart/form-data">
            @csrf @if($event->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama Kegiatan</label>
                    <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kategori</label>
                        <select name="category_id" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <option value="">— Pilih —</option>
                            @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                        </select></div>
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select></div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Mulai</label>
                        <input type="datetime-local" name="start_date" value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Selesai</label>
                        <input type="datetime-local" name="end_date" value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Waktu</label>
                        <input type="text" name="time_label" value="{{ old('time_label', $event->time_label) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="09:00 - 11:00 WIB"></div>
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $event->location) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                </div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ old('description', $event->description) }}</textarea></div>
                <label class="flex cursor-pointer items-center gap-2">
                    <input type="hidden" name="is_recurring" value="0">
                    <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring', $event->is_recurring) ? 'checked' : '' }} class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600">
                    <span class="text-[12px] font-medium text-slate-600">Kegiatan Berulang</span>
                </label>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.events.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $event->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
