<x-layouts.cms>
    <x-slot:title>{{ $statistic->exists ? 'Edit Statistik' : 'Tambah Statistik' }}</x-slot:title>
    <div class="mx-auto max-w-lg">
        <a href="{{ route('cms.statistics.index') }}" class="mb-4 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 hover:text-slate-600">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <form method="POST" action="{{ $statistic->exists ? route('cms.statistics.update', $statistic) : route('cms.statistics.store') }}">
            @csrf
            @if($statistic->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Label</label>
                        <input type="text" name="label" value="{{ old('label', $statistic->label) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Total Jemaat">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nilai</label>
                        <input type="text" name="value" value="{{ old('value', $statistic->value) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="1.200+">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Halaman</label>
                    <select name="page" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                        <option value="about" {{ old('page', $statistic->page) === 'about' ? 'selected' : '' }}>Tentang Kami</option>
                        <option value="home" {{ old('page', $statistic->page) === 'home' ? 'selected' : '' }}>Homepage</option>
                    </select>
                </div>
                <label class="flex cursor-pointer items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $statistic->exists ? $statistic->is_active : true) ? 'checked' : '' }} class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600">
                    <span class="text-[12px] font-medium text-slate-600">Aktif</span>
                </label>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.statistics.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $statistic->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
