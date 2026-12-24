@extends('layouts.app')

@section('title', 'Donasi Diterima')

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
        <div class="rounded-2xl border border-stone-200 bg-white p-8 text-center shadow-xl shadow-stone-900/5 sm:p-12">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-brand-100">
                <svg class="h-10 w-10 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </div>

            <h1 class="mt-6 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                {{ $donation->status === 'paid' ? 'Jazakallahu Khairan!' : 'Menunggu Pembayaran' }}
            </h1>
            <p class="mt-3 text-stone-500">
                @if ($donation->status === 'paid')
                    Donasi Anda sebesar <strong class="text-brand-700">{{ rupiah($donation->amount) }}</strong> untuk program
                    <a href="{{ route('campaigns.show', $donation->campaign) }}" class="font-semibold text-brand-700 hover:underline">{{ $donation->campaign->title }}</a>
                    telah kami terima. Semoga Allah menjadikannya amal jariyah yang mengalir.
                @else
                    Donasi Anda masih menunggu pembayaran.
                    <a href="{{ route('donations.pay', $donation->reference) }}" class="font-semibold text-brand-700 hover:underline">Selesaikan pembayaran →</a>
                @endif
            </p>

            <dl class="mt-8 space-y-3 rounded-2xl bg-stone-50 p-6 text-left text-sm">
                <div class="flex justify-between"><dt class="text-stone-500">No. Referensi</dt><dd class="font-mono font-bold text-stone-800">{{ $donation->reference }}</dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Nama Donatur</dt><dd class="font-semibold text-stone-800">{{ $donation->displayName() }}</dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Nominal</dt><dd class="font-bold text-brand-700">{{ rupiah($donation->amount) }}</dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Metode</dt><dd class="font-semibold text-stone-800">{{ ($donation->payment_method === 'bsi_va' ? 'va_bsi' : $donation->payment_method) === 'qris' ? 'QRIS' : 'Virtual Account '.(['va_bsi' => 'BSI', 'va_bca' => 'BCA', 'va_mandiri' => 'Mandiri', 'va_bri' => 'BRI'][$donation->payment_method === 'bsi_va' ? 'va_bsi' : $donation->payment_method] ?? 'BSI') }}</dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Status</dt>
                    <dd>
                        @if ($donation->status === 'paid')
                            <span class="rounded-full bg-brand-100 px-3 py-1 text-xs font-bold text-success">✓ Terkonfirmasi</span>
                        @else
                            <span class="rounded-full bg-stone-200 px-3 py-1 text-xs font-bold text-warning">⏳ Menunggu Pembayaran</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('campaigns.index') }}" class="flex flex-1 items-center justify-center gap-2 rounded-full bg-brand-700 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-brand-800">
                    @include('partials.icon', ['name' => 'heart', 'class' => 'h-4 w-4'])
                    Donasi Program Lain
                </a>
                <a href="{{ route('home') }}" class="flex-1 rounded-full border border-stone-300 px-6 py-3.5 text-sm font-semibold text-stone-600 transition hover:bg-stone-100">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
