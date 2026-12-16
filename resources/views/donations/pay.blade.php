@extends('layouts.app')

@section('title', 'Pembayaran: '.$donation->reference)

@section('content')
    <section class="bg-brand-950 py-12 text-white">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <p class="text-xs font-bold uppercase tracking-widest text-gold-400">Langkah 2 dari 3 · Pembayaran</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Selesaikan Donasi Anda</h1>
        </div>
    </section>

    <section class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-xl shadow-stone-900/5 sm:p-8">
            <div class="flex items-center justify-between rounded-xl bg-brand-50 p-4">
                <div>
                    <p class="text-xs text-stone-500">Total Donasi</p>
                    <p class="text-2xl font-extrabold text-brand-800">{{ rupiah($donation->amount) }}</p>
                </div>
                <div class="text-right">
                    <p class="flex items-center justify-end gap-1.5 text-xs text-stone-500">
                        @include('partials.icon', ['name' => 'clock', 'class' => 'h-3.5 w-3.5'])
                        Bayar dalam
                    </p>
                    <p data-countdown data-deadline="{{ $donation->created_at->addHours(24)->toIso8601String() }}" class="font-mono text-xl font-bold text-gold-600">24:00:00</p>
                </div>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-stone-800">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-[10px] font-bold text-white">VA</span>
                        Virtual Account BSI
                    </h2>
                    <span class="rounded-full bg-stone-100 px-2.5 py-1 text-[11px] font-semibold text-stone-500">No. Ref: {{ $donation->reference }}</span>
                </div>

                <div class="mt-4 rounded-2xl border-2 border-dashed border-brand-200 bg-brand-50/50 p-6 text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Nomor Virtual Account</p>
                    <p class="mt-2 font-mono text-3xl font-bold tracking-wider text-brand-900">9292{{ str_pad((string) $donation->id, 8, '0', STR_PAD_LEFT) }}</p>
                    <p class="mt-1 text-sm text-stone-500">a.n. UWISAF Infaq Shodaqoh</p>

                    <button type="button" data-copy="9292{{ str_pad((string) $donation->id, 8, '0', STR_PAD_LEFT) }}"
                            class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/></svg>
                        <span data-copy-label>Salin Nomor VA</span>
                    </button>
                </div>

                <ol class="mt-6 space-y-2.5 text-sm text-stone-600">
                    <li class="flex gap-2.5"><span class="font-bold text-brand-700">1.</span> Buka m-banking BSI (atau ATM/branch), pilih menu <strong>Transfer → Virtual Account</strong>.</li>
                    <li class="flex gap-2.5"><span class="font-bold text-brand-700">2.</span> Masukkan nomor VA di atas, pastikan nama tertera <strong>UWISAF</strong>.</li>
                    <li class="flex gap-2.5"><span class="font-bold text-brand-700">3.</span> Transfer sesuai nominal <strong>{{ rupiah($donation->amount) }}</strong> (nominal harus sama persis).</li>
                    <li class="flex gap-2.5"><span class="font-bold text-brand-700">4.</span> Setelah membayar, klik tombol di bawah untuk konfirmasi.</li>
                </ol>
            </div>

            <form method="POST" action="{{ route('donations.settle', $donation->reference) }}" class="mt-8">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-gold-500 px-6 py-4 text-sm font-bold text-brand-950 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400">
                    @include('partials.icon', ['name' => 'check-circle', 'class' => 'h-4 w-4'])
                    Saya Sudah Membayar
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-stone-500">
                Demo: pembayaran disimulasikan langsung. Pada versi produksi, status diperbarui otomatis via webhook payment gateway.
            </p>
        </div>
    </section>
@endsection
