<x-layouts.cms>
    <x-slot:title>Unggah Media</x-slot:title>

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('cms.media.index') }}" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 hover:text-slate-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <p class="text-[11px] font-semibold text-slate-400">Media / Unggah Media</p>
            <h1 class="text-xl font-bold text-slate-800">Unggah Media</h1>
        </div>
    </div>

    <div x-data="mediaUploader()" class="space-y-6">
        {{-- Dropzone --}}
        <div 
            class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed bg-white p-12 text-center transition-colors duration-200"
            :class="isDragging ? 'border-[#1a5ebd] bg-blue-50' : 'border-slate-300 hover:border-slate-400'"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop($event)"
        >
            <input type="file" multiple class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0" @change="handleFileSelect($event)" accept="image/*,application/pdf,.doc,.docx,.xls,.xlsx,.zip">
            
            <div class="pointer-events-none flex flex-col items-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-[#1a5ebd]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-[14px] font-semibold text-slate-700">Tarik & Letakkan File di Sini atau <span class="text-[#1a5ebd] underline">Pilih File</span></p>
                <p class="mt-1 text-[12px] text-slate-400">Format .jpg, .png, .webp, .pdf (Maks 5 MB)</p>
            </div>
        </div>

        {{-- Upload List --}}
        <div class="space-y-3" x-show="files.length > 0">
            <template x-for="(file, index) in files" :key="index">
                <div class="flex items-center justify-between rounded-xl border border-slate-200/60 bg-white p-4 shadow-sm">
                    <div class="flex flex-1 items-center gap-4 min-w-0">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-slate-100 overflow-hidden relative border border-slate-200">
                            <template x-if="file.preview">
                                <img :src="file.preview" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!file.preview">
                                <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </template>
                            <div x-show="file.status === 'uploading'" class="absolute inset-0 bg-white/60 flex items-center justify-center">
                                <svg class="h-5 w-5 animate-spin text-[#1a5ebd]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0 pr-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="truncate text-[13px] font-bold text-slate-800" x-text="file.name"></p>
                                <span x-show="file.status !== 'done'" class="text-[11px] font-semibold text-slate-500" x-text="file.progress + '%'"></span>
                            </div>
                            <p class="text-[11px] text-slate-500 mb-1 font-medium" x-text="(file.size / 1024).toFixed(1) + ' KB'"></p>
                            
                            <div x-show="file.status !== 'done'" class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100 mt-2">
                                <div class="h-full transition-all duration-300" 
                                     :class="file.status === 'error' ? 'bg-red-500' : 'bg-[#1a5ebd]'"
                                     :style="`width: ${file.progress}%`"></div>
                            </div>
                            <p x-show="file.error" class="mt-1 text-[10px] text-red-500" x-text="file.error"></p>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <!-- While Uploading/Error -->
                        <button x-show="file.status !== 'done'" type="button" @click="removeFile(index)" class="flex h-8 w-8 shrink-0 items-center justify-center rounded border border-slate-200 text-slate-400 transition hover:bg-slate-50 hover:text-red-500" :disabled="file.status === 'uploading'">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        
                        <!-- When Done -->
                        <div x-show="file.status === 'done'" class="flex gap-2">
                            <button type="button" @click="openDetailModal(file.server_media)" class="flex h-8 w-8 items-center justify-center rounded border border-slate-200 text-slate-500 transition hover:border-blue-300 hover:text-blue-600 shadow-sm" title="Edit / Detail">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button type="button" @click="deleteServerFile(index)" class="flex h-8 w-8 items-center justify-center rounded border border-slate-200 text-slate-500 transition hover:border-red-300 hover:text-red-500 shadow-sm" title="Hapus">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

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
                                <img :src="'{{ asset('storage') }}/' + selectedMedia.path" class="max-h-full max-w-full object-contain rounded shadow-sm">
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
                                
                                <form :action="'/cms/media/' + selectedMedia.id" method="POST" id="editMediaForm" class="space-y-4" @submit.prevent="
                                    axios.put($el.action, new FormData($el)).then(() => { alert('Detail berhasil disimpan!'); showDetailModal = false; })
                                ">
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
                                    <a :href="'/storage/' + selectedMedia.path" download class="flex h-9 w-9 items-center justify-center rounded border border-slate-200 bg-white text-slate-400 transition hover:border-blue-300 hover:text-blue-500" title="Download">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                </div>
                                <button type="button" onclick="document.getElementById('editMediaForm').dispatchEvent(new Event('submit'))" class="rounded bg-[#1a5ebd] px-6 py-2 text-[13px] font-bold text-white transition hover:bg-[#154da0]">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        function mediaUploader() {
            return {
                isDragging: false,
                files: [],
                
                handleDrop(e) {
                    this.isDragging = false;
                    const droppedFiles = e.dataTransfer.files;
                    this.processFiles(droppedFiles);
                },
                
                handleFileSelect(e) {
                    const selectedFiles = e.target.files;
                    this.processFiles(selectedFiles);
                    e.target.value = ''; // Reset input
                },
                
                processFiles(fileList) {
                    for (let i = 0; i < fileList.length; i++) {
                        const file = fileList[i];
                        
                        // Validasi ukuran (Maks 5MB)
                        if (file.size > 5 * 1024 * 1024) {
                            alert(`File ${file.name} terlalu besar (Maks 5MB)`);
                            continue;
                        }
                        
                        const fileObj = {
                            file: file,
                            name: file.name,
                            size: file.size,
                            type: file.type,
                            progress: 0,
                            status: 'pending', // pending, uploading, done, error
                            error: null,
                            preview: file.type.startsWith('image/') ? URL.createObjectURL(file) : null
                        };
                        
                        this.files.push(fileObj);
                        this.uploadFile(this.files.length - 1);
                    }
                },
                
                removeFile(index) {
                    this.files.splice(index, 1);
                },
                
                uploadFile(index) {
                    const fileObj = this.files[index];
                    fileObj.status = 'uploading';
                    
                    const formData = new FormData();
                    formData.append('files[]', fileObj.file);
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    axios.post('{{ route('cms.media.store') }}', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        },
                        onUploadProgress: (progressEvent) => {
                            const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                            fileObj.progress = percentCompleted;
                        }
                    })
                    .then(response => {
                        fileObj.status = 'done';
                        fileObj.progress = 100;
                        fileObj.server_media = response.data.media[0];
                    })
                    .catch(error => {
                        fileObj.status = 'error';
                        fileObj.error = error.response?.data?.message || 'Gagal mengunggah file';
                    });
                },
                
                deleteServerFile(index) {
                    const fileObj = this.files[index];
                    if (!fileObj.server_media) return;
                    
                    if (confirm('Yakin ingin menghapus media ini?')) {
                        axios.delete('/cms/media/' + fileObj.server_media.id, {
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        })
                        .then(() => {
                            this.removeFile(index);
                        })
                        .catch(() => {
                            alert('Gagal menghapus file dari server.');
                        });
                    }
                },
                
                // Modal State
                showDetailModal: false,
                selectedMedia: null,
                
                openDetailModal(serverMedia) {
                    this.selectedMedia = serverMedia;
                    this.showDetailModal = true;
                }
            }
        }
    </script>
</x-layouts.cms>
