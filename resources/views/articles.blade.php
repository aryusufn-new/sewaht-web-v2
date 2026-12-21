@extends('layouts.app')

@section('title', 'Artikel & Tips Sewa HT - ' . $settings->site_name)

@section('content')
<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <h1 class="text-3xl font-black text-slate-900">Artikel &amp; Panduan Sewa HT Kediri</h1>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($articles as $article)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="text-xs font-semibold text-indigo-600">{{ $article->category }}</span>
                <h2 class="mt-1.5 text-lg font-bold text-slate-900">
                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-indigo-600">{{ $article->title }}</a>
                </h2>
                <p class="mt-2 text-sm text-slate-600">{{ $article->excerpt }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
</div>
@endsection
