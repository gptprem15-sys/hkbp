<x-layouts.cms>
    <x-slot:title>Daftar Media</x-slot:title>

    <div x-data="{
        showDetailModal: false,
        selectedMedia: null,
        
        openDetailModal(media) {
            this.selectedMedia = media;
            this.showDetailModal = true;
        },
        
        deleteMedia() {
            if (confirm('Yakin ingin menghapus media ini?')) {
                document.getElementById('delete-form-' + this.selectedMedia.id).submit();
            }
        }
    }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Media</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-800">Daftar Media</h1>
            </div>
            <a href="{{ route('cms.media.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1a5ebd] px-5 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-[#154da0]">
                Upload Media
            </a>
        </div>

        {{-- Filter & Search --}}
        <div class="mb-6 flex flex-col gap-4 rounded-xl border border-slate-200/60 bg-white p-3 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <form action="{{ route('cms.media.index') }}" method="GET" class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center" id="filterForm">
                <div class="w-full sm:w-48">
                    <select name="type" onchange="document.getElementById('filterForm').submit()" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                        <option value="Semua Media" {{ request('type') == 'Semua Media' ? 'selected' : '' }}>Semua Media</option>
                        <option value="Images" {{ request('type') == 'Images' ? 'selected' : '' }}>Images</option>
                        <option value="Documents" {{ request('type') == 'Documents' ? 'selected' : '' }}>Documents</option>
                    </select>
                </div>
                
                <div class="relative w-full sm:w-72">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari media..." class="w-full rounded-lg border border-slate-200 py-2 pl-9 pr-3 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                </div>
                <button type="submit" class="hidden">Cari</button>
            </form>
            
            <div class="text-[12px] font-medium text-slate-500">
                Total {{ $media->total() }} Data
            </div>
        </div>

        {{-- Media Grid --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            @forelse($media as $item)
                <div class="group relative aspect-square cursor-pointer overflow-hidden rounded-xl border border-slate-200/60 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                     @click="openDetailModal({{ json_encode($item) }})">
                    
                    @if(str_starts_with($item->mime_type, 'image/'))
                        <img src="{{ asset('storage/' . $item->path) }}" alt="{{ $item->original_name }}" class="h-full w-full object-cover" 
                             onerror="this.outerHTML='<div class=\'flex h-full w-full flex-col items-center justify-center bg-red-50 text-red-400\'><svg class=\'h-8 w-8 mb-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\'/></svg><span class=\'text-[10px] font-bold uppercase tracking-widest\'>FILE HILANG</span></div>'">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center bg-slate-50">
                            <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-[#1769c8] ring-1 ring-blue-100/50">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-[12px] font-bold uppercase tracking-widest text-slate-700">{{ strtoupper(pathinfo($item->original_name, PATHINFO_EXTENSION)) }}</span>
                        </div>
                    @endif
                    
                    <div class="absolute inset-x-0 bottom-0 flex flex-col justify-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
                        <p class="truncate text-[11px] font-medium text-white">{{ $item->original_name }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 py-16 text-slate-400">
                    <svg class="mb-3 h-10 w-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-[13px] font-semibold text-slate-600">Belum ada media</p>
                    <p class="text-[12px]">Silakan upload media terlebih dahulu.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $media->links() }}
        </div>

        {{-- Hidden Delete Forms --}}
        @foreach($media as $item)
            <form id="delete-form-{{ $item->id }}" action="{{ route('cms.media.destroy', $item) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        {{-- Detail Modal --}}
        <template x-if="showDetailModal">
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="showDetailModal = false"></div>
                
                <!-- Modal Panel -->
                <div class="relative w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-2xl flex flex-col max-h-[90vh]">
                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 bg-slate-50/50">
                        <h3 class="text-[15px] font-bold text-slate-800">Detail File</h3>
                        <button type="button" @click="showDetailModal = false" class="text-slate-400 hover:text-slate-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    <!-- Content -->
                    <div class="flex flex-col lg:flex-row flex-1 overflow-hidden">
                        <!-- Preview (Left) -->
                        <div class="flex-1 bg-slate-100 flex items-center justify-center p-6 overflow-hidden">
                            <template x-if="selectedMedia.mime_type.startsWith('image/')">
                                <img :src="'{{ asset('storage') }}/' + selectedMedia.path" class="max-h-full max-w-full object-contain rounded shadow-sm"
                                     onerror="this.outerHTML='<div class=\'flex h-full w-full flex-col items-center justify-center text-red-400\'><svg class=\'h-16 w-16 mb-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\'/></svg><span class=\'text-sm font-bold uppercase tracking-widest\'>FILE HILANG DARI SERVER</span><p class=\'mt-2 text-xs text-slate-500\'>Silakan hapus media ini dari daftar.</p></div>'">
                            </template>
                            <template x-if="!selectedMedia.mime_type.startsWith('image/')">
                                <div class="text-center text-slate-400">
                                    <svg class="mx-auto h-20 w-20 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <p class="text-sm font-semibold" x-text="selectedMedia.original_name"></p>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Details & Form (Right) -->
                        <div class="w-full lg:w-[380px] bg-white border-l border-slate-100 flex flex-col overflow-y-auto">
                            <div class="p-5 space-y-5">
                                <!-- Info Table -->
                                <div class="text-[12px] space-y-2">
                                    <div class="flex justify-between text-slate-500">
                                        <span>Upload Tanggal</span>
                                        <span class="font-medium text-slate-800" x-text="new Date(selectedMedia.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-500">
                                        <span>File Type</span>
                                        <span class="font-medium text-slate-800 uppercase" x-text="selectedMedia.original_name.split('.').pop()"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-500">
                                        <span>File Size</span>
                                        <span class="font-medium text-slate-800" x-text="(selectedMedia.size / 1024).toFixed(1) + ' KB'"></span>
                                    </div>
                                    <template x-if="selectedMedia.metadata && selectedMedia.metadata.width">
                                        <div class="flex justify-between text-slate-500">
                                            <span>Dimensions</span>
                                            <span class="font-medium text-slate-800" x-text="selectedMedia.metadata.width + ' by ' + selectedMedia.metadata.height + ' pixels'"></span>
                                        </div>
                                    </template>
                                </div>
                                
                                <form :action="'/cms/media/' + selectedMedia.id" method="POST" id="editMediaForm" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold text-slate-500">Alternative Teks</label>
                                        <input type="text" name="alt_text" :value="selectedMedia.alt_text" class="w-full rounded border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Masukan Alt Text">
                                    </div>
                                    
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold text-slate-500">File Url</label>
                                        <div class="flex rounded border border-slate-200 bg-slate-50 px-3 py-2 text-[11px] text-slate-600">
                                            <svg class="mr-1.5 h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                            <span class="truncate" x-text="'{{ asset('storage') }}/' + selectedMedia.path"></span>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold text-slate-500">Nama File</label>
                                        <input type="text" name="original_name" :value="selectedMedia.original_name" class="w-full rounded border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                    </div>
                                    
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold text-slate-500">Deskripsi</label>
                                        <textarea name="caption" rows="3" class="w-full rounded border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Masukkan Deskripsi" x-text="selectedMedia.caption"></textarea>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-auto border-t border-slate-100 p-5 flex items-center justify-between bg-slate-50">
                                <div class="flex gap-2">
                                    <button type="button" @click="deleteMedia()" class="flex h-9 w-9 items-center justify-center rounded border border-slate-200 bg-white text-slate-400 transition hover:border-red-300 hover:text-red-500" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                    <a :href="'/storage/' + selectedMedia.path" download class="flex h-9 w-9 items-center justify-center rounded border border-slate-200 bg-white text-slate-400 transition hover:border-blue-300 hover:text-blue-500" title="Download">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                </div>
                                <button type="button" onclick="document.getElementById('editMediaForm').submit()" class="rounded bg-[#1a5ebd] px-6 py-2 text-[13px] font-bold text-white transition hover:bg-[#154da0]">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-layouts.cms>
