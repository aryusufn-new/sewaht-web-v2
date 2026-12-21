@extends('layouts.app')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => $settings->site_name,
    'url' => url('/'),
    'telephone' => '+' . $settings->whatsapp_number,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $settings->address,
        'addressLocality' => 'Kediri',
        'addressRegion' => 'Jawa Timur',
        'addressCountry' => 'ID',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-white via-slate-50 to-slate-100/70">
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-indigo-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-violet-500/10 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50/90 px-3.5 py-1.5 text-xs font-bold text-indigo-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>Dipercaya sejak 2023</span>
                <span class="text-indigo-300">•</span>
                <span>Stok Real-Time</span>
                <span class="text-indigo-300">•</span>
                <span>Free Charger ≥ 2 Hari</span>
            </div>

            <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight text-slate-900 sm:text-5xl">
                {{ $settings->hero_title }}
            </h1>

            <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $settings->hero_subtitle }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $settings->booking_url }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/25 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    <span>Cek Stok &amp; Booking Sekarang</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-800 shadow-sm transition hover:bg-slate-50">
                    Konsultasi via WhatsApp
                </a>
            </div>

            <div class="mt-9 grid max-w-lg grid-cols-3 gap-4 border-t border-slate-200 pt-6">
                <div>
                    <div class="text-xl font-extrabold text-slate-900 sm:text-2xl">2023</div>
                    <div class="text-xs font-medium text-slate-500">Melayani Kediri</div>
                </div>
                <div>
                    <div class="text-xl font-extrabold text-indigo-600 sm:text-2xl">&lt; 1 Mnt</div>
                    <div class="text-xs font-medium text-slate-500">Booking Mandiri</div>
                </div>
                <div>
                    <div class="text-xl font-extrabold text-emerald-600 sm:text-2xl">GRATIS</div>
                    <div class="text-xs font-medium text-slate-500">Charger ≥ 2 Hari</div>
                </div>
            </div>
        </div>

        {{-- Right Card: Ringkasan Tarif Cepat --}}
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-slate-800/10 bg-slate-900 p-6 text-white shadow-2xl shadow-slate-900/15 sm:p-7">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-indigo-300">Ringkasan Tarif</p>
                        <h2 class="mt-0.5 text-lg font-extrabold">Daftar Harga Cepat</h2>
                    </div>
                    <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-[11px] font-bold text-emerald-300">Ready Stock</span>
                </div>

                <div class="mt-5 divide-y divide-slate-800">
                    @foreach($units->take(4) as $quickUnit)
                        <div class="flex items-center justify-between py-3.5">
                            <div>
                                <div class="text-sm font-bold text-white">{{ $quickUnit->name }}</div>
                                <div class="text-xs text-slate-400">{{ $quickUnit->range_spec }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-extrabold text-indigo-300">Rp {{ number_format($quickUnit->price_per_day, 0, ',', '.') }}</div>
                                <div class="text-[11px] text-slate-500">/hari</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-3.5 py-2.5 text-xs leading-relaxed text-emerald-200">
                    <strong>Info Charger:</strong> Sewa 1 hari include unit &amp; earset (charger +Rp 2.000/unit). Sewa ≥ 2 hari <strong>otomatis gratis charger</strong>.
                </div>

                <a href="{{ $settings->booking_url }}" class="mt-5 block w-full rounded-xl bg-white py-3 text-center text-sm font-extrabold text-slate-900 transition hover:bg-indigo-50">
                    Buka Form Booking Online &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Cocok Untuk Berbagai Acara --}}
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl gap-4 px-4 py-8 sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
        @foreach([
            ['EO & Konser', 'Koordinasi panggung, FOH, & kru lapangan'],
            ['Wedding Organizer', 'Unit slim rapi & intercom full-duplex'],
            ['Kampus & Sekolah', 'Hemat untuk panitia lomba & event osis'],
            ['Security & Proyek', 'Sinyal stabil untuk area outdoor luas'],
        ] as $use)
            <div class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-xs font-extrabold text-indigo-700">✓</span>
                <div>
                    <div class="text-sm font-bold text-slate-900">{{ $use[0] }}</div>
                    <div class="text-xs text-slate-500">{{ $use[1] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Katalog Unit --}}
<section id="unit" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">Katalog Unit &amp; Harga</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pilih Unit Sesuai Kebutuhan Acara</h2>
        </div>
        <a href="{{ $settings->booking_url }}" class="text-sm font-bold text-indigo-600 hover:underline">Lihat ketersediaan real-time &rarr;</a>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($units as $unit)
            <article class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl hover:shadow-indigo-500/10">
                <div>
                    @if($unit->image)
                        <img src="{{ asset('storage/' . $unit->image) }}" alt="{{ $unit->name }}" class="mb-4 h-44 w-full rounded-xl object-cover" loading="lazy">
                    @else
                        <div class="mb-4 flex h-36 w-full items-center justify-center rounded-xl bg-gradient-to-br from-slate-100 to-indigo-50 text-indigo-600">
                            <svg class="h-12 w-12 opacity-80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <rect x="7" y="7" width="10" height="14" rx="2"/>
                                <path d="M9 7V3m6 4V5M10 11h4m-4 4h4"/>
                            </svg>
                        </div>
                    @endif
                    <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-indigo-700">{{ $unit->category }}</span>
                    <h3 class="mt-2.5 text-lg font-extrabold text-slate-900">
                        <a href="{{ route('unit.show', $unit->slug) }}" class="transition group-hover:text-indigo-600">{{ $unit->name }}</a>
                    </h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $unit->tagline }}</p>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($unit->price_per_day, 0, ',', '.') }}</span>
                        <span class="text-xs font-medium text-slate-500">/hari</span>
                    </div>
                    <ul class="mt-4 space-y-2 border-t border-slate-100 pt-3.5 text-xs text-slate-600">
                        @if($unit->range_spec)<li class="flex gap-1.5"><span class="text-slate-400">•</span><span><strong>Jangkauan:</strong> {{ $unit->range_spec }}</span></li>@endif
                        @if($unit->inclusions_1day)<li class="flex gap-1.5"><span class="text-slate-400">•</span><span><strong>1 Hari:</strong> {{ $unit->inclusions_1day }}</span></li>@endif
                        @if($unit->inclusions_2day)<li class="rounded-lg bg-emerald-50 px-2.5 py-1.5 font-semibold text-emerald-700">≥ 2 Hari: {{ $unit->inclusions_2day }}</li>@endif
                    </ul>
                </div>
                <div class="mt-5 flex gap-2">
                    <a href="{{ $settings->booking_url }}" class="flex-1 rounded-xl bg-slate-900 py-2.5 text-center text-xs font-bold text-white transition hover:bg-indigo-600">Sewa Sekarang</a>
                    <a href="{{ route('unit.show', $unit->slug) }}" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">Detail</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Cara Booking --}}
<section id="cara-sewa" class="border-y border-slate-200 bg-white py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="max-w-2xl">
            <p class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">Self-Digital Booking</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Cara Sewa HT Kurang dari 1 Menit</h2>
            <p class="mt-2 text-sm text-slate-600">Tidak perlu tunggu admin balas untuk cek stok — semua bisa langsung lewat HP Anda.</p>
        </div>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['01', 'Pilih Tanggal & Jam', 'Tentukan jadwal pengambilan dan pengembalian sesuai durasi event Anda.'],
                ['02', 'Pilih Unit & Durasi', 'Cek stok real-time. Sewa ≥ 2 hari otomatis gratis charger di keranjang.'],
                ['03', 'Isi Data Penyewa', 'Lengkapi identitas singkat lalu klik konfirmasi booking agar unit langsung aman.'],
                ['04', 'Ambil di Lokasi', 'Ambil di Mojoroto, Kota Kediri dengan jaminan 1 identitas asli (KTP/KTM/SIM).'],
            ] as $step)
                <div class="relative rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-xs font-extrabold text-white shadow-sm">{{ $step[0] }}</span>
                    <h3 class="mt-3.5 text-base font-bold text-slate-900">{{ $step[1] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Portfolio --}}
@if($portfolios->isNotEmpty())
<section id="portfolio" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
    <p class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">Dipercaya Berbagai Event</p>
    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Portfolio Event Kediri Raya</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($portfolios as $item)
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <div>
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="mb-4 h-44 w-full rounded-xl object-cover" loading="lazy">
                    @endif
                    <div class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">{{ $item->location }}</div>
                    <h3 class="mt-3 text-base font-extrabold leading-snug text-slate-900">{{ $item->title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item->summary }}</p>
                </div>
                @if($item->unit_used)
                    <div class="mt-4 border-t border-slate-100 pt-3 text-xs font-semibold text-slate-500">Unit: {{ $item->unit_used }}</div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section id="faq" class="border-t border-slate-200 bg-white py-16">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <div class="text-center">
            <p class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">FAQ &amp; Ketentuan</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pertanyaan yang Sering Ditanyakan</h2>
        </div>
        <div class="mt-8 space-y-3">
            @foreach($faqs as $faq)
                <details class="group rounded-2xl border border-slate-200 bg-slate-50/80 p-5 transition open:border-indigo-200 open:bg-indigo-50/30">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-slate-900 sm:text-base">
                        <span>{{ $faq->question }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-indigo-600 shadow-sm transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $faq->answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Artikel SEO --}}
@if($articles->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-widest text-indigo-600">Panduan &amp; Informasi</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Artikel Terbaru</h2>
        </div>
        <a href="{{ route('articles.index') }}" class="text-sm font-bold text-indigo-600 hover:underline">Semua artikel &rarr;</a>
    </div>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($articles as $article)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <span class="inline-block rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $article->category }}</span>
                <h3 class="mt-3 text-base font-extrabold leading-snug text-slate-900">
                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-indigo-600">{{ $article->title }}</a>
                </h3>
                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- Bottom CTA Banner --}}
<section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
    <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-violet-600 to-indigo-700 p-8 text-center text-white shadow-xl shadow-indigo-600/20 sm:p-12">
        <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Siap Amankan Unit HT untuk Event Anda?</h2>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-indigo-100 sm:text-base">
            Cek ketersediaan stok real-time dan selesaikan pemesanan mandiri dalam waktu kurang dari 1 menit.
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ $settings->booking_url }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-extrabold text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                Booking Online Sekarang
            </a>
            <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                Chat WhatsApp Admin
            </a>
        </div>
    </div>
</section>
@endsection
