<header class="sticky top-0 z-40 border-b border-white/10 bg-gradient-to-r from-brand-950/95 via-brand-900/90 to-brand-950/95 text-white shadow-lg shadow-brand-950/20 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UWISAF" width="512" height="512" class="h-10 w-10 rounded-full object-cover ring-1 ring-white/20">
            <span class="hidden flex-col leading-tight sm:flex">
                <span class="text-lg font-bold tracking-tight text-white">UWISAF</span>
                <span class="text-[10px] font-medium uppercase tracking-widest text-white/60">Al Furqon Palembang</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
            @foreach ([
                'Beranda' => ['home', route('home')],
                'Program' => ['campaigns.index', route('campaigns.index')],
                'Berita & Artikel' => ['news.index', route('news.index')],
                'Tentang' => ['about', route('about')],
            ] as $label => [$routeName, $url])
                <a href="{{ $url }}" aria-current="{{ request()->routeIs($routeName) ? 'page' : 'false' }}"
                   class="rounded-full px-4 py-2 text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400 {{ request()->routeIs($routeName) ? 'bg-white/10 text-gold-400' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
               class="hidden items-center gap-1.5 rounded-full bg-gold-500 px-5 py-2.5 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-gold-400 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400 sm:inline-flex">
                @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
                Donasi Sekarang
            </a>

            <button data-nav-toggle aria-expanded="false" aria-label="Buka menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full text-white transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400 md:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div data-nav-menu class="hidden border-t border-white/10 bg-brand-950/95 px-4 pb-4 pt-2 backdrop-blur-md md:hidden">
        @foreach ([
            'Beranda' => ['home', route('home')],
            'Program' => ['layout-grid', route('campaigns.index')],
            'Berita & Artikel' => ['newspaper', route('news.index')],
            'Tentang' => ['info', route('about')],
        ] as $label => [$icon, $url])
            <a href="{{ $url }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white">
                @include('partials.icon', ['name' => $icon, 'class' => 'h-5 w-5 text-gold-400'])
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('donations.create', 'wakaf-lahan-smait-alfurqon') }}"
           class="mt-2 flex items-center justify-center gap-1.5 rounded-full bg-gold-500 px-4 py-3 text-center text-sm font-semibold text-brand-950">
            @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
            Donasi Sekarang
        </a>
    </div>
</header>
