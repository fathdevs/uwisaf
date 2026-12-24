@extends('layouts.app')

@section('title', 'Berita & Artikel')

@section('content')
    <section class="bg-brand-950 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-400">
                @include('partials.icon', ['name' => 'newspaper', 'class' => 'h-4 w-4'])
                Kabar UWISAF
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Berita & Artikel</h1>
            <p class="mt-3 max-w-2xl text-brand-100/90">Cerita, laporan kegiatan, dan kabar penyaluran dari tim UWISAF Al Furqon Palembang.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        {{-- Featured article (artikel terbaru pertama) --}}
        @if ($posts->onFirstPage() && $posts->isNotEmpty())
            @php($lead = $posts->first())
            <article class="reveal group mb-10 grid gap-6 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-xl lg:grid-cols-2">
                <a href="{{ route('news.show', $lead) }}" class="relative block overflow-hidden">
                    <img src="{{ asset($lead->image) }}" alt="{{ $lead->title }}" decoding="async"
                         class="h-full min-h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                    <span class="absolute left-4 top-4 rounded-full bg-gold-500 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-brand-950">Sorotan</span>
                </a>
                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $lead->category }} · {{ $lead->published_at->translatedFormat('d F Y') }}</p>
                    <h2 class="mt-2 text-xl font-bold leading-snug text-stone-900 sm:text-2xl">
                        <a href="{{ route('news.show', $lead) }}" class="transition group-hover:text-brand-700">{{ $lead->title }}</a>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-stone-500">{{ $lead->excerpt }}</p>
                    <a href="{{ route('news.show', $lead) }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 transition hover:gap-2.5">
                        Baca Selengkapnya
                        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
            </article>
        @endif

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts->skip($posts->onFirstPage() ? 1 : 0) as $post)
                <article class="reveal group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <a href="{{ route('news.show', $post) }}" class="block overflow-hidden">
                        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async"
                             class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $post->category }} · {{ $post->published_at->translatedFormat('d M Y') }}</p>
                        <h3 class="mt-1.5 font-bold leading-snug text-stone-900">
                            <a href="{{ route('news.show', $post) }}" class="transition group-hover:text-brand-700">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-stone-500">{{ $post->excerpt }}</p>
                        <a href="{{ route('news.show', $post) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 transition hover:gap-2.5">
                            Baca Selengkapnya
                            @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">{{ $posts->links() }}</div>
    </section>
@endsection
