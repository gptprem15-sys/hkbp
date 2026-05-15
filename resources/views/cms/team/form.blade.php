@php
$defaultGroups = [
    'Pelayan & Pengurus Inti' => [
        'Pendeta Resort',
        'Pendeta Jemaat',
        'Bibelvrouw / Diakones',
        'Guru Huria',
        'Sintua (Penatua Gereja)',
        'Parhalado (pelayan inti gereja)',
        'Sekretaris Gereja',
        'Bendahara Gereja',
    ],
    'Bidang Ibadah & Rohani' => [
        'Worship Leader / Liturgis',
        'Pemusik Gereja',
        'Organis / Keyboard',
        'Tim Multimedia',
        'Operator Live Streaming',
        'Singer / Paduan Suara',
        'Sie Doa',
        'Sie Konseling',
    ],
    'Pelayanan Sekolah Minggu & Pemuda' => [
        'Guru Sekolah Minggu',
        'Koordinator Anak',
        'Naposo Bulung (Pemuda/i HKBP)',
        'Pembina Pemuda',
        'Sie Kreatif Pemuda',
        'Sie Acara',
    ],
    'Pelayanan Sosial & Diakonia' => [
        'Diakonia',
        'Pelayanan Kunjungan Jemaat',
        'Pelayanan Orang Sakit',
        'Pelayanan Dukacita',
        'Pelayanan Lansia',
        'Pelayanan Bantuan Sosial',
    ],
    'Administrasi & Operasional' => [
        'Sie Keuangan',
        'Sie Inventaris',
        'Sie Kebersihan',
        'Sie Konsumsi',
        'Sie Dokumentasi',
        'Sie Keamanan / Parkir',
        'Sie Humas',
    ]
];

$existingRoles = \App\Models\TeamMember::select('role')->whereNotNull('role')->where('role', '!=', '')->distinct()->pluck('role')->toArray();

$allDefaultRoles = [];
foreach($defaultGroups as $group => $roles) {
    $allDefaultRoles = array_merge($allDefaultRoles, $roles);
}
$customRoles = array_diff($existingRoles, $allDefaultRoles);

if (!empty($customRoles)) {
    $defaultGroups['Jabatan Lainnya'] = array_values($customRoles);
}
@endphp
<x-layouts.cms>
    <x-slot:title>{{ $member->exists ? 'Edit Anggota' : 'Tambah Anggota' }}</x-slot:title>
    <div class="mx-auto max-w-lg">
        <a href="{{ route('cms.team.index') }}" class="mb-4 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 hover:text-slate-600"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali</a>
        <form method="POST" action="{{ $member->exists ? route('cms.team.update', $member) : route('cms.team.store') }}" enctype="multipart/form-data">
            @csrf @if($member->exists) @method('PUT') @endif
            <div class="space-y-4 rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama</label><input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                    <div x-data="{ 
                        groups: {{ json_encode($defaultGroups) }},
                        isAddingNew: false,
                        newRole: '',
                        selectedRole: '{{ old('role', $member->role) }}',
                        init() {
                            if(this.selectedRole) {
                                let found = false;
                                for (let g in this.groups) {
                                    if (this.groups[g].includes(this.selectedRole)) {
                                        found = true;
                                        break;
                                    }
                                }
                                if(!found) {
                                    if(!this.groups['Jabatan Lainnya']) {
                                        this.groups['Jabatan Lainnya'] = [];
                                    }
                                    this.groups['Jabatan Lainnya'].push(this.selectedRole);
                                }
                            }
                        },
                        addRole() {
                            if(this.newRole.trim() !== '') {
                                const newR = this.newRole.trim();
                                let found = false;
                                for (let g in this.groups) {
                                    if (this.groups[g].includes(newR)) {
                                        found = true;
                                        break;
                                    }
                                }
                                if(!found) {
                                    if(!this.groups['Jabatan Lainnya']) {
                                        this.groups['Jabatan Lainnya'] = [];
                                    }
                                    this.groups['Jabatan Lainnya'].push(newR);
                                }
                                this.selectedRole = newR;
                                this.newRole = '';
                                this.isAddingNew = false;
                            }
                        }
                    }">
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jabatan</label>
                        
                        <div x-show="!isAddingNew" class="flex items-center gap-2">
                            <select name="role" x-model="selectedRole" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                                <option value="">-- Pilih Jabatan --</option>
                                <template x-for="[groupName, roles] in Object.entries(groups)" :key="groupName">
                                    <optgroup :label="groupName">
                                        <template x-for="r in roles" :key="r">
                                            <option :value="r" x-text="r"></option>
                                        </template>
                                    </optgroup>
                                </template>
                            </select>
                            <button type="button" @click="isAddingNew = true" class="flex-shrink-0 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition hover:bg-blue-100" title="Tambah Jabatan Baru">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>

                        <div x-show="isAddingNew" style="display: none;" class="flex items-center gap-2">
                            <input type="text" x-model="newRole" @keydown.enter.prevent="addRole" placeholder="Ketik jabatan baru..." class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <button type="button" @click="addRole" class="flex-shrink-0 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 transition hover:bg-emerald-100" title="Simpan Jabatan">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </button>
                            <button type="button" @click="isAddingNew = false; newRole = ''" class="flex-shrink-0 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-400 transition hover:bg-slate-100 hover:text-red-500" title="Batal">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Bio</label><textarea name="bio" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">{{ old('bio', $member->bio) }}</textarea></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Telepon</label><input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                    <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Email</label><input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100"></div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Tahbis</label>
                        <input type="date" name="ordination_date" value="{{ old('ordination_date', $member->ordination_date ? $member->ordination_date->format('Y-m-d') : '') }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Pensiun</label>
                        <input type="date" name="retirement_date" value="{{ old('retirement_date', $member->retirement_date ? $member->retirement_date->format('Y-m-d') : '') }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status</label>
                        <select name="status" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[12px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100">
                            <option value="aktif" {{ old('status', $member->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="pensiun" {{ old('status', $member->status ?? 'aktif') === 'pensiun' ? 'selected' : '' }}>Pensiun</option>
                            <option value="tidak_aktif" {{ old('status', $member->status ?? 'aktif') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div><label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Foto</label>
                    @if($member->photo)<img src="{{ str_starts_with($member->photo, 'http') ? $member->photo : (str_starts_with($member->photo, 'images/') ? asset($member->photo) : asset('storage/' . $member->photo)) }}" class="mb-2 h-16 w-16 rounded-full object-cover">@endif
                    <input type="file" name="photo" accept="image/*" class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-[12px] file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1 file:text-[11px] file:font-semibold file:text-blue-600"></div>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <a href="{{ route('cms.team.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-[12px] font-medium text-slate-500 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#154da0]">{{ $member->exists ? 'Simpan' : 'Tambah' }}</button>
            </div>
        </form>
    </div>
</x-layouts.cms>
