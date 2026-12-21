<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $settings->meta_title ?: $settings->site_name)</title>
    <meta name="description" content="@yield('description', $settings->meta_description)">
    @if(str_contains(request()->getHost(), 'biz.id'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', $settings->meta_title ?: $settings->site_name)">
    <meta property="og:description" content="@yield('description', $settings->meta_description)">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        .bg-grid-dark {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .bg-grid-light {
            background-image:
                linear-gradient(to right, rgba(79, 70, 229, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(79, 70, 229, 0.06) 1px, transparent 1px);
            background-size: 32px 32px;
        }
        .bg-dots-light {
            background-image: radial-gradient(rgba(79, 70, 229, 0.14) 1px, transparent 1px);
            background-size: 22px 22px;
        }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased selection:bg-indigo-600 selection:text-white">
    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-sm font-extrabold text-white shadow-md shadow-indigo-500/20">
                    HT
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">{{ $settings->site_name }}</span>
                    <span class="hidden text-[11px] font-medium text-slate-500 sm:block">Kediri Raya • Sejak 2023</span>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
                <a href="{{ route('home') }}#unit" class="transition hover:text-indigo-600">Katalog Unit</a>
                <a href="{{ route('home') }}#cara-sewa" class="transition hover:text-indigo-600">Cara Booking</a>
                <a href="{{ route('home') }}#portfolio" class="transition hover:text-indigo-600">Portfolio</a>
                <a href="{{ route('home') }}#faq" class="transition hover:text-indigo-600">FAQ</a>
                <a href="{{ route('articles.index') }}" class="transition hover:text-indigo-600">Artikel</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ $settings->booking_url }}" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-indigo-600/25 transition hover:-translate-y-0.5 hover:bg-indigo-700 sm:text-sm">
                    <span>Booking Online</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 md:hidden" aria-label="Buka menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            <nav class="flex flex-col gap-1 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}#unit" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="rounded-lg px-3 py-2 hover:bg-slate-50">Katalog Unit</a>
                <a href="{{ route('home') }}#cara-sewa" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="rounded-lg px-3 py-2 hover:bg-slate-50">Cara Booking</a>
                <a href="{{ route('home') }}#portfolio" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="rounded-lg px-3 py-2 hover:bg-slate-50">Portfolio</a>
                <a href="{{ route('home') }}#faq" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="rounded-lg px-3 py-2 hover:bg-slate-50">FAQ</a>
                <a href="{{ route('articles.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Artikel</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-xs font-extrabold text-white">HT</span>
                    <h3 class="text-base font-extrabold text-white">{{ $settings->site_name }}</h3>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $settings->tagline }}</p>
                <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Booking Self-Digital Real-Time
                </div>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400">Alamat &amp; Jam Buka</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $settings->address }}</p>
                <p class="mt-2 text-sm font-semibold text-indigo-300">{{ $settings->opening_hours }}</p>
                @if($settings->gmaps_review_url)
                    <a href="{{ $settings->gmaps_review_url }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-amber-300 hover:underline">
                        <span>Beri Ulasan Google Maps</span> &rarr;
                    </a>
                @endif
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400">Kontak Resmi</h3>
                <div class="mt-3 flex flex-col gap-2.5 text-sm">
                    <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-slate-300 transition hover:text-emerald-400">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400">WA</span>
                        <span>+{{ $settings->whatsapp_number }}</span>
                    </a>
                    <a href="https://instagram.com/{{ $settings->instagram_handle }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-slate-300 transition hover:text-pink-400">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-pink-500/15 text-pink-400">IG</span>
                        <span>{{ '@' . $settings->instagram_handle }}</span>
                    </a>
                    @if($settings->gmaps_url)
                        <a href="{{ $settings->gmaps_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-slate-300 transition hover:text-indigo-400">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-400">GP</span>
                            <span>Google Maps Lokasi</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="border-t border-slate-800/80 px-4 py-5 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.
        </div>
    </footer>

    {{-- Floating WhatsApp Button --}}
    <a href="https://wa.me/{{ $settings->whatsapp_number }}?text={{ urlencode('Halo admin Sewa HT Kediri Raya, saya mau tanya ketersediaan unit.') }}"
       target="_blank"
       rel="noopener"
       aria-label="Chat WhatsApp"
       class="fixed bottom-5 right-5 z-50 flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/35 transition hover:-translate-y-0.5 hover:bg-emerald-600">
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.84 9.84 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.45-4.44 9.89-9.88 9.89Zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
        <span class="hidden sm:inline">Chat WA</span>
    </a>
</body>
</html>
