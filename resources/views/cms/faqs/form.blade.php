<x-layouts.cms>
    <x-slot:title>{{ $faq->exists ? 'Edit FAQ' : 'Tambah FAQ' }}</x-slot:title>
    <div class="mx-auto max-w-xl">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">{{ $faq->exists ? 'Edit FAQ' : 'Tambah FAQ' }}</h1>
            <div class="mt-2 flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <a href="{{ route('cms.faqs.index') }}" class="hover:text-[#1a5ebd]">Beranda</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('cms.faqs.index') }}" class="hover:text-[#1a5ebd]">FAQ</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-400">{{ $faq->exists ? 'Edit FAQ' : 'Tambah FAQ' }}</span>
            </div>
        </div>

        <form method="POST" action="{{ $faq->exists ? route('cms.faqs.update', $faq) : route('cms.faqs.store') }}">
            @csrf @if($faq->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pertanyaan</label>
                    <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jawaban</label>
                    <textarea name="answer" rows="3" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ old('answer', $faq->answer) }}</textarea></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Halaman</label>
                        <select name="page" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <option value="home" {{ old('page', $faq->page) === 'home' ? 'selected' : '' }}>Homepage</option>
                            <option value="about" {{ old('page', $faq->page) === 'about' ? 'selected' : '' }}>Tentang Kami</option>
                            <option value="gallery" {{ old('page', $faq->page) === 'gallery' ? 'selected' : '' }}>Galeri</option>
                        </select></div>
                    <div class="flex items-end"><label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3 py-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->exists ? $faq->is_active : true) ? 'checked' : '' }} class="h-3.5 w-3.5 rounded border-slate-300 text-blue-600">
                        <span class="text-[12px] font-medium text-slate-600">Aktif</span>
                    </label></div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.faqs.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $faq->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
