<x-layouts.dashboard>
    <x-slot:title>Settings</x-slot:title>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm">
            <div class="p-6 border-b border-slate-200/60">
                <h3 class="text-base font-semibold text-slate-800">General Settings</h3>
                <p class="text-sm text-slate-500">Manage your application settings</p>
            </div>
            <form method="POST" action="{{ route('dashboard.settings.update') }}" class="p-6 space-y-6">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ config('app.name') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Site Email</label>
                    <input type="email" name="site_email" value="admin@hkbpbrajaemas.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Timezone</label>
                    <select name="timezone" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all text-sm">
                        <option value="Asia/Jakarta" selected>Asia/Jakarta (WIB)</option>
                        <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                        <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                    </select>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition-colors shadow-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
