@extends('layouts.app')

@section('title', $campaign->title)
@section('meta_description', $campaign->excerpt)

@section('content')
    <section class="bg-brand-950 py-12 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-brand-300" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('campaigns.index') }}" class="hover:text-white">Program</a>
                <span class="mx-1.5">/</span>
                <span class="text-white">{{ \Illuminate\Support\Str::limit($campaign->title, 40) }}</span>
            </nav>
            <span class="mt-4 inline-block rounded-full bg-gold-500/20 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-300">
                {{ ucfirst($campaign->category) }} · {{ ucfirst($campaign->sector ?? 'umum') }}
            </span>
            <h1 class="mt-3 max-w-3xl text-2xl font-bold leading-tight tracking-tight sm:text-4xl">{{ $campaign->title }}</h1>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_380px]">
            {{-- Left: content --}}
            <div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" decoding="async" class="aspect-[16/9] w-full object-cover">
                </div>

                {{-- Tabs --}}
                <div x-data class="mt-8">
                    <div class="flex gap-1 overflow-x-auto rounded-xl bg-stone-100 p-1" role="tablist" aria-label="Informasi program">
                        @foreach ([
                            ['Deskripsi', 'desc', 'file-text'],
                            ['Info Terbaru', 'info', 'megaphone'],
                            ['Donatur', 'donatur', 'users'],
                        ] as [$label, $tab, $icon])
                            <button data-tab-btn="{{ $tab }}" id="tab-{{ $tab }}" type="button" role="tab"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="panel-{{ $tab }}"
                                    tabindex="{{ $loop->first ? '0' : '-1' }}"
                                    class="flex items-center gap-1.5 whitespace-nowrap rounded-lg px-4 py-2.5 text-sm font-semibold transition {{ $loop->first ? 'bg-white text-brand-800 shadow-sm' : 'text-stone-500 hover:text-stone-800' }}">
                                @include('partials.icon', ['name' => $icon, 'class' => 'h-4 w-4'])
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div data-tab-panel="desc" id="panel-desc" role="tabpanel" aria-labelledby="tab-desc" class="mt-6">
                        <div class="prose prose-stone max-w-none prose-headings:font-bold prose-p:leading-relaxed">
                            {!! nl2br(e($campaign->description)) !!}
                        </div>
                    </div>

                    <div data-tab-panel="info" id="panel-info" role="tabpanel" aria-labelledby="tab-info" class="mt-6 hidden">
                        <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center text-stone-500">
                            <svg class="mx-auto h-10 w-10 text-stone-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5v9m0 0H9m9-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <p class="mt-3 text-sm">Belum ada informasi terbaru untuk program ini.</p>
                        </div>
                    </div>

                    <div data-tab-panel="donatur" id="panel-donatur" role="tabpanel" aria-labelledby="tab-donatur" class="mt-6 hidden">
                        <ul class="divide-y divide-stone-100 rounded-2xl border border-stone-200 bg-white">
                            @forelse ($campaign->paidDonations as $donation)
                                <li class="flex items-center gap-4 p-4">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                                        {{ strtoupper(mb_substr($donation->displayName(), 0, 1)) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-stone-800">{{ $donation->displayName() }}</p>
                                        @if ($donation->message)
                                            <p class="truncate text-xs text-stone-500">“{{ $donation->message }}”</p>
                                        @endif
                                    </div>
                                    <p class="shrink-0 text-sm font-bold text-brand-700">{{ rupiah($donation->amount) }}</p>
                                </li>
                            @empty
                                @foreach ([
                                    ['Ahmad Fauzi', 250000, 'Semoga menjadi amal jariyah untuk keluarga saya'],
                                    ['Siti Aminah', 100000, null],
                                    ['Budi Santoso', 500000, 'Barakallahu fiikum, semoga lancar programnya'],
                                    ['Dewi Lestari', 50000, null],
                                    ['Agus Setiawan', 1000000, 'Sedikit dari rezeki yang Allah amanahkan'],
                                    ['Rina Marlina', 25000, null],
                                    ['Hamba Allah', 250000, 'Semoga mobil ambulan segera terwujud'],
                                    ['Fajar Nugroho', 75000, null],
                                ] as [$name, $amount, $msg])
                                    <li class="flex items-center gap-4 p-4">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                                            {{ strtoupper(mb_substr($name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-semibold text-stone-800">{{ $name }}</p>
                                            @if ($msg)
                                                <p class="truncate text-xs text-stone-500">“{{ $msg }}”</p>
                                            @endif
                                        </div>
                                        <p class="shrink-0 text-sm font-bold text-brand-700">{{ rupiah($amount) }}</p>
                                    </li>
                                @endforeach
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Right: sticky donation box --}}
            <aside>
                <div class="sticky top-24 rounded-2xl border border-stone-200 bg-white p-6 shadow-xl shadow-stone-900/5">
                    <div class="flex items-baseline justify-between">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wide text-stone-500">Terkumpul</span>
                            <p class="text-2xl font-extrabold text-brand-700">{{ rupiah($campaign->collected_amount) }}</p>
                        </div>
                        <span class="rounded-full bg-brand-100 px-3 py-1 text-sm font-bold text-brand-800">{{ $campaign->progressPercent() }}%</span>
                    </div>

                    <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-stone-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-700" style="width: {{ $campaign->progressPercent() }}%"></div>
                    </div>

                    <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl bg-stone-50 p-3">
                            <dt class="flex items-center gap-1.5 text-xs text-stone-500">
                                @include('partials.icon', ['name' => 'landmark', 'class' => 'h-3.5 w-3.5 text-brand-500'])
                                Target
                            </dt>
                            <dd class="mt-0.5 font-bold text-stone-800">{{ rupiah($campaign->target_amount) }}</dd>
                        </div>
                        <div class="rounded-xl bg-stone-50 p-3">
                            <dt class="flex items-center gap-1.5 text-xs text-stone-500">
                                @include('partials.icon', ['name' => 'users', 'class' => 'h-3.5 w-3.5 text-brand-500'])
                                Donatur
                            </dt>
                            <dd class="mt-0.5 font-bold text-stone-800">{{ $campaign->donorCount() }} orang</dd>
                        </div>
                    </dl>

                    @if ($campaign->ends_at)
                        <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                            Berakhir {{ $campaign->ends_at->translatedFormat('d F Y') }}
                        </p>
                    @endif

                    <a href="{{ route('donations.create', $campaign) }}"
                       class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-brand-700 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                        Tunaikan Sekarang
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
                    </a>

                    {{-- Share --}}
                    <div class="mt-4 flex items-center justify-center gap-2 text-xs text-stone-500">
                        <span class="font-medium">Bagikan:</span>
                        <a href="https://wa.me/?text={{ urlencode($campaign->title.' — '.url()->current()) }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 px-3 py-1.5 font-semibold text-stone-600 transition hover:border-brand-300 hover:text-brand-700">
                            @include('partials.icon', ['name' => 'message-circle', 'class' => 'h-3.5 w-3.5'])
                            WhatsApp
                        </a>
                        <button type="button" data-copy="{{ url()->current() }}"
                                class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 px-3 py-1.5 font-semibold text-stone-600 transition hover:border-brand-300 hover:text-brand-700">
                            @include('partials.icon', ['name' => 'copy', 'class' => 'h-3.5 w-3.5'])
                            <span data-copy-label>Salin Tautan</span>
                        </button>
                    </div>

                    <div class="mt-4 flex items-center justify-center gap-2 text-xs text-stone-500">
                        <svg class="h-4 w-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        Donasi dikonfirmasi langsung oleh admin UWISAF
                    </div>
                </div>
            </aside>
        </div>

        {{-- Mobile sticky donate bar --}}
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-white/95 p-3 backdrop-blur lg:hidden">
            <div class="mx-auto flex max-w-7xl items-center gap-3">
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] text-stone-500">Terkumpul</p>
                    <p class="truncate text-sm font-bold text-brand-700">{{ rupiah($campaign->collected_amount) }} · {{ $campaign->progressPercent() }}%</p>
                </div>
                <a href="{{ route('donations.create', $campaign) }}"
                   class="flex items-center gap-2 rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                    @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
                    Donasi
                </a>
            </div>
        </div>
        {{-- Spacer so sticky bar never covers content --}}
        <div class="h-16 lg:hidden" aria-hidden="true"></div>

        {{-- Related --}}
        @if ($related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-2xl font-bold tracking-tight text-stone-900">Program Terkait</h2>
                <div class="mt-6 grid grid-cols-2 gap-4 gap-y-6 sm:gap-6 lg:grid-cols-3">
                    @foreach ($related as $c)
                        @include('partials.campaign-card', ['campaign' => $c])
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Dummy donation toast host --}}
    @push('scripts')
        <script>
            const tabs = [...document.querySelectorAll('[data-tab-btn]')];
            const panels = [...document.querySelectorAll('[data-tab-panel]')];

            const selectTab = (btn) => {
                tabs.forEach((b) => {
                    const on = b === btn;
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                    b.tabIndex = on ? 0 : -1;
                    b.classList.toggle('bg-white', on);
                    b.classList.toggle('text-brand-800', on);
                    b.classList.toggle('shadow-sm', on);
                    b.classList.toggle('text-stone-500', !on);
                });
                panels.forEach((p) => p.classList.toggle('hidden', p.dataset.tabPanel !== btn.dataset.tabBtn));
            };

            tabs.forEach((btn, i) => {
                btn.addEventListener('click', () => selectTab(btn));
                btn.addEventListener('keydown', (e) => {
                    const dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
                    if (!dir) return;
                    e.preventDefault();
                    const next = tabs[(i + dir + tabs.length) % tabs.length];
                    selectTab(next);
                    next.focus();
                });
            });
        </script>
    @endpush
@endsection
