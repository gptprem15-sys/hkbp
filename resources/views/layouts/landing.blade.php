<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website resmi HKBP Braja Emas untuk informasi ibadah, pelayanan jemaat, galeri kegiatan, dan donasi pembangunan gereja.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HKBP Braja Emas') }} | Gereja &amp; Pelayanan Jemaat</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,800|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <style>
        [x-cloak] {
            display: none !important;
        }

        .landing-shell {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        .font-display {
            font-family: "Playfair Display", serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f3ed] text-slate-900 antialiased">
    <div class="landing-shell">
        {{ $slot }}
    </div>
</body>
</html>
