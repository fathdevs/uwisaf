@extends('layouts.app')

@section('title', 'Donasi: '.$campaign->title)

@section('content')
    <section class="bg-brand-950 py-12 text-white">
        <div class="mx-auto flex max-w-3xl items-center gap-5 px-4 sm:px-6">
            <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" decoding="async"
                 class="h-24 w-32 shrink-0 rounded-xl object-cover shadow-lg sm:h-28 sm:w-44">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-gold-400">Langkah 1 dari 3 · Nominal & Data Donatur</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ $campaign->title }}</h1>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <form data-donation-form method="POST" action="{{ route('donations.store', $campaign) }}" class="space-y-8">
            @csrf

            {{-- Nominal --}}
            <fieldset class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'wallet', 'class' => 'h-4 w-4 text-brand-600'])
                    1. Masukkan Nominal Donasi
                </legend>

                <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ([50000, 100000, 250000, 500000, 1000000, 2500000, 5000000] as $preset)
                        <label class="amount-chip flex cursor-pointer items-center justify-center rounded-xl border-2 border-stone-200 px-3 py-3 text-sm font-semibold text-stone-700 transition hover:border-brand-400">
                            <input type="radio" name="preset" value="{{ $preset }}" class="sr-only" {{ (old('preset') ?? '100000') == $preset ? 'checked' : '' }}>
                            {{ rupiah($preset) }}
                        </label>
                    @endforeach
                </div>

                <div class="mt-4">
                    <label for="amount" class="text-sm font-medium text-stone-700">Atau tulis nominal sendiri</label>
                    <div class="mt-1.5 flex items-center overflow-hidden rounded-xl border-2 border-stone-200 focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-600/20">
                        <span class="pl-4 text-lg font-bold text-stone-500">Rp</span>
                        <input data-amount-input id="amount" name="amount" type="text" inputmode="numeric" required
                               value="{{ old('amount', '100.000') }}" placeholder="100.000"
                               class="w-full bg-transparent px-3 py-3.5 text-lg font-bold text-stone-900 outline-none">
                    </div>
                    <p data-amount-preview class="mt-2 text-sm font-semibold text-brand-700">Rp 0</p>
                    @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            {{-- Data donatur --}}
            <fieldset class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'user', 'class' => 'h-4 w-4 text-brand-600'])
                    2. Data Donatur
                </legend>

                <div class="mt-2 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="donor_name" class="text-sm font-medium text-stone-700">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input id="donor_name" name="donor_name" type="text" required value="{{ old('donor_name', 'Hamba Allah') }}"
                               placeholder="Nama Anda / Hamba Allah"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        @error('donor_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="donor_email" class="text-sm font-medium text-stone-700">Email</label>
                        <input id="donor_email" name="donor_email" type="email" value="{{ old('donor_email', 'donatur.demo@uwisaf.webw.web.id') }}"
                               placeholder="untuk kirim bukti donasi"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        @error('donor_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="donor_phone" class="text-sm font-medium text-stone-700">No. WhatsApp</label>
                        <input id="donor_phone" name="donor_phone" type="tel" value="{{ old('donor_phone', '081234567890') }}"
                               placeholder="08xx xxxx xxxx"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        @error('donor_phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="text-sm font-medium text-stone-700">Doa / Pesan (opsional)</label>
                        <textarea id="message" name="message" rows="3" placeholder="Tuliskan doa terbaik Anda…"
                                  class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-3 sm:col-span-2">
                        <input type="hidden" name="is_anonymous" value="0">
                        <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                               class="h-5 w-5 rounded border-stone-300 text-brand-600 focus:ring-brand-600">
                        <span class="text-sm text-stone-700">Sembunyikan nama saya (tampil sebagai <em>Hamba Allah</em>)</span>
                    </label>
                </div>
            </fieldset>

            {{-- Metode pembayaran --}}
            <fieldset class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'wallet', 'class' => 'h-4 w-4 text-brand-600'])
                    3. Metode Pembayaran
                </legend>

                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    <label class="method-card flex cursor-pointer items-center gap-4 rounded-xl border-2 border-stone-200 p-4 transition hover:border-brand-400">
                        <input type="radio" name="payment_method" value="qris" class="sr-only" {{ (old('payment_method') ?? 'va_bsi') === 'qris' ? 'checked' : '' }}>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#e31e24] text-[11px] font-black tracking-tight text-white">QRIS</span>
                        <span>
                            <span class="block text-sm font-bold text-stone-800">QRIS</span>
                            <span class="block text-xs text-stone-500">Scan via e-wallet / m-banking apa saja</span>
                        </span>
                    </label>
                    <label class="method-card flex cursor-pointer items-center gap-4 rounded-xl border-2 border-stone-200 p-4 transition hover:border-brand-400">
                        <input type="radio" name="payment_method" value="va_bsi" data-va class="sr-only" {{ in_array(old('payment_method') ?? 'va_bsi', ['va_bsi','va_bca','va_mandiri','va_bri']) ? 'checked' : '' }}>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-emerald-700 text-sm font-black text-white">BSI</span>
                        <span>
                            <span class="block text-sm font-bold text-stone-800">Virtual Account</span>
                            <span class="block text-xs text-stone-500">Transfer otomatis via nomor VA bank</span>
                        </span>
                    </label>
                </div>

                <div data-bank-picker class="mt-3 hidden">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach ([
                        'va_bsi' => ['BSI', 'bg-emerald-700'],
                        'va_bca' => ['BCA', 'bg-[#0b5aa6]'],
                        'va_mandiri' => ['Mandiri', 'bg-[#1a5ca8]'],
                        'va_bri' => ['BRI', 'bg-[#00529c]'],
                    ] as $value => [$bank, $color])
                        <label class="bank-chip flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-stone-200 px-3 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-brand-400">
                            <input type="radio" name="payment_method" value="{{ $value }}" class="sr-only" {{ (old('payment_method') ?? 'va_bsi') === $value ? 'checked' : '' }}>
                            <span class="flex h-6 items-center rounded px-1.5 text-[10px] font-black text-white {{ $color }}">{{ $bank }}</span>
                        </label>
                    @endforeach
                    </div>
                </div>
                @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </fieldset>

            <div class="flex flex-col gap-3 sm:flex-row-reverse">
                <button type="submit"
                        class="flex flex-1 items-center justify-center gap-2 rounded-full bg-brand-700 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                    Lanjut ke Pembayaran
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </button>
                <a href="{{ route('campaigns.show', $campaign) }}"
                   class="rounded-full border border-stone-300 px-6 py-4 text-center text-sm font-semibold text-stone-600 transition hover:bg-stone-100">
                    Kembali
                </a>
            </div>
        </form>
    </section>
@endsection
