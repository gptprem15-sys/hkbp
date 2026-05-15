<x-layouts.cms>
    <x-slot:title>{{ $post->exists ? 'Edit Artikel' : 'Buat Artikel' }}</x-slot:title>

    <form method="POST" action="{{ $post->exists ? route('cms.posts.update', $post) : route('cms.posts.store') }}" enctype="multipart/form-data" 
        x-data="{ 
            title: '{{ old('title', $post->title) }}', 
            excerpt: '{{ old('excerpt', $post->excerpt) }}',
            status: '{{ old('status', $post->status ?? 'draft') }}',
            isFeatured: {{ old('is_featured', $post->is_featured ?? 0) ? 'true' : 'false' }},
            get slug() { return this.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, ''); },
            imagePreview: '{{ $post->featured_image ? asset('storage/' . $post->featured_image) : '' }}',
            handleImageUpload(e) {
                const file = e.target.files[0];
                if (file) {
                    this.imagePreview = URL.createObjectURL(file);
                }
            }
        }">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">{{ $post->exists ? 'Edit Artikel' : 'Buat Artikel' }}</h1>
            <div class="mt-2 flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <a href="{{ route('cms.posts.index') }}" class="hover:text-[#1a5ebd]">Beranda</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('cms.posts.index') }}" class="hover:text-[#1a5ebd]">Berita / Artikel</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-400">{{ $post->exists ? 'Edit Artikel' : 'Buat Artikel' }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            {{-- Left Column (Main Form) --}}
            <div class="flex-1 space-y-6">
                
                {{-- Informasi Artikel --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5">
                        <h2 class="text-[15px] font-bold text-slate-800">Informasi Artikel</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Isi detail artikel yang akan ditampilkan di website.</p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Judul Artikel <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="title.length + '/100'"></span>
                            </div>
                            <input type="text" name="title" x-model="title" required maxlength="100"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" 
                                placeholder="Masukkan judul artikel yang menarik dan informatif">
                            @error('title')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-[12px] font-semibold text-slate-700">Konten Artikel <span class="text-red-500">*</span></label>
                            <div class="rounded-lg border border-slate-200 bg-white">
                                <div id="quill-editor" class="min-h-[400px] sm:min-h-[600px] w-full rounded-b-lg">{!! old('body', $post->body) !!}</div>
                            </div>
                            <textarea name="body" id="body-hidden" class="hidden"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column (Sidebar) --}}
            <div class="w-full shrink-0 space-y-6 lg:w-[320px]">
                
                {{-- Publikasi --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Publikasi</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Atur status dan waktu publikasi artikel.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="mb-2 block text-[12px] font-semibold text-slate-700">Status <span class="text-red-500">*</span></label>
                            <input type="hidden" name="status" :value="status">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="status = 'draft'" 
                                    :class="status === 'draft' ? 'border-blue-500 bg-blue-50 text-blue-600' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                                    class="flex items-center justify-center gap-1.5 rounded-lg border px-3 py-2 text-[12px] font-medium transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Draft
                                </button>
                                <button type="button" @click="status = 'published'"
                                    :class="status === 'published' ? 'border-emerald-500 bg-emerald-50 text-emerald-600' : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                                    class="flex items-center justify-center gap-1.5 rounded-lg border px-3 py-2 text-[12px] font-medium transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                                    Publik
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-[12px] font-semibold text-slate-700">Terbitkan Pada</label>
                            <div class="space-y-2" x-data="{ publishTime: '{{ old('published_at', $post->published_at) ? 'schedule' : 'now' }}' }">
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="publish_time" value="now" x-model="publishTime" class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-[12px] text-slate-700">Sekarang</span>
                                </label>
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="publish_time" value="schedule" x-model="publishTime" class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-[12px] text-slate-700">Jadwalkan</span>
                                </label>
                                
                                <div x-show="publishTime === 'schedule'" style="display: none;" class="mt-2">
                                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-[12px] text-slate-400 focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kategori & Tag --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Kategori & Tag</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelompokkan artikel Anda.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="mb-2 block text-[12px] font-semibold text-slate-700">Kategori <span class="text-red-500">*</span></label>
                            
                            <div class="max-h-48 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/50 p-2">
                                <div class="space-y-1">
                                    @php
                                        $selectedCategories = old('categories', $post->exists ? $post->categories->pluck('id')->toArray() : []);
                                    @endphp
                                    @foreach($categories as $cat)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-md px-2 py-1.5 transition hover:bg-white hover:shadow-sm">
                                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" {{ in_array($cat->id, $selectedCategories) ? 'checked' : '' }}>
                                        <span class="text-[12px] font-medium text-slate-700">{{ $cat->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('categories')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label class="mb-1 block text-[12px] font-semibold text-slate-700">Tag (Opsional)</label>
                            <input type="text" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Tambah tag, lalu tekan Enter">
                            <p class="mt-1 text-[10px] text-slate-400">Contoh: ibadah, natal, kegiatan</p>
                        </div>
                    </div>
                </div>

                {{-- Opsi Lainnya --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Opsi Lainnya</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Pengaturan tambahan artikel.</p>
                    </div>

                    <div class="space-y-4">
                        <label class="flex cursor-pointer items-center justify-between">
                            <div>
                                <span class="block text-[12px] font-medium text-slate-700">Artikel Unggulan</span>
                                <span class="block text-[10px] text-slate-400">Tampilkan artikel ini di halaman utama</span>
                            </div>
                            <div class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" :class="isFeatured ? 'bg-blue-600' : 'bg-slate-200'" @click="isFeatured = !isFeatured">
                                <input type="hidden" name="is_featured" :value="isFeatured ? 1 : 0">
                                <span aria-hidden="true" class="inline-block h-4 w-4 translate-x-0 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="isFeatured ? 'translate-x-4' : 'translate-x-0'"></span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Gambar Utama (Cover) --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Gambar Utama (Cover)</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Gambar thumbnail untuk artikel.</p>
                    </div>

                    <div class="group relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 transition hover:bg-slate-100" 
                         :class="imagePreview ? 'border-none' : ''">
                        <input type="file" name="featured_image" accept="image/png, image/jpeg, image/webp" @change="handleImageUpload" class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">
                        
                        <template x-if="imagePreview">
                            <div class="absolute inset-0 h-full w-full group-hover:opacity-90">
                                <img :src="imagePreview" class="h-full w-full object-cover" alt="Preview Cover">
                                <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition-opacity hover:opacity-100">
                                    <span class="rounded-lg bg-white/95 px-3 py-1.5 text-[11px] font-bold text-slate-700 shadow-sm">Ganti Gambar</span>
                                </div>
                            </div>
                        </template>

                        <template x-if="!imagePreview">
                            <div class="flex flex-col items-center justify-center p-4 text-center">
                                <div class="mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-sm">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </div>
                                <p class="text-[12px] font-semibold text-slate-700">Upload Gambar</p>
                                <p class="mt-0.5 text-[10px] text-slate-400">PNG, JPG (Maks. 2MB)</p>
                            </div>
                        </template>
                    </div>
                    @error('featured_image')
                        <p class="mt-2 text-[11px] font-medium text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pengaturan SEO / Meta --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Detail & SEO</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Pengaturan URL dan ringkasan bacaan.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Slug (URL) <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="slug.length + '/75'"></span>
                            </div>
                            <div class="flex rounded-lg shadow-sm">
                                <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-200 bg-slate-50 px-2 text-[11px] text-slate-500">/berita/</span>
                                <input type="text" :value="slug" readonly class="block w-full min-w-0 flex-1 rounded-none rounded-r-lg border border-slate-200 px-3 py-2 text-[12px] text-slate-500 bg-slate-50 focus:border-slate-200 focus:outline-none focus:ring-0">
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Ringkasan Artikel</label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="excerpt.length + '/160'"></span>
                            </div>
                            <textarea name="excerpt" x-model="excerpt" rows="3" maxlength="160"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" 
                                placeholder="Tulis ringkasan singkat..."></textarea>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Bottom Actions --}}
        <div class="sticky bottom-0 z-40 mt-6 flex items-center justify-between border-t border-slate-200/80 bg-white/90 px-2 py-4 backdrop-blur-md">
            <a href="{{ route('cms.posts.index') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-[12px] font-medium text-slate-600 shadow-sm hover:bg-slate-50">Batalkan</a>
            <div class="flex gap-3">
                <button type="submit" @click="status = 'draft'" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-[12px] font-semibold text-[#1a5ebd] shadow-sm transition hover:bg-slate-50">
                    <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Simpan Draft</span>
                </button>
                <button type="submit" @click="status = 'published'" class="rounded-lg bg-[#1a5ebd] px-5 py-2.5 text-[12px] font-bold text-white shadow-sm transition hover:bg-[#154da0]">
                    <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Publikasikan Artikel</span>
                </button>
            </div>
        </div>
    </form>

    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <style>
        .ql-editor { font-family: inherit; font-size: 14px; min-height: 400px; }
        @media (min-width: 640px) { .ql-editor { min-height: 600px; } }
        .ql-toolbar.ql-snow { border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; border-color: #e2e8f0; }
        .ql-container.ql-snow { border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; border-color: #e2e8f0; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var quill = new Quill('#quill-editor', {
                theme: 'snow',
                placeholder: 'Tulis konten artikel di sini...',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image'],
                        ['clean']
                    ]
                }
            });

            var bodyTextarea = document.querySelector('#body-hidden');
            quill.on('text-change', function() {
                var html = quill.root.innerHTML;
                if (html === '<p><br></p>') html = '';
                bodyTextarea.value = html;
            });
            
            // Set initial value
            var initialHtml = quill.root.innerHTML;
            if (initialHtml === '<p><br></p>') initialHtml = '';
            bodyTextarea.value = initialHtml;
        });
    </script>
</x-layouts.cms>
