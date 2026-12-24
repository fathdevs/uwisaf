@extends('layouts.app')

@section('title', 'Program')

@section('content')
    <section class="bg-brand-950 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-gold-400">
                @include('partials.icon', ['name' => 'layout-grid', 'class' => 'h-4 w-4'])
                Program UWISAF
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Pilih Ladang Kebaikan Anda</h1>
            <p class="mt-3 max-w-2xl text-brand-100/90">Wakaf, infaq, dan shodaqoh untuk pendidikan, kemanusiaan, dakwah, dan pemberdayaan ekonomi umat.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        {{-- Search / filter / sort --}}
        <form method="GET" action="{{ route('campaigns.index') }}" class="reveal flex flex-col gap-3 lg:flex-row lg:items-center" role="search">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
                </svg>
                <label for="q" class="sr-only">Cari program</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari program donasi…"
                       class="w-full rounded-full border border-stone-200 bg-white py-3 pl-11 pr-4 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
            </div>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori">
                <a href="{{ route('campaigns.index', array_filter(['q' => request('q'), 'urutkan' => request('urutkan')])) }}"
                   class="rounded-full border px-4 py-2.5 text-sm font-semibold transition {{ ! request('kategori') ? 'border-brand-600 bg-brand-50 text-brand-800' : 'border-stone-200 bg-white text-stone-600 hover:border-brand-300' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('campaigns.index', array_filter(['q' => request('q'), 'kategori' => $cat, 'urutkan' => request('urutkan')])) }}"
                       class="rounded-full border px-4 py-2.5 text-sm font-semibold capitalize transition {{ request('kategori') === $cat ? 'border-brand-600 bg-brand-50 text-brand-800' : 'border-stone-200 bg-white text-stone-600 hover:border-brand-300' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <label for="urutkan" class="sr-only">Urutkan</label>
            <select id="urutkan" name="urutkan"
                    class="rounded-full border border-stone-200 bg-white px-4 py-3 text-sm font-medium text-stone-700 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                @foreach (['' => 'Terbaru', 'progres' => 'Progres Tertinggi', 'segera' => 'Segera Berakhir'] as $value => $label)
                    <option value="{{ $value }}" {{ request('urutkan') === $value || ($value === '' && ! request('urutkan')) ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <noscript>
                <button type="submit" class="rounded-full bg-brand-700 px-5 py-3 text-sm font-semibold text-white">Terapkan</button>
            </noscript>
        </form>

        <p class="mt-4 text-sm text-stone-500">
            {{ $campaigns->total() }} program ditemukan
            @if (request('q')) · pencarian “{{ request('q') }}” @endif
        </p>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($campaigns as $campaign)
                @include('partials.campaign-card', ['campaign' => $campaign])
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-12 text-center">
                    @include('partials.icon', ['name' => 'layout-grid', 'class' => 'mx-auto h-10 w-10 text-stone-300'])
                    <p class="mt-3 font-semibold text-stone-700">Tidak ada program yang cocok</p>
                    <p class="mt-1 text-sm text-stone-500">Coba ubah kata kunci pencarian atau filter kategori Anda.</p>
                    <a href="{{ route('campaigns.index') }}" class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-brand-200 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                        Reset Pencarian
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-10">{{ $campaigns->links() }}</div>
    </section>

    @push('scripts')
        <script>
            // Auto-submit sort on change (search & filters are links)
            document.getElementById('urutkan')?.addEventListener('change', (e) => e.target.closest('form').submit());
        </script>
    @endpush
@endsection
