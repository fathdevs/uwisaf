@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- ===== HERO: rotating headline ===== --}}
    <section data-hero data-interval="7000" class="relative isolate min-h-[calc(100svh-65px)] overflow-hidden bg-brand-950 text-white">
        @php
            $slides = [
                [
                    'image' => 'images/hero-1.jpg',
                    'badge' => 'UWISAF • Al Furqon Palembang',
                    'words' => ['Setiap', 'Rupiah', 'Menjadi', 'Ladang', 'Pahala', 'yang', 'Mengalir'],
                    'sub' => 'Unit Wakaf, Infaq dan Shodaqoh Al Furqon Palembang, menghimpun kebaikan umat untuk pendidikan, kemanusiaan, dan dakwah.',
                    'cta' => ['Donasi Sekarang', route('donations.create', 'wakaf-lahan-smait-alfurqon')],
                    'card' => [
                        'kicker' => 'Wakaf • Infaq • Shodaqoh',
                        'title' => 'Program Wakaf Infaq Shodaqoh Al-Furqon',
                        'text' => 'Salurkan terbaik Anda untuk pendidikan, kemanusiaan, dan dakwah.',
                        'label' => 'Sedekah Sekarang',
                        'cta' => route('donations.create', 'wakaf-lahan-smait-alfurqon'),
                    ],
                ],
                [
                    'image' => 'images/wakaf-lahan.jpg',
                    'badge' => 'Wakaf Lahan • Al Furqon Palembang',
                    'words' => ['Wakafkan', 'Lahan', 'untuk', 'Generasi', 'Penghafal', 'Al-Qur\'an'],
                    'sub' => 'Ikhtiar pembebasan lahan di Jl. Soleiman Amin Palembang untuk berdirinya SMAIT Al Furqon.',
                    'cta' => ['Wakaf Sekarang', route('campaigns.show', 'wakaf-lahan-smait-alfurqon')],
                    'card' => [
                        'kicker' => 'Wakaf Pembebasan Lahan',
                        'title' => 'Program Wakaf Infaq Shodaqoh Al-Furqon',
                        'text' => 'Bantu berdirinya SMAIT Al Furqon, rumah bagi para penghafal Al-Qur\'an.',
                        'label' => 'Sedekah Wakaf Lahan',
                        'cta' => route('donations.create', 'wakaf-lahan-smait-alfurqon'),
                    ],
                ],
                [
                    'image' => 'images/masip.jpg',
                    'badge' => 'Program MASIP • Al Furqon Palembang',
                    'words' => ['Bisikan', 'Kecil', 'Anda,', 'Masa', 'Depan', 'Anak', 'Yatim'],
                    'sub' => 'Beasiswa biaya sekolah untuk anak yatim dan dhuafa, dari TK, SD, SMP, hingga SMA di Al Furqon Palembang.',
                    'cta' => ['Bantu Beasiswa', route('campaigns.show', 'masip-beasiswa-anak-yatim')],
                    'card' => [
                        'kicker' => 'Pendaftaran Orang Tua Asuh',
                        'title' => 'Program Wakaf Infaq Shodaqoh Al-Furqon',
                        'text' => 'Bantu masa depan anak yatim & dhuafa menjadi Orang Tua Asuh.',
                        'label' => 'Sedekah Program MASIP',
                        'cta' => route('donations.create', 'masip-beasiswa-anak-yatim'),
                    ],
                ],
            ];
        @endphp

        @foreach ($slides as $i => $slide)
            <div data-slide {{ $i === 0 ? 'data-active' : '' }}
                 class="hero-slide {{ $i === 0 ? 'is-active' : '' }} absolute inset-0">
                <div class="hero-bg absolute inset-0">
                @if ($i === 0)<img src="{{ asset($slide['image']) }}" alt="" fetchpriority="high" class="h-full w-full object-cover">@else<img src="{{ asset($slide['image']) }}" alt="" class="h-full w-full object-cover">@endif
                    <div class="absolute inset-0 bg-gradient-to-b from-brand-950/95 via-brand-950/25 to-brand-950/50"></div>
                    <div data-slide-loader class="absolute inset-0 z-10 flex items-start justify-center bg-brand-950 pt-24" aria-hidden="true">
                        <svg class="h-10 w-10 animate-spin text-gold-400 motion-reduce:animate-none" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/>
                        </svg>
                    </div>
                </div>

                <div class="hero-content relative mx-auto flex min-h-[calc(100svh-65px)] max-w-7xl flex-col justify-between px-4 pb-[84px] pt-[60px] sm:px-6 sm:pb-[100px] sm:pt-[60px] lg:px-8">
                    <div class="max-w-3xl">
                        <p class="mb-2 inline-flex rounded-full border border-gold-400/50 bg-brand-950/30 px-4 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-gold-400 backdrop-blur-sm sm:mb-5 sm:text-xs">
                            {{ $slide['badge'] }}
                        </p>

                        <h1 class="text-[1.85rem] font-bold leading-[1.04] tracking-tight sm:text-5xl lg:text-6xl">
                            @foreach ($slide['words'] as $wi => $word)
                                <span class="hero-word" style="--word-i: {{ $wi }}">{{ $word }}{!! $loop->last ? '' : '&nbsp;' !!}</span>
                            @endforeach
                        </h1>

                        <p class="mt-2 max-w-xl text-[13px] leading-relaxed text-white/75 sm:mt-5 sm:text-lg">
                            {{ $slide['sub'] }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-2 sm:mt-8 sm:gap-3">
                            <a href="{{ $slide['cta'][1] }}"
                               class="group inline-flex items-center gap-1.5 rounded-full bg-gold-500 px-3.5 py-2.5 text-xs font-bold text-brand-950 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400 hover:shadow-xl hover:shadow-gold-500/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400 sm:gap-2 sm:px-7 sm:py-3.5 sm:text-sm">
                                {{ $slide['cta'][0] }}
                                <svg class="h-3.5 w-3.5 transition group-hover:translate-x-0.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                            <a href="{{ route('campaigns.index') }}"
                               class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-2.5 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-7 sm:py-3.5 sm:text-sm">
                                Jelajahi Program
                            </a>
                        </div>
                    </div>

                    <div class="mt-2 rounded-2xl border border-white/15 bg-white/10 p-3 shadow-xl shadow-brand-950/30 backdrop-blur-md sm:mt-8 sm:p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-gold-400 sm:text-xs">{{ $slide['card']['kicker'] }}</p>
                        <h2 class="mt-0.5 text-[15px] font-bold leading-snug text-white sm:mt-1.5 sm:text-xl">{{ $slide['card']['title'] }}</h2>
                        <p class="mt-1 text-xs leading-relaxed text-white/75 sm:text-sm">{{ $slide['card']['text'] }}</p>
                        <a href="{{ $slide['card']['cta'] }}"
                           class="mt-1.5 inline-flex items-center gap-2 rounded-lg border border-gold-400/30 bg-brand-950/30 px-3.5 py-2 text-[11px] font-semibold text-gold-400 backdrop-blur-sm transition hover:bg-brand-950/50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400 sm:mt-4 sm:px-4 sm:py-2.5 sm:text-sm">
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            </svg>
                            {{ $slide['card']['label'] }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- progress indicators --}}
        <div class="absolute left-4 top-3 z-20 flex w-40 items-center gap-1.5 sm:left-6 sm:top-4 sm:w-56">
            @foreach ($slides as $i => $slide)
                <button data-slide-dot aria-label="Slide {{ $i + 1 }}"
                        class="group relative h-1 flex-1 overflow-hidden rounded-full bg-white/25">
                    <span class="hero-progress-fill absolute inset-0 rounded-full bg-gold-400 {{ $i === 0 ? 'is-active' : '' }}"></span>
                </button>
            @endforeach
            <button data-hero-pause type="button" aria-pressed="false" aria-label="Jeda rotasi slide"
                    class="ml-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-white/30 text-white/90 transition hover:bg-white/10">
                <svg data-icon-pause class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6m4-6v6"/></svg>
                <svg data-icon-play class="hidden h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.14v13.72L19 12 8 5.14Z"/></svg>
            </button>
        </div>
    </section>

    {{-- ===== STATS (server-rendered real values, counter animates on top) ===== --}}
    <section class="relative z-10 mx-auto -mt-16 max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="reveal grid gap-px overflow-hidden rounded-2xl bg-stone-200 shadow-xl shadow-stone-900/5 sm:grid-cols-3">
            <div class="@container bg-white p-6 text-center sm:p-8">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                    @include('partials.icon', ['name' => 'wallet', 'class' => 'h-5 w-5'])
                </span>
                <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Total Donasi Wakaf Terkumpul</p>
                <p class="mt-3 whitespace-nowrap text-[clamp(0.95rem,10cqi,2.25rem)] font-extrabold tabular-nums tracking-tight text-brand-700" data-count="{{ $totalWakaf }}" data-prefix="Rp ">Rp {{ number_format($totalWakaf, 0, ',', '.') }}</p>
            </div>
            <div class="@container bg-white p-6 text-center sm:p-8">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-gold-400/20 text-gold-600">
                    @include('partials.icon', ['name' => 'gift', 'class' => 'h-5 w-5'])
                </span>
                <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Total Infaq & Shodaqoh Terkumpul</p>
                <p class="mt-3 whitespace-nowrap text-[clamp(0.95rem,10cqi,2.25rem)] font-extrabold tabular-nums tracking-tight text-brand-700" data-count="{{ $totalInfaq }}" data-prefix="Rp ">Rp {{ number_format($totalInfaq, 0, ',', '.') }}</p>
            </div>
            <div class="@container bg-white p-6 text-center sm:p-8">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                    @include('partials.icon', ['name' => 'layout-grid', 'class' => 'h-5 w-5'])
                </span>
                <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Program Aktif</p>
                <p class="mt-3 whitespace-nowrap text-[clamp(0.95rem,10cqi,2.25rem)] font-extrabold tabular-nums tracking-tight text-brand-700" data-count="{{ $activePrograms }}">{{ $activePrograms }}</p>
            </div>
        </div>
    </section>

    {{-- ===== HADITS QUOTE ===== --}}
    <section class="mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:px-8">
        <div class="reveal">
            <svg class="mx-auto h-8 w-8 text-gold-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 8C7 8 5 10 5 12.5S7 17 9.5 17c.4 0 .8-.05 1.2-.15C10 19 8.5 20.5 6.5 21l1 2c4-1.5 7-5 7-10.5C14.5 10 12.5 8 9.5 8Zm10 0C17 8 15 10 15 12.5S17 17 19.5 17c.4 0 .8-.05 1.2-.15C20 19 18.5 20.5 16.5 21l1 2c4-1.5 7-5 7-10.5C24.5 10 22.5 8 19.5 8Z"/></svg>
            <blockquote class="mt-6 text-xl font-medium leading-relaxed text-stone-700 sm:text-2xl">
                “Wahai Sahabatku, siapa saja di antara kalian yang menyumbangkan hartanya untuk dapat membebaskan sumur itu, lalu menyumbangkannya untuk umat, maka akan mendapat surga-Nya Allah Ta'ala.”
            </blockquote>
            <p class="mt-4 text-sm font-semibold uppercase tracking-widest text-stone-500">HR. Muslim</p>
        </div>
    </section>

    {{-- ===== FEATURED PROGRAMS ===== --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-600">
                        @include('partials.icon', ['name' => 'sparkles', 'class' => 'h-4 w-4'])
                        Program Pilihan
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Bismillah, Mulai dari Sini</h2>
                    <p class="mt-3 max-w-xl text-stone-500">Program-program unggulan yang sedang menunggu ikhtiar terbaik dari Anda.</p>
                </div>
                <a href="{{ route('campaigns.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                    Semua Program
                    @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($featured as $campaign)
                    @include('partials.campaign-card', ['campaign' => $campaign])
                @empty
                    <p class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center text-sm text-stone-500">Belum ada program pilihan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== WHY UWISAF ===== --}}
    <section class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-2xl text-center">
                <p class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-600">
                    @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-4 w-4'])
                    Mengapa UWISAF
                </p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Amanah Mengelola Kebaikan Anda</h2>
                <p class="mt-3 text-stone-500">Setiap rupiah yang Anda titipkan dikelola secara amanah dan disalurkan langsung kepada penerima manfaat.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['landmark', 'Unit Resmi Yayasan', 'UWISAF adalah unit penghimpunan dan penyaluran dana di bawah naungan Yayasan SIT Al Furqon Palembang.'],
                    ['users', 'Penerima Manfaat Nyata', 'Dana disalurkan untuk pendidikan, anak yatim & dhuafa, kemanusiaan, dakwah, dan pemberdayaan ekonomi umat.'],
                    ['check-circle', 'Penyaluran Langsung', 'Bantuan didistribusikan langsung oleh tim dan relawan UWISAF di lokasi penerima manfaat.'],
                    ['shield-check', 'Kelola Transparan', 'Laporan kegiatan dan penyaluran rutin dipublikasikan melalui berita & kanal resmi UWISAF.'],
                ] as [$icon, $title, $desc])
                    <div class="reveal rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                            @include('partials.icon', ['name' => $icon, 'class' => 'h-5 w-5'])
                        </span>
                        <h3 class="mt-4 font-bold text-stone-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-500">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== ALL PROGRAMS (non-featured) ===== --}}
    @if ($campaigns->isNotEmpty())
        <section class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal text-center">
                    <p class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-600">
                        @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
                        Semua Pilihan Kebaikan
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Wakaf, Infaq & Shodaqoh</h2>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-4 gap-y-6 sm:gap-6 lg:grid-cols-3">
                    @foreach ($campaigns as $campaign)
                        @include('partials.campaign-card', ['campaign' => $campaign])
                    @endforeach
                </div>
                <div class="mt-10 text-center">
                    <a href="{{ route('campaigns.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 px-6 py-3 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                        Lihat Semua Program
                        @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== NEWS ===== --}}
    <section class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-600">
                        @include('partials.icon', ['name' => 'newspaper', 'class' => 'h-4 w-4'])
                        Berita & Artikel
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Kabar Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                    Semua Berita
                    @include('partials.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($posts as $post)
                    <article class="reveal group">
                        <a href="{{ route('news.show', $post) }}" class="block overflow-hidden rounded-2xl">
                            <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                        <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $post->category }} · {{ $post->published_at->translatedFormat('d M Y') }}</p>
                        <h3 class="mt-1.5 font-bold leading-snug text-stone-900">
                            <a href="{{ route('news.show', $post) }}" class="transition group-hover:text-brand-700">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-stone-500">{{ $post->excerpt }}</p>
                    </article>
                @empty
                    <p class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center text-sm text-stone-500">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== CTA BANNER ===== --}}
    <section class="relative overflow-hidden bg-brand-900 py-20">
        <div class="absolute inset-0 opacity-10">
            <img src="{{ asset('images/hero-1.jpg') }}" alt="" loading="lazy" class="h-full w-full object-cover">
        </div>
        <div class="reveal relative mx-auto max-w-3xl px-4 text-center text-white sm:px-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UWISAF" width="512" height="512" class="mx-auto h-16 w-auto rounded-xl bg-white/10 p-1.5">
            <h2 class="mt-6 text-3xl font-bold tracking-tight sm:text-4xl">Terima Kasih, Donasi Anda Sangat Bermanfaat</h2>
            <p class="mt-4 text-brand-100/90">Semakin banyak kita meringankan beban orang lain, maka percayalah bahwa Allah juga akan meringankan beban kita.</p>
            <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
               class="mt-8 inline-flex items-center gap-2 rounded-full bg-gold-500 px-8 py-4 text-sm font-bold text-brand-950 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400">
                Bismillah, Saya Mau Donasi
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
@endsection
