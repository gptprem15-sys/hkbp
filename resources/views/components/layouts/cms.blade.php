<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CMS' }} — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        *, *::before, *::after { font-family: "Inter", sans-serif; }
        [x-cloak] { display: none !important; }
        .cms-scrollbar::-webkit-scrollbar { width: 3px; }
        .cms-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .cms-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.08); border-radius: 99px; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50/80 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-full">

        {{-- ═══ Sidebar ═══ --}}
        <aside class="fixed inset-y-0 left-0 z-50 flex w-[232px] flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- Brand --}}
            <div class="flex items-center gap-2.5 border-b border-slate-100 px-4 py-3.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-md bg-[#1a5ebd]">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 21V8l8-4 8 4v13M9 21v-6h6v6"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[12px] font-semibold leading-tight text-slate-800">HKBP Braja Emas</p>
                    <p class="text-[10px] text-slate-400">CMS</p>
                </div>
                <button @click="sidebarOpen = false" class="ml-auto lg:hidden text-slate-400 hover:text-slate-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto px-2.5 py-3 cms-scrollbar">
                {{-- Overview --}}
                <p class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-slate-400">Overview</p>
                <a href="{{ route('cms.dashboard') }}" class="mb-px flex items-center gap-2 rounded-md px-2 py-[7px] text-[12px] font-medium transition {{ request()->routeIs('cms.dashboard') ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>
                    Dashboard
                </a>

                {{-- Content --}}
                <p class="mb-1 mt-4 px-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-slate-400">Konten</p>

                @php
                    $contentLinks = [
                        ['route' => 'cms.media.*', 'url' => route('cms.media.index'), 'label' => 'Media', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>'],
                        ['route' => 'cms.posts.*', 'url' => route('cms.posts.index'), 'label' => 'Berita / Artikel', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>'],
                        ['route' => 'cms.gallery.*', 'url' => route('cms.gallery.index'), 'label' => 'Galeri', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>'],
                        ['route' => 'cms.events.*', 'url' => route('cms.events.index'), 'label' => 'Jadwal / Kegiatan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>'],
                        ['route' => 'cms.faqs.*', 'url' => route('cms.faqs.index'), 'label' => 'FAQ', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01"/>'],
                    ];
                @endphp

                @foreach ($contentLinks as $link)
                    <a href="{{ $link['url'] }}" class="mb-px flex items-center gap-2 rounded-md px-2 py-[7px] text-[12px] font-medium transition {{ request()->routeIs($link['route']) ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach

                {{-- Website --}}
                <p class="mb-1 mt-4 px-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-slate-400">Website</p>

                @php
                    $websiteLinks = [
                        ['route' => 'cms.hero-sliders.*', 'url' => route('cms.hero-sliders.index'), 'label' => 'Hero Banner', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
                        ['route' => 'cms.highlights.*', 'url' => route('cms.highlights.index'), 'label' => 'Highlights', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
                        ['route' => 'cms.team.*', 'url' => route('cms.team.index'), 'label' => 'Tim / Pengurus', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'],
                        ['route' => 'cms.statistics.*', 'url' => route('cms.statistics.index'), 'label' => 'Statistik', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
                    ];
                @endphp

                @foreach ($websiteLinks as $link)
                    <a href="{{ $link['url'] }}" class="mb-px flex items-center gap-2 rounded-md px-2 py-[7px] text-[12px] font-medium transition {{ request()->routeIs($link['route']) ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach

                {{-- System --}}
                <p class="mb-1 mt-4 px-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-slate-400">Sistem</p>
                <a href="{{ route('cms.categories.index') }}" class="mb-px flex items-center gap-2 rounded-md px-2 py-[7px] text-[12px] font-medium transition {{ request()->routeIs('cms.categories.*') ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Kategori
                </a>
                <div x-data="{ open: {{ request()->routeIs('cms.settings*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="mb-px flex w-full items-center justify-between rounded-md px-2 py-[7px] text-[12px] font-medium transition {{ request()->routeIs('cms.settings*') ? 'bg-blue-50 text-[#1a5ebd]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                        <span class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Pengaturan
                        </span>
                        <svg class="h-3 w-3 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="ml-6 mt-0.5 space-y-0.5 border-l border-slate-200 pl-2">
                        <a href="{{ route('cms.settings') }}" class="block rounded-md px-2 py-[6px] text-[11px] font-medium transition {{ request()->routeIs('cms.settings') && !request()->routeIs('cms.settings.security') ? 'text-[#1a5ebd]' : 'text-slate-400 hover:text-slate-600' }}">
                            Profile Gereja
                        </a>
                        <a href="{{ route('cms.settings.security') }}" class="block rounded-md px-2 py-[6px] text-[11px] font-medium transition {{ request()->routeIs('cms.settings.security') ? 'text-[#1a5ebd]' : 'text-slate-400 hover:text-slate-600' }}">
                            Keamanan
                        </a>
                    </div>
                </div>
            </nav>

            {{-- User --}}
            <div class="border-t border-slate-100 p-2.5">
                <div class="flex items-center gap-2 rounded-md px-2 py-2">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full bg-[#1a5ebd] text-[10px] font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[11px] font-semibold text-slate-700">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="truncate text-[10px] text-slate-400">Admin</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded p-1 text-slate-300 transition hover:text-red-400" title="Logout">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ═══ Overlay ═══ --}}
        <div class="fixed inset-0 z-40 bg-black/30 lg:hidden" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" x-cloak></div>

        {{-- ═══ Main Content ═══ --}}
        <div class="flex flex-1 flex-col lg:pl-[232px]">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-slate-200/60 bg-white/90 px-4 py-3.5 backdrop-blur-md sm:px-5 lg:px-6">
                <button @click="sidebarOpen = true" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 lg:hidden">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="flex flex-1 items-center justify-between">
                    <h1 class="text-[14px] font-semibold text-slate-800">{{ $title ?? 'Dashboard' }}</h1>

                    <a href="{{ route('landing') }}" target="_blank" class="hidden items-center gap-1.5 rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-500 transition hover:bg-slate-50 sm:inline-flex">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Lihat Website
                    </a>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mx-4 mt-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[12px] font-medium text-emerald-700 sm:mx-5 lg:mx-6">
                    ✓ {{ session('success') }}
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-5 lg:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
