@extends('layouts.app')

@section('title', 'Pembayaran: '.$donation->reference)

@section('content')
    @php
        $method = $donation->payment_method === 'bsi_va' ? 'va_bsi' : $donation->payment_method;
        $banks = [
            'va_bsi' => ['BSI', '9292', 'bg-emerald-700'],
            'va_bca' => ['BCA', '8808', 'bg-[#0b5aa6]'],
            'va_mandiri' => ['Mandiri', '89508', 'bg-[#1a5ca8]'],
            'va_bri' => ['BRI', '8877', 'bg-[#00529c]'],
        ];
        $isQris = $method === 'qris';
        $bank = $banks[$method] ?? $banks['va_bsi'];
        $vaNumber = $bank[1].str_pad((string) $donation->id, 8, '0', STR_PAD_LEFT);
    @endphp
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
                        @if ($isQris)
                            <span class="flex h-6 items-center rounded bg-[#e31e24] px-1.5 text-[10px] font-black text-white">QRIS</span>
                            Bayar via QRIS
                        @else
                            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $bank[2] }} text-[10px] font-bold text-white">{{ strtoupper(substr($bank[0], 0, 3)) }}</span>
                            Virtual Account {{ $bank[0] }}
                        @endif
                    </h2>
                    <span class="rounded-full bg-stone-100 px-2.5 py-1 text-[11px] font-semibold text-stone-500">No. Ref: {{ $donation->reference }}</span>
                </div>

                @if ($isQris)
                    <div class="mt-4 rounded-2xl border-2 border-dashed border-brand-200 bg-brand-50/50 p-6 text-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&amp;data={{ urlencode('UWISAF DEMO '.$donation->reference.' '.rupiah($donation->amount)) }}"
                             alt="Kode QRIS {{ $donation->reference }}" width="220" height="220" loading="lazy"
                             class="mx-auto rounded-xl bg-white p-3 shadow-sm">
                        <p class="mt-3 text-sm text-stone-500">Scan kode QR di atas dengan e-wallet / m-banking apa saja</p>
                        <p class="mt-1 text-xs text-stone-400">Simulasi demo — QR tidak terhubung gateway nyata</p>
                    </div>

                    <ol class="mt-6 space-y-2.5 text-sm text-stone-600">
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">1.</span> Buka aplikasi e-wallet / m-banking Anda, pilih menu <strong>Scan QRIS</strong>.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">2.</span> Arahkan kamera ke kode QR di atas.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">3.</span> Pastikan nominal <strong>{{ rupiah($donation->amount) }}</strong> lalu konfirmasi pembayaran.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">4.</span> Setelah membayar, klik tombol di bawah untuk konfirmasi.</li>
                    </ol>
                @else
                    <div class="mt-4 rounded-2xl border-2 border-dashed border-brand-200 bg-brand-50/50 p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-widest text-stone-500">Nomor Virtual Account {{ $bank[0] }}</p>
                        <p class="mt-2 font-mono text-3xl font-bold tracking-wider text-brand-900">{{ $vaNumber }}</p>
                        <p class="mt-1 text-sm text-stone-500">a.n. UWISAF Infaq Shodaqoh</p>

                        <button type="button" data-copy="{{ $vaNumber }}"
                                class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                            @include('partials.icon', ['name' => 'copy', 'class' => 'h-4 w-4'])
                            <span data-copy-label>Salin Nomor VA</span>
                        </button>
                    </div>

                    <ol class="mt-6 space-y-2.5 text-sm text-stone-600">
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">1.</span> Buka m-banking {{ $bank[0] }} (atau ATM/branch), pilih menu <strong>Transfer → Virtual Account</strong>.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">2.</span> Masukkan nomor VA di atas, pastikan nama tertera <strong>UWISAF</strong>.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">3.</span> Transfer sesuai nominal <strong>{{ rupiah($donation->amount) }}</strong> (nominal harus sama persis).</li>
                        <li class="flex gap-2.5"><span class="font-bold text-brand-700">4.</span> Setelah membayar, klik tombol di bawah untuk konfirmasi.</li>
                    </ol>
                @endif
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
