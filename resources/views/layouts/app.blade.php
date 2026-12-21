<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $settings->meta_title ?: $settings->site_name)</title>
    <meta name="description" content="@yield('description', $settings->meta_description)">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', $settings->meta_title ?: $settings->site_name)">
    <meta property="og:description" content="@yield('description', $settings->meta_description)">
    <meta property="og:url" content="{{ url()->current() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold tracking-tight text-slate-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-black text-white">HT</span>
                <span class="text-base sm:text-lg">{{ $settings->site_name }}</span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('home') }}#unit" class="hover:text-indigo-600">Katalog Unit</a>
                <a href="{{ route('home') }}#cara-sewa" class="hover:text-indigo-600">Cara Booking</a>
                <a href="{{ route('home') }}#portfolio" class="hover:text-indigo-600">Portfolio</a>
                <a href="{{ route('home') }}#faq" class="hover:text-indigo-600">FAQ</a>
                <a href="{{ route('articles.index') }}" class="hover:text-indigo-600">Artikel</a>
            </nav>
            <div class="flex items-center gap-2">
                <a href="{{ $settings->booking_url }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
                    Booking Online
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-slate-900 text-slate-300">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3">
            <div>
                <h3 class="text-base font-bold text-white">{{ $settings->site_name }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $settings->tagline }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Alamat & Jam Buka</h3>
                <p class="mt-2 text-sm text-slate-300">{{ $settings->address }}</p>
                <p class="mt-1 text-sm text-indigo-300">{{ $settings->opening_hours }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Kontak Resmi</h3>
                <div class="mt-2 flex flex-col gap-1.5 text-sm">
                    <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp: +{{ $settings->whatsapp_number }}</a>
                    <a href="https://instagram.com/{{ $settings->instagram_handle }}" target="_blank" rel="noopener" class="hover:text-white">Instagram: {{ '@' . $settings->instagram_handle }}</a>
                    @if($settings->gmaps_url)
                        <a href="{{ $settings->gmaps_url }}" target="_blank" rel="noopener" class="hover:text-white">Google Maps Lokasi</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="border-t border-slate-800 px-4 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.
        </div>
    </footer>
</body>
</html>
