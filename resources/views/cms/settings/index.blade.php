<x-layouts.cms>
    <x-slot:title>Pengaturan</x-slot:title>

    <div class="flex gap-6">
        {{-- Internal Tab Sidebar --}}
        <div class="hidden w-[180px] shrink-0 sm:block">
            <nav class="sticky top-[68px] space-y-0.5">
                @php
                    $tabs = [
                        ['key' => 'profil', 'label' => 'Profil', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/>'],
                        ['key' => 'kontak', 'label' => 'Kontak', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>'],
                        ['key' => 'sosial', 'label' => 'Sosial Media', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>'],
                        ['key' => 'alamat', 'label' => 'Alamat', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>'],
                        ['key' => 'tentang', 'label' => 'Tentang Gereja', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                        ['key' => 'lainnya', 'label' => 'Pengaturan Lainnya', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>'],
                    ];
                @endphp

                @foreach ($tabs as $t)
                    <a href="{{ route('cms.settings', ['tab' => $t['key']]) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[12px] font-medium transition
                            {{ $tab === $t['key'] ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $t['icon'] !!}</svg>
                        {{ $t['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Mobile Tab Bar --}}
        <div class="mb-4 -mt-1 overflow-x-auto sm:hidden">
            <div class="flex gap-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($tabs as $t)
                    <a href="{{ route('cms.settings', ['tab' => $t['key']]) }}"
                        class="shrink-0 rounded-lg px-3 py-1.5 text-[11px] font-semibold transition
                            {{ $tab === $t['key'] ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500' }}">
                        {{ $t['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Content Area --}}
        <div class="min-w-0 flex-1">
            <form method="POST" action="{{ route('cms.settings.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="_tab" value="{{ $tab }}">

                {{-- ═══ TAB: PROFIL ═══ --}}
                @if ($tab === 'profil')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Profil Gereja</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Informasi dasar yang ditampilkan di website dan media publik.</p>
                    </div>

                    {{-- Informasi Dasar --}}
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <h3 class="mb-4 text-[13px] font-semibold text-slate-700">Informasi Dasar</h3>
                        <div class="space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama Gereja</label>
                                    <input type="text" name="site_name" value="{{ $settings['site_name']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tagline</label>
                                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi</label>
                                <textarea name="site_description" rows="3" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ $settings['site_description']->value ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Logo Gereja --}}
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <h3 class="mb-1 text-[13px] font-semibold text-slate-700">Logo Gereja</h3>
                        <p class="mb-4 text-[11px] text-slate-400">Logo akan ditampilkan di header website dan media publik.</p>
                        <div class="flex items-center gap-4 rounded-lg border border-slate-200 p-3">
                            @if(isset($settings['church_logo']) && $settings['church_logo']->value)
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-50">
                                <img src="{{ asset('storage/' . $settings['church_logo']->value) }}" class="h-10 w-10 object-contain" alt="Logo">
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[12px] font-medium text-slate-700">{{ basename($settings['church_logo']->value) }}</p>
                                <p class="text-[10px] text-slate-400">Logo saat ini</p>
                            </div>
                            @else
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100">
                                <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-[12px] font-medium text-slate-500">Belum ada logo</p>
                            </div>
                            @endif
                            <label class="cursor-pointer rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50">
                                Ganti Logo
                                <input type="file" name="church_logo" accept="image/*" class="hidden">
                            </label>
                        </div>
                    </div>


                </div>
                @endif

                {{-- ═══ TAB: KONTAK ═══ --}}
                @if ($tab === 'kontak')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Kontak</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Informasi kontak yang ditampilkan di website.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Telepon</label>
                                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Email</label>
                                    <input type="email" name="contact_email" value="{{ $settings['contact_email']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">WhatsApp</label>
                                <input type="text" name="contact_whatsapp" value="{{ $settings['contact_whatsapp']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="62812xxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ═══ TAB: SOSIAL MEDIA ═══ --}}
                @if ($tab === 'sosial')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Sosial Media</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Link akun media sosial gereja.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="space-y-4">
                            @php
                                $socials = [
                                    ['key' => 'social_facebook', 'label' => 'Facebook', 'placeholder' => 'https://facebook.com/...'],
                                    ['key' => 'social_instagram', 'label' => 'Instagram', 'placeholder' => 'https://instagram.com/...'],
                                    ['key' => 'social_youtube', 'label' => 'YouTube', 'placeholder' => 'https://youtube.com/@...'],
                                    ['key' => 'social_twitter', 'label' => 'Twitter / X', 'placeholder' => 'https://x.com/...'],
                                    ['key' => 'social_tiktok', 'label' => 'TikTok', 'placeholder' => 'https://tiktok.com/@...'],
                                ];
                            @endphp
                            @foreach ($socials as $s)
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $s['label'] }}</label>
                                <input type="url" name="{{ $s['key'] }}" value="{{ $settings[$s['key']]->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="{{ $s['placeholder'] }}">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                {{-- ═══ TAB: ALAMAT ═══ --}}
                @if ($tab === 'alamat')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Alamat</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Lokasi gereja yang ditampilkan di website.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="space-y-4">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Alamat Lengkap</label>
                                <textarea name="contact_address" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ $settings['contact_address']->value ?? '' }}</textarea>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kota / Kabupaten</label>
                                    <input type="text" name="church_city" value="{{ $settings['church_city']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Provinsi</label>
                                    <input type="text" name="church_province" value="{{ $settings['church_province']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Google Maps Embed URL</label>
                                <input type="url" name="church_map_url" value="{{ $settings['church_map_url']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="https://maps.google.com/...">
                                <p class="mt-1 text-[10px] text-slate-400">Embed URL dari Google Maps (opsional)</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ═══ TAB: TENTANG GEREJA ═══ --}}
                @if ($tab === 'tentang')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Tentang Gereja</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Konten halaman Tentang Kami.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="mb-4 border-b border-slate-100 pb-3">
                            <h3 class="text-[13px] font-bold text-slate-700">Bagian: Siapa Kami</h3>
                            <p class="mt-1 text-[11px] text-slate-500">Kelola teks, foto, dan nilai-nilai inti gereja.</p>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Judul</label>
                                <input type="text" name="about_title" value="{{ $settings['about_title']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Tentang HKBP Braja Emas">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi Singkat</label>
                                <textarea name="about_description" rows="3" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ $settings['about_description']->value ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Gambar Tentang Kami</label>
                                @if (isset($settings['about_image']) && $settings['about_image']->value)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $settings['about_image']->value) }}" alt="About Image" class="h-32 w-48 rounded-lg object-cover border border-slate-200">
                                    </div>
                                @endif
                                <input type="file" name="about_image" accept="image/*" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] file:mr-4 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-1.5 file:text-[11px] file:font-semibold file:text-blue-600 hover:file:bg-blue-100">
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Visi</label>
                                    <textarea name="about_visi" rows="4" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Visi gereja...">{{ $settings['about_visi']->value ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Misi</label>
                                    <textarea name="about_misi" rows="4" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Gunakan enter untuk memisahkan setiap poin misi">{{ $settings['about_misi']->value ?? '' }}</textarea>
                                </div>
                            </div>
                            <div x-data="{
                                items: {{ isset($settings['about_values']) && !empty($settings['about_values']->value) ? $settings['about_values']->value : '[]' }},
                                addItem() {
                                    this.items.push({title: '', description: ''});
                                },
                                removeItem(index) {
                                    this.items.splice(index, 1);
                                }
                            }">
                                <label class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nilai-Nilai Inti (Siapa Kami)</label>
                                <div class="space-y-3">
                                    <template x-for="(item, index) in items" :key="index">
                                        <div class="relative rounded-lg border border-slate-200 bg-slate-50 p-4">
                                            <button type="button" @click="removeItem(index)" class="absolute right-3 top-3 text-slate-400 hover:text-red-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                            <div class="grid gap-4 pr-6">
                                                <div>
                                                    <label class="mb-1 block text-[10px] uppercase text-slate-500">Judul Nilai</label>
                                                    <input type="text" x-model="item.title" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Misal: Iman">
                                                </div>
                                                <div>
                                                    <label class="mb-1 block text-[10px] uppercase text-slate-500">Deskripsi Singkat</label>
                                                    <input type="text" x-model="item.description" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Misal: Berakar pada firman Tuhan">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <button type="button" @click="addItem" class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-dashed border-blue-300 bg-blue-50 px-4 py-2 text-[12px] font-medium text-blue-600 transition hover:bg-blue-100">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Nilai
                                </button>
                                <input type="hidden" name="about_values" :value="JSON.stringify(items)">
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="mb-4 border-b border-slate-100 pb-3">
                            <h3 class="text-[13px] font-bold text-slate-700">Bagian: Sejarah Singkat (Lini Masa)</h3>
                            <p class="mt-1 text-[11px] text-slate-500">Kelola daftar tahun dan peristiwa bersejarah gereja.</p>
                        </div>
                        <div class="space-y-4">
                            <div x-data="{
                                items: {{ isset($settings['about_history']) && !empty($settings['about_history']->value) ? $settings['about_history']->value : '[]' }},
                                addItem() {
                                    this.items.push({year: '', title: '', description: ''});
                                },
                                removeItem(index) {
                                    this.items.splice(index, 1);
                                },
                                getAvailableYears(index) {
                                    let startYear = 1950;
                                    let endYear = new Date().getFullYear() + 5;
                                    
                                    if (index > 0 && this.items[index - 1].year) {
                                        let prevYear = parseInt(this.items[index - 1].year);
                                        if (!isNaN(prevYear)) {
                                            startYear = prevYear + 1;
                                        }
                                    }
                                    
                                    let years = [];
                                    for (let y = startYear; y <= endYear; y++) {
                                        years.push(y);
                                    }
                                    return years;
                                }
                            }">
                                <label class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Linimasa Sejarah (Timeline)</label>
                                
                                <div class="space-y-3">
                                    <template x-for="(item, index) in items" :key="index">
                                        <div class="relative rounded-lg border border-slate-200 bg-slate-50 p-4">
                                            <button type="button" @click="removeItem(index)" class="absolute right-3 top-3 text-slate-400 hover:text-red-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                            <div class="grid gap-4 sm:grid-cols-2 pr-6">
                                                <div x-data="{ 
                                                    open: false, 
                                                    search: '', 
                                                    get filteredYears() {
                                                        let years = getAvailableYears(index);
                                                        if (item.year && !years.includes(parseInt(item.year))) {
                                                            years.unshift(parseInt(item.year));
                                                        }
                                                        if (this.search === '') return years;
                                                        return years.filter(y => y.toString().includes(this.search));
                                                    }
                                                }" class="relative">
                                                    <label class="mb-1 block text-[10px] uppercase text-slate-500">Tahun</label>
                                                    
                                                    <!-- Dropdown Trigger -->
                                                    <button type="button" @click="open = !open" @click.away="open = false" 
                                                            class="flex w-full items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                                        <span x-text="item.year ? item.year : 'Pilih Tahun'" :class="item.year ? 'text-slate-800' : 'text-slate-400'"></span>
                                                        <svg class="h-4 w-4 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                    </button>
                                                    
                                                    <!-- Dropdown Menu -->
                                                    <div x-show="open" x-transition.opacity.duration.200ms
                                                         class="absolute z-50 mt-1 w-full rounded-lg border border-slate-100 bg-white shadow-[0_4px_20px_rgba(0,0,0,0.08)] overflow-hidden" style="display: none;">
                                                        <!-- Search Input -->
                                                        <div class="p-2 border-b border-slate-100 bg-slate-50">
                                                            <div class="relative">
                                                                <svg class="absolute left-2.5 top-2 h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                                <input type="text" x-model="search" placeholder="Cari tahun..." class="w-full rounded border border-slate-200 bg-white py-1.5 pl-8 pr-3 text-[11px] focus:border-blue-400 focus:outline-none focus:ring-1 focus:ring-blue-400" @click.stop>
                                                            </div>
                                                        </div>
                                                        <!-- Options List -->
                                                        <div class="max-h-48 overflow-y-auto p-1">
                                                            <template x-for="y in filteredYears" :key="y">
                                                                <button type="button" @click="item.year = y; open = false; search = ''"
                                                                        class="flex w-full items-center justify-between rounded px-3 py-1.5 text-left text-[12px] hover:bg-blue-50"
                                                                        :class="item.year == y ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700'">
                                                                    <span x-text="y"></span>
                                                                    <svg x-show="item.year == y" class="h-3.5 w-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                                </button>
                                                            </template>
                                                            <template x-if="filteredYears.length === 0">
                                                                <div class="p-3 text-center text-[11px] text-slate-400">Tahun tidak ditemukan</div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="mb-1 block text-[10px] uppercase text-slate-500">Judul / Peristiwa</label>
                                                    <input type="text" x-model="item.title" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                                </div>
                                                <div class="sm:col-span-2">
                                                    <label class="mb-1 block text-[10px] uppercase text-slate-500">Deskripsi Singkat</label>
                                                    <textarea x-model="item.description" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                
                                <button type="button" @click="addItem" class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-dashed border-blue-300 bg-blue-50 px-4 py-2 text-[12px] font-medium text-blue-600 transition hover:bg-blue-100">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Peristiwa
                                </button>
                                
                                <input type="hidden" name="about_history" :value="JSON.stringify(items)">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ═══ TAB: LAINNYA ═══ --}}
                @if ($tab === 'lainnya')
                <div class="space-y-5">
                    <div>
                        <h2 class="text-[15px] font-bold text-slate-800">Pengaturan Lainnya</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">Konfigurasi tambahan website.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                        <div class="space-y-4">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Teks Footer</label>
                                <input type="text" name="footer_text" value="{{ $settings['footer_text']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Meta Keywords (SEO)</label>
                                <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="gereja, hkbp, braja emas, ibadah">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Google Analytics ID</label>
                                <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id']->value ?? '' }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="G-XXXXXXXXXX">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Save Button --}}
                <div class="mt-5 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#154da0]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.cms>
