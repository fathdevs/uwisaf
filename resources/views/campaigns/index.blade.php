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

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($campaigns as $campaign)
                @include('partials.campaign-card', ['campaign' => $campaign])
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center text-sm text-stone-500">Belum ada program. Silakan kembali lagi nanti.</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $campaigns->links() }}</div>
    </section>
@endsection
