<x-layouts.cms>
    <x-slot:title>Keamanan</x-slot:title>

    <div class="mx-auto max-w-xl">
        <div class="mb-5">
            <h2 class="text-[15px] font-bold text-slate-800">Keamanan Akun</h2>
            <p class="mt-0.5 text-[12px] text-slate-400">Ubah password akun administrator.</p>
        </div>

        <form method="POST" action="{{ route('cms.settings.security.update') }}">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200/60 bg-white p-5 shadow-sm">
                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Password Lama</label>
                        <input type="password" name="current_password" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="••••••••">
                        @error('current_password')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <hr class="border-slate-100">

                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Password Baru</label>
                        <input type="password" name="password" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Minimal 6 karakter">
                        @error('password')<p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[13px] focus:border-blue-300 focus:outline-none focus:ring-1 focus:ring-blue-100" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('cms.settings') }}" class="text-[11px] font-medium text-slate-400 hover:text-slate-600">← Kembali ke Profile</a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#1a5ebd] px-5 py-2 text-[12px] font-semibold text-white shadow-sm transition hover:bg-[#154da0]">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</x-layouts.cms>
