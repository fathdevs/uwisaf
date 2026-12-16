@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $post->category }} · {{ $post->published_at->translatedFormat('d F Y') }}</p>
        <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight text-stone-900 sm:text-4xl">{{ $post->title }}</h1>

        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" decoding="async" class="mt-8 aspect-[16/9] w-full rounded-2xl object-cover shadow-lg">

        <div class="prose prose-stone mt-8 max-w-none prose-p:leading-relaxed">
            {!! nl2br(e($post->body)) !!}
        </div>

        <div class="mt-10 flex items-center gap-3 rounded-2xl bg-brand-50 p-5">
            <img src="{{ asset('images/logo.png') }}" alt="UWISAF" width="512" height="512" loading="lazy" class="h-12 w-auto rounded-lg bg-white p-1">
            <div class="flex-1">
                <p class="text-sm font-bold text-brand-900">UWISAF, Unit Wakaf, Infaq & Shodaqoh Al Furqon</p>
                <p class="text-xs text-stone-500">Dukung program-program kebaikan kami.</p>
            </div>
            <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}" class="hidden rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 sm:inline-flex">
                Donasi
            </a>
        </div>

        @if ($latest->isNotEmpty())
            <div class="mt-14">
                <h2 class="text-xl font-bold text-stone-900">Berita Lainnya</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-3">
                    @foreach ($latest as $p)
                        <a href="{{ route('news.show', $p) }}" class="group">
                            <img src="{{ asset($p->image) }}" alt="{{ $p->title }}" loading="lazy" class="aspect-[16/10] w-full rounded-xl object-cover">
                            <p class="mt-2.5 text-xs text-stone-500">{{ $p->published_at->translatedFormat('d M Y') }}</p>
                            <h3 class="mt-0.5 text-sm font-semibold leading-snug text-stone-800 group-hover:text-brand-700">{{ $p->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
