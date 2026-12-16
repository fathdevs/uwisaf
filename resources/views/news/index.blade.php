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
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="reveal group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <a href="{{ route('news.show', $post) }}" class="block overflow-hidden">
                        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $post->category }} · {{ $post->published_at->translatedFormat('d M Y') }}</p>
                        <h2 class="mt-1.5 font-bold leading-snug text-stone-900">
                            <a href="{{ route('news.show', $post) }}" class="transition group-hover:text-brand-700">{{ $post->title }}</a>
                        </h2>
                        <p class="mt-2 line-clamp-3 text-sm text-stone-500">{{ $post->excerpt }}</p>
                        <a href="{{ route('news.show', $post) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700">
                            Baca Selengkapnya
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center text-sm text-stone-500">Belum ada berita atau artikel.</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $posts->links() }}</div>
    </section>
@endsection
