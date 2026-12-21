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
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
        <div class="max-w-3xl">
            <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3.5 py-1 text-xs font-semibold text-indigo-700">
                <span>Dipercaya sejak 2023</span>
                <span>•</span>
                <span>Booking Online &lt; 1 Menit</span>
                <span>•</span>
                <span>Free Charger Sewa ≥ 2 Hari</span>
            </div>
            <h1 class="mt-5 text-3xl font-black tracking-tight text-slate-900 sm:text-5xl sm:leading-tight">
                {{ $settings->hero_title }}
            </h1>
            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $settings->hero_subtitle }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $settings->booking_url }}" class="rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
                    Cek Stok &amp; Booking Sekarang
                </a>
                <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-800 transition hover:bg-slate-50">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Katalog Unit --}}
<section id="unit" class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Katalog Unit &amp; Harga</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pilih Unit Sesuai Kebutuhan Acara</h2>
        </div>
        <a href="{{ $settings->booking_url }}" class="text-sm font-semibold text-indigo-600 hover:underline">Lihat ketersediaan real-time &rarr;</a>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($units as $unit)
            <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300">
                <div>
                    @if($unit->image)
                        <img src="{{ asset('storage/' . $unit->image) }}" alt="{{ $unit->name }}" class="mb-4 h-44 w-full rounded-xl object-cover" loading="lazy">
                    @endif
                    <span class="inline-block rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-semibold uppercase text-slate-700">{{ $unit->category }}</span>
                    <h3 class="mt-2.5 text-lg font-bold text-slate-900">
                        <a href="{{ route('unit.show', $unit->slug) }}" class="hover:text-indigo-600">{{ $unit->name }}</a>
                    </h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $unit->tagline }}</p>
                    <div class="mt-4 text-2xl font-black text-indigo-600">
                        Rp {{ number_format($unit->price_per_day, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/hari</span>
                    </div>
                    <ul class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-600">
                        @if($unit->range_spec)<li><strong>Jangkauan:</strong> {{ $unit->range_spec }}</li>@endif
                        @if($unit->inclusions_1day)<li><strong>1 Hari:</strong> {{ $unit->inclusions_1day }}</li>@endif
                        @if($unit->inclusions_2day)<li class="text-emerald-700"><strong>≥ 2 Hari:</strong> {{ $unit->inclusions_2day }}</li>@endif
                    </ul>
                </div>
                <div class="mt-5 flex gap-2">
                    <a href="{{ $settings->booking_url }}" class="flex-1 rounded-xl bg-slate-900 py-2.5 text-center text-xs font-bold text-white hover:bg-indigo-600">Sewa Sekarang</a>
                    <a href="{{ route('unit.show', $unit->slug) }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Cara Booking --}}
<section id="cara-sewa" class="border-y border-slate-200 bg-white py-14">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Self-Digital Booking</p>
        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Cara Sewa HT Kurang dari 1 Menit</h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['01', 'Pilih Tanggal & Jam', 'Tentukan tanggal serta jam pengambilan dan pengembalian sesuai jadwal event Anda.'],
                ['02', 'Pilih Unit & Durasi', 'Cek stok real-time. Sewa ≥ 2 hari otomatis gratis charger tanpa perlu tambah manual.'],
                ['03', 'Isi Data Penyewa', 'Lengkapi identitas singkat lalu klik konfirmasi booking agar unit langsung diamankan.'],
                ['04', 'Ambil di Lokasi', 'Pengambilan langsung di Mojoroto, Kota Kediri dengan jaminan 1 identitas asli (KTP/KTM/SIM).'],
            ] as $step)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <span class="text-xs font-black text-indigo-600">LANGKAH {{ $step[0] }}</span>
                    <h3 class="mt-1.5 text-base font-bold text-slate-900">{{ $step[1] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Portfolio --}}
@if($portfolios->isNotEmpty())
<section id="portfolio" class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Dipercaya Berbagai Event</p>
    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Portfolio Event Kediri Raya</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($portfolios as $item)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="mb-4 h-44 w-full rounded-xl object-cover" loading="lazy">
                @endif
                <div class="text-xs font-semibold text-indigo-600">{{ $item->location }}</div>
                <h3 class="mt-1 text-base font-bold text-slate-900">{{ $item->title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $item->summary }}</p>
                @if($item->unit_used)
                    <div class="mt-3 text-xs font-medium text-slate-500">Unit: {{ $item->unit_used }}</div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section id="faq" class="border-t border-slate-200 bg-white py-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <div class="text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">FAQ &amp; Ketentuan</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pertanyaan yang Sering Ditanyakan</h2>
        </div>
        <div class="mt-8 space-y-3">
            @foreach($faqs as $faq)
                <details class="group rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-bold text-slate-900">
                        <span>{{ $faq->question }}</span>
                        <span class="ml-4 text-indigo-600 transition group-open:rotate-45">+</span>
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
<section class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Panduan &amp; Informasi</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Artikel Terbaru</h2>
        </div>
        <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Semua artikel &rarr;</a>
    </div>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($articles as $article)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="text-xs font-semibold text-indigo-600">{{ $article->category }}</span>
                <h3 class="mt-1.5 text-base font-bold text-slate-900">
                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-indigo-600">{{ $article->title }}</a>
                </h3>
                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $article->excerpt }}</p>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection
