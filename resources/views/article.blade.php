@extends('layouts.app')

@section('title', $article->meta_title ?: $article->title)
@section('description', $article->meta_description ?: $article->excerpt)

@section('content')
<article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">&larr; Semua Artikel</a>
    <div class="mt-4 text-xs font-bold uppercase tracking-wider text-indigo-600">{{ $article->category }}</div>
    <h1 class="mt-2 text-3xl font-black leading-tight text-slate-900">{{ $article->title }}</h1>
    <div class="mt-6 space-y-4 text-base leading-relaxed text-slate-700">
        {!! $article->content !!}
    </div>
    <div class="mt-10 rounded-2xl border border-indigo-200 bg-indigo-50 p-6">
        <h2 class="text-lg font-bold text-slate-900">Butuh Sewa HT atau Intercom di Kediri?</h2>
        <p class="mt-1 text-sm text-slate-600">Cek stok real-time dan booking online kurang dari 1 menit.</p>
        <a href="{{ $settings->booking_url }}" class="mt-4 inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Booking Sekarang</a>
    </div>
</article>
@endsection
