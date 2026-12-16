<header class="sticky top-0 z-40 border-b border-stone-200/70 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UWISAF" width="512" height="512" class="h-10 w-auto">
            <span class="hidden flex-col leading-tight sm:flex">
                <span class="text-lg font-bold tracking-tight text-brand-800">UWISAF</span>
                <span class="text-[10px] font-medium uppercase tracking-widest text-stone-500">Al Furqon Palembang</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
            @foreach ([
                'Beranda' => route('home'),
                'Program' => route('campaigns.index'),
                'Berita & Artikel' => route('news.index'),
                'Tentang' => route('about'),
            ] as $label => $url)
                <a href="{{ $url }}"
                   class="rounded-full px-4 py-2 text-sm font-medium text-stone-600 transition hover:bg-brand-50 hover:text-brand-800 {{ url()->current() === $url ? 'bg-brand-50 text-brand-800' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
               class="hidden items-center gap-1.5 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 hover:shadow-md sm:inline-flex">
                @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
                Donasi Sekarang
            </a>

            <button data-nav-toggle aria-expanded="false" aria-label="Buka menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full text-stone-600 transition hover:bg-stone-100 md:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div data-nav-menu class="hidden border-t border-stone-200 bg-white px-4 pb-4 pt-2 md:hidden">
        @foreach ([
            'Beranda' => [route('home'), 'home'],
            'Program' => [route('campaigns.index'), 'layout-grid'],
            'Berita & Artikel' => [route('news.index'), 'newspaper'],
            'Tentang' => [route('about'), 'info'],
        ] as $label => [$url, $icon])
            <a href="{{ $url }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-brand-50 hover:text-brand-800">
                @include('partials.icon', ['name' => $icon, 'class' => 'h-5 w-5 text-brand-600'])
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
           class="mt-2 flex items-center justify-center gap-1.5 rounded-full bg-brand-700 px-4 py-2.5 text-center text-sm font-semibold text-white">
            @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
            Donasi Sekarang
        </a>
    </div>
</header>
