@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)

@section('content')
    <section class="bg-brand-950 py-10 text-white">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <nav class="text-xs text-brand-300" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-white">Berita & Artikel</a>
                <span class="mx-1.5">/</span>
                <span class="text-white">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</span>
            </nav>
            <p class="mt-4 text-xs font-semibold uppercase tracking-widest text-gold-400">{{ $post->category }} · {{ $post->published_at->translatedFormat('d F Y') }}</p>
            <h1 class="mt-2 text-2xl font-bold leading-tight tracking-tight sm:text-4xl">{{ $post->title }}</h1>
        </div>
    </section>

    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" decoding="async" fetchpriority="high"
             class="aspect-[16/9] w-full rounded-2xl object-cover shadow-lg">

        {{-- Share --}}
        <div class="mt-6 flex items-center gap-2 text-sm">
            <span class="font-medium text-stone-500">Bagikan:</span>
            <a href="https://wa.me/?text={{ urlencode($post->title.' — '.url()->current()) }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 px-3.5 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-brand-300 hover:text-brand-700">
                @include('partials.icon', ['name' => 'message-circle', 'class' => 'h-3.5 w-3.5'])
                WhatsApp
            </a>
            <button type="button" data-copy="{{ url()->current() }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 px-3.5 py-1.5 text-xs font-semibold text-stone-600 transition hover:border-brand-300 hover:text-brand-700">
                @include('partials.icon', ['name' => 'copy', 'class' => 'h-3.5 w-3.5'])
                <span data-copy-label>Salin Tautan</span>
            </button>
        </div>

        <div class="prose prose-stone mt-8 max-w-none prose-p:leading-relaxed prose-headings:font-bold">
            {!! nl2br(e($post->body)) !!}
        </div>

        <div class="mt-10 flex items-center gap-3 rounded-2xl bg-brand-50 p-5">
            <img src="{{ asset('images/logo.png') }}" alt="UWISAF" width="512" height="512" loading="lazy" class="h-12 w-auto rounded-lg bg-white p-1">
            <div class="flex-1">
                <p class="text-sm font-bold text-brand-800">Ditulis oleh tim UWISAF</p>
                <p class="text-xs text-stone-500">Unit Wakaf, Infaq & Shodaqoh Al Furqon Palembang</p>
            </div>
            <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
               class="hidden shrink-0 rounded-full bg-brand-700 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-brand-800 sm:block">
                Donasi Sekarang
            </a>
        </div>

        {{-- Related --}}
        @if ($latest->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-xl font-bold tracking-tight text-stone-900">Baca Juga</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach ($latest as $related)
                        <article class="group">
                            <a href="{{ route('news.show', $related) }}" class="block overflow-hidden rounded-2xl">
                                <img src="{{ asset($related->image) }}" alt="{{ $related->title }}" loading="lazy" decoding="async"
                                     class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                            </a>
                            <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $related->published_at->translatedFormat('d M Y') }}</p>
                            <h3 class="mt-1 font-bold leading-snug text-stone-900">
                                <a href="{{ route('news.show', $related) }}" class="transition group-hover:text-brand-700">{{ $related->title }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
