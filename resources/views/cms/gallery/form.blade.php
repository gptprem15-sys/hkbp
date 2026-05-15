<x-layouts.cms>
    <x-slot:title>{{ $item->exists ? 'Edit Galeri' : 'Buat Galeri' }}</x-slot:title>

    <form method="POST" action="{{ $item->exists ? route('cms.gallery.update', $item) : route('cms.gallery.store') }}" enctype="multipart/form-data" 
        x-data='{ 
            title: @json(old("title", $item->title ?? "")), 
            description: @json(old("description", $item->description ?? "")),
            status: @json(old("status", $item->status ?? "draft")),
            isFeatured: {{ old("is_featured", $item->is_featured ?? 0) ? "true" : "false" }},
            get slug() { return (this.title || "").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)+/g, ""); },
            files: [],
            coverPreview: @json($item->image ? asset("storage/" . $item->image) : ""),
            handleCoverUpload(e) {
                const file = e.target.files[0];
                if (file) {
                    this.coverPreview = URL.createObjectURL(file);
                }
            }
        }'>
        @csrf
        @if($item->exists) @method('PUT') @endif

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">{{ $item->exists ? 'Edit Galeri' : 'Buat Galeri' }}</h1>
            <div class="mt-2 flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <a href="{{ route('cms.gallery.index') }}" class="hover:text-[#1a5ebd]">Beranda</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('cms.gallery.index') }}" class="hover:text-[#1a5ebd]">Galeri</a>
                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-400">{{ $item->exists ? 'Edit Galeri' : 'Buat Galeri' }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            {{-- Left Column (Main Form) --}}
            <div class="flex-1 space-y-6">
                
                {{-- Informasi Galeri --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5">
                        <h2 class="text-[15px] font-bold text-slate-800">Informasi Galeri</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Isi detail galeri yang akan ditampilkan di website.</p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Judul Galeri <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="title.length + '/100'"></span>
                            </div>
                            <input type="text" name="title" x-model="title" required maxlength="100"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" 
                                placeholder="Contoh: Kebaktian Minggu, Retreat Pemuda 2024, dll">
                            @error('title')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-[12px] font-semibold text-slate-700">Tanggal Kegiatan <span class="text-red-500">*</span></label>
                            <input type="date" name="date_label" value="{{ old('date_label', $item->date_label ? \Carbon\Carbon::parse($item->date_label)->format('Y-m-d') : date('Y-m-d')) }}" required
                                class="w-full sm:w-1/3 rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            @error('date_label')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-[12px] font-semibold text-slate-700">Konten Artikel (Opsional)</label>
                            <div class="rounded-lg border border-slate-200 bg-white">
                                <div id="quill-editor" class="min-h-[400px] sm:min-h-[600px] w-full rounded-b-lg">{!! old('body', $item->body) !!}</div>
                            </div>
                            <textarea name="body" id="body-hidden" class="hidden"></textarea>
                            <p class="mt-1.5 text-[10px] text-slate-400">Anda dapat menulis naskah atau cerita untuk album ini.</p>
                        </div>
                    </div>
                </div>

                {{-- Foto Galeri --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-4">
                        <h2 class="text-[13px] font-semibold text-slate-800">Foto Galeri <span class="text-red-500">*</span></h2>
                        <p class="mt-0.5 text-[11px] text-slate-400">Tambah foto untuk galeri. Pilih beberapa foto sekaligus.</p>
                    </div>
                    
                    <div class="relative flex flex-col items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 p-8 text-center transition hover:bg-slate-100">
                        <input type="file" name="images[]" accept="image/png, image/jpeg, image/webp" multiple {{ $item->exists ? '' : 'required' }}
                            @change="files = Array.from($event.target.files)"
                            class="absolute inset-0 h-full w-full cursor-pointer opacity-0 z-10">
                        
                        <div class="relative z-0">
                            <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="mt-3 text-[13px] font-semibold text-slate-700">Klik atau drop file di sini</p>
                            <p class="mt-1 text-[11px] text-slate-400">PNG, JPG, WEBP (Maks. 4MB/file)</p>
                            
                            <template x-if="files.length > 0">
                                <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-semibold text-blue-600">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span x-text="files.length + ' file dipilih'"></span>
                                </p>
                            </template>
                        </div>
                    </div>

                    @if($item->exists && $item->images->count() > 0)
                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <h3 class="mb-3 text-[12px] font-semibold text-slate-700">Foto Saat Ini ({{ $item->images->count() }})</h3>
                        <p class="mb-3 text-[10px] text-slate-400">Centang kotak merah untuk menghapus foto tertentu.</p>
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                            @foreach($item->images as $img)
                            <div class="group relative aspect-square overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                                <img src="{{ asset('storage/' . $img->path) }}" class="h-full w-full object-cover">
                                
                                <label class="absolute inset-0 flex cursor-pointer items-center justify-center bg-black/50 opacity-0 transition group-hover:opacity-100">
                                    <div class="flex items-center gap-1.5 rounded-md bg-white/90 px-2 py-1 shadow-sm hover:bg-red-50 hover:text-red-600">
                                        <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="h-3 w-3 rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span class="text-[10px] font-bold">Hapus</span>
                                    </div>
                                </label>
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 p-1 text-center">
                                    <span class="text-[9px] font-medium text-white shadow-sm">Foto {{ $loop->iteration }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @error('images')<p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Right Column (Sidebar) --}}
            <div class="w-full shrink-0 space-y-6 lg:w-[320px]">
                
                {{-- Publikasi --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Publikasi</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Atur status dan waktu publikasi galeri.</p>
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
                            <div class="space-y-2" x-data="{ publishTime: 'now' }">
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="publish_time" value="now" x-model="publishTime" class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-[12px] text-slate-700">Sekarang</span>
                                </label>
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="publish_time" value="schedule" x-model="publishTime" class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-[12px] text-slate-700">Jadwalkan</span>
                                </label>
                                
                                <div x-show="publishTime === 'schedule'" style="display: none;" class="mt-2">
                                    <input type="datetime-local" class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-[12px] text-slate-400 focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Opsi Lainnya --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Opsi Lainnya</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Pengaturan tambahan galeri.</p>
                    </div>

                    <div class="space-y-4">
                        <label class="flex cursor-pointer items-center justify-between">
                            <div>
                                <span class="block text-[12px] font-medium text-slate-700">Galeri Unggulan</span>
                                <span class="block text-[10px] text-slate-400">Tampilkan galeri ini di urutan atas</span>
                            </div>
                            <div class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" :class="isFeatured ? 'bg-blue-600' : 'bg-slate-200'" @click="isFeatured = !isFeatured">
                                <input type="hidden" name="is_featured" :value="isFeatured ? 1 : 0">
                                <span aria-hidden="true" class="inline-block h-4 w-4 translate-x-0 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="isFeatured ? 'translate-x-4' : 'translate-x-0'"></span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Kategori & Tag --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Kategori & Tag</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelompokkan galeri Anda.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="mb-2 block text-[12px] font-semibold text-slate-700">Kategori <span class="text-red-500">*</span></label>
                            
                            <div class="max-h-48 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/50 p-2">
                                <div class="space-y-1">
                                    @php
                                        // In Gallery, category is a single relation currently, so we adapt it:
                                        $selectedCategory = old('category_id', $item->category_id);
                                    @endphp
                                    @foreach($categories as $cat)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-md px-2 py-1.5 transition hover:bg-white hover:shadow-sm">
                                        <input type="radio" name="category_id" value="{{ $cat->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" {{ $selectedCategory == $cat->id ? 'checked' : '' }}>
                                        <span class="text-[12px] font-medium text-slate-700">{{ $cat->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('category_id')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label class="mb-1 block text-[12px] font-semibold text-slate-700">Tag (Opsional)</label>
                            <input type="text" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Tambah tag, lalu tekan Enter">
                            <p class="mt-1 text-[10px] text-slate-400">Contoh: ibadah, pemuda, retreat</p>
                        </div>
                    </div>
                </div>

                {{-- Gambar Utama (Cover) --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Gambar Utama (Cover)</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Gambar thumbnail untuk galeri.</p>
                    </div>

                    <div class="group relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 transition hover:bg-slate-100" 
                         :class="coverPreview ? 'border-none' : ''">
                        <input type="file" name="cover_image" accept="image/png, image/jpeg, image/webp" @change="handleCoverUpload" class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">
                        
                        <template x-if="coverPreview">
                            <div class="absolute inset-0 h-full w-full group-hover:opacity-90">
                                <img :src="coverPreview" class="h-full w-full object-cover" alt="Preview Cover">
                                <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 transition-opacity hover:opacity-100">
                                    <span class="rounded-lg bg-white/95 px-3 py-1.5 text-[11px] font-bold text-slate-700 shadow-sm">Ganti Gambar</span>
                                </div>
                            </div>
                        </template>

                        <template x-if="!coverPreview">
                            <div class="flex flex-col items-center justify-center p-4 text-center">
                                <div class="mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-sm">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </div>
                                <p class="text-[12px] font-semibold text-slate-700">Upload Gambar</p>
                                <p class="mt-0.5 text-[10px] text-slate-400">PNG, JPG (Maks. 4MB)</p>
                            </div>
                        </template>
                    </div>
                    @error('cover_image')
                        <p class="mt-2 text-[11px] font-medium text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pengaturan SEO / Meta --}}
                <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-[13px] font-semibold text-slate-800">Detail & SEO</h3>
                        <p class="mt-0.5 text-[11px] text-slate-400">Pengaturan URL dan informasi tambahan.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Slug (URL) <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="slug.length + '/75'"></span>
                            </div>
                            <div class="flex rounded-lg shadow-sm">
                                <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-200 bg-slate-50 px-2 text-[11px] text-slate-500">/galeri/</span>
                                <input type="text" :value="slug" readonly class="block w-full min-w-0 flex-1 rounded-none rounded-r-lg border border-slate-200 px-3 py-2 text-[12px] text-slate-500 bg-slate-50 focus:border-slate-200 focus:outline-none focus:ring-0">
                            </div>
                        </div>

                        <div>
                            <div class="mb-1 flex items-center justify-between">
                                <label class="text-[12px] font-semibold text-slate-700">Deskripsi Singkat</label>
                                <span class="text-[10px] font-medium text-slate-400" x-text="description.length + '/300'"></span>
                            </div>
                            <textarea name="description" x-model="description" rows="3" maxlength="300"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" 
                                placeholder="Tulis deskripsi singkat tentang galeri ini..."></textarea>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Bottom Actions --}}
        <div class="sticky bottom-0 z-40 mt-6 flex items-center justify-between border-t border-slate-200/80 bg-white/90 px-2 py-4 backdrop-blur-md">
            <a href="{{ route('cms.gallery.index') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-[12px] font-medium text-slate-600 shadow-sm hover:bg-slate-50">Batalkan</a>
            <div class="flex gap-3">
                <button type="button" @click="status = 'draft'; $el.closest('form').submit()" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-[12px] font-semibold text-[#1a5ebd] shadow-sm transition hover:bg-slate-50">
                    <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Simpan Draft</span>
                </button>
                <button type="submit" @click="status = 'published'" class="rounded-lg bg-[#1a5ebd] px-5 py-2.5 text-[12px] font-bold text-white shadow-sm transition hover:bg-[#154da0]">
                    <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Publikasikan Galeri</span>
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
                placeholder: 'Tulis naskah atau cerita untuk album ini...',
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
