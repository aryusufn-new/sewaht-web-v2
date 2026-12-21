@extends('layouts.app')

@section('title', $unit->meta_title ?: $unit->name . ' - ' . $settings->site_name)
@section('description', $unit->meta_description ?: $unit->tagline)

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
    <a href="{{ route('home') }}#unit" class="text-sm font-semibold text-indigo-600 hover:underline">&larr; Kembali ke Katalog</a>
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
        <span class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-bold uppercase text-indigo-700">{{ $unit->category }}</span>
        <h1 class="mt-3 text-2xl font-black text-slate-900 sm:text-3xl">{{ $unit->name }}</h1>
        <p class="mt-2 text-slate-600">{{ $unit->tagline }}</p>
        <div class="mt-4 text-3xl font-black text-indigo-600">
            Rp {{ number_format($unit->price_per_day, 0, ',', '.') }}<span class="text-sm font-medium text-slate-500">/hari</span>
        </div>
        <div class="mt-6 grid gap-3 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
            @if($unit->range_spec)<div><strong>Jangkauan:</strong> {{ $unit->range_spec }}</div>@endif
            @if($unit->battery_spec)<div><strong>Baterai:</strong> {{ $unit->battery_spec }}</div>@endif
            @if($unit->inclusions_1day)<div><strong>Sewa 1 Hari:</strong> {{ $unit->inclusions_1day }}</div>@endif
            @if($unit->inclusions_2day)<div class="text-emerald-700"><strong>Sewa ≥ 2 Hari:</strong> {{ $unit->inclusions_2day }}</div>@endif
        </div>
        <div class="prose mt-6 max-w-none text-sm leading-relaxed text-slate-700">
            {!! $unit->description !!}
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ $settings->booking_url }}" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white hover:bg-indigo-700">Booking Unit Ini</a>
            <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" rel="noopener" class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-bold text-slate-800 hover:bg-slate-50">Tanya via WhatsApp</a>
        </div>
    </div>
</div>
@endsection
