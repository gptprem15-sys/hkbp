<x-layouts.cms>
    <x-slot:title>{{ $slider->exists ? 'Edit Hero' : 'Tambah Hero' }}</x-slot:title>

    <div x-data="{
        title: '{{ addslashes(old('title', $slider->title ?? '')) }}',
        subtitle: '{{ addslashes(old('subtitle', $slider->subtitle ?? '')) }}',
        description: '{{ addslashes(old('description', $slider->description ?? '')) }}',
        cta_text: '{{ addslashes(old('cta_text', $slider->cta_text ?? '')) }}',
        cta_url: '{{ addslashes(old('cta_url', $slider->cta_url ?? '')) }}',
        cta_text_secondary: '{{ addslashes(old('cta_text_secondary', $slider->cta_text_secondary ?? '')) }}',
        cta_url_secondary: '{{ addslashes(old('cta_url_secondary', $slider->cta_url_secondary ?? '')) }}',
        hasCta1: {{ old('cta_text', $slider->cta_text) ? 'true' : 'false' }},
        hasCta2: {{ old('cta_text_secondary', $slider->cta_text_secondary) ? 'true' : 'false' }},
        imagePreview: '{{ $slider->image ? asset('storage/' . $slider->image) : '' }}',
        isActive: {{ old('is_active', $slider->exists ? $slider->is_active : true) ? 'true' : 'false' }},
        fileSize: '{{ $slider->image ? '1.2 MB' : '' }}',
        fileName: '{{ $slider->image ? basename($slider->image) : '' }}',
        imageRemoved: false,
        handleImageUpload(e) {
            const file = e.target.files[0];
            if (file) {
                this.imagePreview = URL.createObjectURL(file);
                this.fileName = file.name;
                this.fileSize = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
                this.imageRemoved = false;
            }
        },
        removeImage() {
            this.imagePreview = '';
            this.fileName = '';
            this.fileSize = '';
            this.$refs.imageInput.value = '';
            this.imageRemoved = true;
        }
    }">
        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('cms.hero-sliders.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg text-[13px] font-medium text-slate-500 transition hover:bg-slate-100 px-2 py-1 -ml-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
            <div class="h-5 w-px bg-slate-200"></div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $slider->exists ? 'Edit Hero' : 'Tambah Hero' }}</h1>
        </div>

        <form method="POST"
            action="{{ $slider->exists ? route('cms.hero-sliders.update', $slider) : route('cms.hero-sliders.store') }}"
            enctype="multipart/form-data" novalidate>
            @csrf @if($slider->exists) @method('PUT') @endif
            <input type="hidden" name="remove_image" :value="imageRemoved ? 1 : 0">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="text-[12px] font-semibold text-red-700">Terjadi kesalahan:</p>
                    <ul class="mt-1 list-disc pl-5 text-[11px] text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col gap-6 xl:flex-row">

                {{-- Left Column (Form) --}}
                <div class="w-full shrink-0 space-y-6 xl:w-[480px]">
                    <div class="rounded-xl border border-slate-200/60 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h3 class="text-[13px] font-semibold text-slate-800">Informasi Konten</h3>
                        </div>
                        <div class="p-5 space-y-5">
                            {{-- Judul --}}
                            <div>
                                <label
                                    class="mb-1.5 flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <span>Judul <span class="text-red-500">*</span></span>
                                    <span class="text-[10px] font-medium text-slate-400"><span
                                            x-text="title.length"></span> / 100</span>
                                </label>
                                <input type="text" name="title" x-model="title" maxlength="100" required
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </div>

                            {{-- Subtitle --}}
                            <div>
                                <label
                                    class="mb-1.5 flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <span>Subtitle</span>
                                    <span class="text-[10px] font-medium text-slate-400"><span
                                            x-text="subtitle.length"></span> / 100</span>
                                </label>
                                <input type="text" name="subtitle" x-model="subtitle" maxlength="100"
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </div>

                            {{-- Deskripsi --}}
                            <div>
                                <label
                                    class="mb-1.5 flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <span>Deskripsi</span>
                                    <span class="text-[10px] font-medium text-slate-400"><span
                                            x-text="description.length"></span> / 200</span>
                                </label>
                                <textarea name="description" x-model="description" maxlength="200" rows="3"
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
                            </div>

                            {{-- Divider --}}
                            <div class="h-px w-full bg-slate-100"></div>

                            {{-- CTA Utama --}}
                            <div class="rounded-xl border border-slate-200 p-4 transition-colors"
                                :class="hasCta1 ? 'bg-white' : 'bg-slate-50'">
                                <div class="flex items-center justify-between cursor-pointer"
                                    @click="hasCta1 = !hasCta1; if(!hasCta1) { cta_text = ''; cta_url = ''; }">
                                    <div class="flex items-start gap-3">
                                        <div class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none"
                                            :class="hasCta1 ? 'bg-[#1a5ebd]' : 'bg-slate-200'">
                                            <span
                                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out"
                                                :class="hasCta1 ? 'translate-x-4' : 'translate-x-1'"></span>
                                        </div>
                                        <div>
                                            <span class="block text-[13px] font-semibold text-slate-800">CTA
                                                Utama</span>
                                            <span class="block text-[11px] text-slate-400 mt-0.5">Tombol utama yang
                                                paling menonjol.</span>
                                        </div>
                                    </div>
                                    <svg class="h-4 w-4 text-slate-400 transition-transform"
                                        :class="hasCta1 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>

                                <div x-show="hasCta1" x-collapse class="pt-4 mt-2 border-t border-slate-100">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="mb-1.5 flex justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                <span>Teks Tombol</span>
                                                <span class="text-[10px] font-medium text-slate-400"><span
                                                        x-text="cta_text.length"></span> / 30</span>
                                            </label>
                                            <input type="text" name="cta_text" x-model="cta_text" maxlength="30"
                                                placeholder="Tentang Kami"
                                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label
                                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">URL</label>
                                            <input type="text" name="cta_url" x-model="cta_url"
                                                placeholder="/tentang-kami"
                                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CTA Sekunder --}}
                            <div class="rounded-xl border border-slate-200 p-4 transition-colors"
                                :class="hasCta2 ? 'bg-white' : 'bg-slate-50'">
                                <div class="flex items-center justify-between cursor-pointer"
                                    @click="hasCta2 = !hasCta2; if(!hasCta2) { cta_text_secondary = ''; cta_url_secondary = ''; }">
                                    <div class="flex items-start gap-3">
                                        <div class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none"
                                            :class="hasCta2 ? 'bg-[#1a5ebd]' : 'bg-slate-200'">
                                            <span
                                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out"
                                                :class="hasCta2 ? 'translate-x-4' : 'translate-x-1'"></span>
                                        </div>
                                        <div>
                                            <span class="block text-[13px] font-semibold text-slate-800">CTA
                                                Sekunder</span>
                                            <span class="block text-[11px] text-slate-400 mt-0.5">Tombol pendukung
                                                (opsional).</span>
                                        </div>
                                    </div>
                                    <svg class="h-4 w-4 text-slate-400 transition-transform"
                                        :class="hasCta2 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>

                                <div x-show="hasCta2" x-collapse class="pt-4 mt-2 border-t border-slate-100">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="mb-1.5 flex justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                <span>Teks Tombol</span>
                                                <span class="text-[10px] font-medium text-slate-400"><span
                                                        x-text="cta_text_secondary.length"></span> / 30</span>
                                            </label>
                                            <input type="text" name="cta_text_secondary" x-model="cta_text_secondary"
                                                maxlength="30" placeholder="Jadwal Ibadah"
                                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label
                                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">URL</label>
                                            <input type="text" name="cta_url_secondary" x-model="cta_url_secondary"
                                                placeholder="/jadwal"
                                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label
                                            class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Gaya
                                            Tombol</label>
                                        <div class="relative">
                                            <select
                                                class="w-full appearance-none rounded-lg border border-slate-200 bg-white px-3 py-2.5 pl-8 text-[13px] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                                <option value="outline">Outline</option>
                                                <option value="primary">Primary</option>
                                            </select>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <div class="h-3 w-3 rounded-full border border-slate-300"></div>
                                            </div>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CTA Ketiga (Opsional) --}}
                            <div
                                class="rounded-xl border border-slate-200 p-4 transition-colors bg-slate-50 opacity-60">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none bg-slate-200">
                                            <span
                                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out translate-x-1"></span>
                                        </div>
                                        <div>
                                            <span class="block text-[13px] font-semibold text-slate-800">CTA Ketiga
                                                (Opsional)</span>
                                            <span class="block text-[11px] text-slate-400 mt-0.5">Tombol tambahan
                                                lainnya.</span>
                                        </div>
                                    </div>
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="h-px w-full bg-slate-100"></div>

                            {{-- Gambar --}}
                            <div>
                                <label
                                    class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Gambar
                                    Hero <span class="text-red-500">*</span></label>

                                {{-- Single file input --}}
                                <input type="file" name="image" x-ref="imageInput" accept="image/*"
                                    @change="handleImageUpload" class="hidden">

                                <div x-show="!imagePreview" @click="$refs.imageInput.click()"
                                    class="group relative flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 py-8 transition hover:border-blue-400 hover:bg-blue-50">
                                    <div
                                        class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-sm">
                                        <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="text-[12px] font-semibold text-slate-700">Klik atau drag & drop foto di
                                        sini</p>
                                </div>

                                <div x-show="imagePreview" style="display: none;"
                                    class="relative overflow-hidden rounded-xl border border-slate-200">
                                    <img :src="imagePreview" class="h-40 w-full object-cover">
                                    <div class="absolute inset-0 bg-black/10"></div>
                                    <button type="button" @click="removeImage"
                                        class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full bg-white text-red-500 shadow-sm transition hover:bg-red-50">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <div
                                        class="absolute bottom-0 left-0 right-0 flex items-center justify-between border-t border-slate-100 bg-white p-3">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div
                                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded bg-blue-50 text-blue-600">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-[11px] font-semibold text-slate-700"
                                                    x-text="fileName"></p>
                                                <p class="text-[9px] text-slate-400">1920 x 1080 px &bull; <span
                                                        x-text="fileSize"></span></p>
                                            </div>
                                        </div>
                                        <button type="button" @click="$refs.imageInput.click()"
                                            class="shrink-0 rounded border border-slate-200 px-2.5 py-1 text-[10px] font-semibold text-blue-600 transition hover:bg-slate-50">
                                            Ganti Gambar
                                        </button>
                                    </div>
                                </div>
                                <p class="mt-2 text-[10px] text-slate-400">Rekomendasi ukuran: 1920 x 1080 px (rasio
                                    16:9). Maksimal 2 MB.</p>
                                @error('image')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="border-t border-slate-100 p-5">
                            <label
                                class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</label>
                            <div class="flex items-start gap-3">
                                <button type="button" @click="isActive = !isActive"
                                    class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="isActive ? 'bg-[#1a5ebd]' : 'bg-slate-200'">
                                    <input type="hidden" name="is_active" :value="isActive ? 1 : 0">
                                    <span
                                        class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out"
                                        :class="isActive ? 'translate-x-4' : 'translate-x-1'"></span>
                                </button>
                                <div>
                                    <span class="block text-[13px] font-semibold text-slate-800"
                                        x-text="isActive ? 'Aktif' : 'Tidak Aktif'"></span>
                                    <span class="block text-[11px] text-slate-400">Hero banner <span
                                            x-text="isActive ? 'akan' : 'tidak akan'"></span> ditampilkan di halaman
                                        utama.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column (Preview) --}}
                <div class="flex-1 space-y-4">
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="mb-4">
                            <h3 class="text-[13px] font-semibold text-slate-800">Preview Hero</h3>
                        </div>

                        <div
                            class="relative overflow-hidden rounded-xl bg-slate-900 shadow-sm aspect-[16/9] w-full flex items-center">
                            {{-- Background Image --}}
                            <template x-if="imagePreview">
                                <img :src="imagePreview" class="absolute inset-0 h-full w-full object-cover opacity-70">
                            </template>
                            <template x-if="!imagePreview">
                                <div class="absolute inset-0 flex items-center justify-center bg-slate-800">
                                    <svg class="h-12 w-12 text-slate-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </template>

                            {{-- Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent">
                            </div>

                            {{-- Content Preview --}}
                            <div class="relative z-10 w-full px-8">
                                <div class="max-w-xl text-left">
                                    <p class="mb-3 text-[10px] font-semibold text-blue-100 sm:text-xs"
                                        x-text="subtitle || 'Subtitle'"></p>
                                    <h2 class="text-2xl font-bold leading-tight text-white sm:text-4xl"
                                        x-html="title ? title.replace(/\n/g, '<br>') : 'Judul Hero Banner'"></h2>
                                    <p class="mt-4 text-[11px] leading-relaxed text-slate-200 sm:text-sm"
                                        x-text="description || 'Deskripsi singkat mengenai hero banner akan tampil di sini.'">
                                    </p>

                                    <div class="mt-6 flex flex-row gap-3">
                                        <template x-if="hasCta1 && cta_text">
                                            <div
                                                class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-5 py-3 text-[13px] font-bold text-[#1b5ab3] shadow-sm transition sm:px-7 sm:py-3.5 sm:text-sm">
                                                <span x-text="cta_text"></span>
                                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                                </svg>
                                            </div>
                                        </template>
                                        <template x-if="hasCta2 && cta_text_secondary">
                                            <div
                                                class="inline-flex items-center justify-center rounded-md border border-white/45 px-5 py-3 text-[13px] font-bold text-white transition sm:px-7 sm:py-3.5 sm:text-sm">
                                                <span x-text="cta_text_secondary"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            {{-- Dots (Visual Only) --}}
                            <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-1.5">
                                <div class="h-1.5 w-1.5 rounded-full bg-blue-500"></div>
                                <div class="h-1.5 w-1.5 rounded-full bg-white/50"></div>
                                <div class="h-1.5 w-1.5 rounded-full bg-white/50"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Info Alert --}}
                    <div class="flex items-start gap-3 rounded-lg border border-blue-100 bg-blue-50/50 p-4">
                        <div class="mt-0.5 text-blue-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-[12px] text-blue-700">Preview hanya untuk tampilan desktop. Tampilan di mobile
                            dapat berbeda menyesuaikan resolusi layar.</p>
                    </div>
                </div>

            </div>

            {{-- Bottom Actions --}}
            <div
                class="sticky bottom-0 z-40 mt-8 flex items-center justify-end gap-3 border-t border-slate-200/80 bg-white/90 px-4 py-4 backdrop-blur-md sm:px-6">
                <a href="{{ route('cms.hero-sliders.index') }}"
                    class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-[12px] font-medium text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-800">Batal</a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#1a5ebd] px-6 py-2.5 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#154da0]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.cms>