@extends('layouts.app')

@section('title', 'Donasi: '.$campaign->title)

@section('content')
    <section class="bg-brand-950 py-10 text-white">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <nav class="text-xs text-brand-300" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('campaigns.show', $campaign) }}" class="hover:text-white">{{ \Illuminate\Support\Str::limit($campaign->title, 30) }}</a>
                <span class="mx-1.5">/</span>
                <span class="text-white">Donasi</span>
            </nav>
            <div class="mt-4 flex items-center gap-5">
                <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" decoding="async"
                     class="h-20 w-28 shrink-0 rounded-xl object-cover shadow-lg sm:h-24 sm:w-40">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-widest text-gold-400">Formulir Donasi</p>
                    <h1 class="mt-1.5 text-xl font-bold leading-snug tracking-tight sm:text-2xl">{{ $campaign->title }}</h1>
                </div>
            </div>
        </div>
    </section>

    {{-- Step indicator --}}
    <section class="mx-auto max-w-3xl px-4 pt-8 sm:px-6">
        <ol class="flex items-center gap-2" aria-label="Langkah donasi">
            @foreach (['Nominal', 'Data Donatur', 'Pembayaran'] as $i => $label)
                <li data-step-ind="{{ $i + 1 }}" class="flex flex-1 items-center gap-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-stone-200 bg-white text-xs font-bold text-stone-400 transition">
                        {{ $i + 1 }}
                    </span>
                    <span class="hidden text-xs font-semibold text-stone-400 transition sm:block">{{ $label }}</span>
                    @if (! $loop->last)
                        <span class="h-0.5 flex-1 rounded-full bg-stone-200"></span>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <form data-donation-form method="POST" action="{{ route('donations.store', $campaign) }}" novalidate>
            @csrf

            {{-- ===== STEP 1: Nominal ===== --}}
            <fieldset data-wizard-step="1" class="wizard-step is-active rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'wallet', 'class' => 'h-4 w-4 text-brand-600'])
                    Masukkan Nominal Donasi
                </legend>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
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
                        <span class="pl-4 text-lg font-bold text-stone-500" aria-hidden="true">Rp</span>
                        <input data-amount-input id="amount" name="amount" type="text" inputmode="numeric" required
                               value="{{ old('amount', '100.000') }}" placeholder="100.000" aria-describedby="amount-help"
                               class="w-full bg-transparent px-3 py-3.5 text-lg font-bold text-stone-900 outline-none">
                    </div>
                    <p id="amount-help" class="mt-2 text-xs text-stone-500">Minimum donasi Rp 10.000.</p>
                    <p data-amount-preview class="mt-1 text-sm font-semibold text-brand-700">Rp 0</p>
                    <p data-field-error="amount" class="mt-1 hidden text-sm text-danger" role="alert"></p>
                    @error('amount') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" data-wizard-next class="inline-flex items-center gap-2 rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                        Lanjut ke Data Donatur
                        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </button>
                </div>
            </fieldset>

            {{-- ===== STEP 2: Data donatur ===== --}}
            <fieldset data-wizard-step="2" class="wizard-step rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'user', 'class' => 'h-4 w-4 text-brand-600'])
                    Data Donatur
                </legend>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="donor_name" class="text-sm font-medium text-stone-700">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="donor_name" name="donor_name" type="text" required value="{{ old('donor_name') }}"
                               placeholder="Nama Anda / Hamba Allah" autocomplete="name"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        <p data-field-error="donor_name" class="mt-1 hidden text-sm text-danger" role="alert"></p>
                        @error('donor_name') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="donor_email" class="text-sm font-medium text-stone-700">Email <span class="text-xs font-normal text-stone-400">(opsional)</span></label>
                        <input id="donor_email" name="donor_email" type="email" value="{{ old('donor_email') }}"
                               placeholder="untuk kirim bukti donasi" autocomplete="email" inputmode="email"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        <p data-field-error="donor_email" class="mt-1 hidden text-sm text-danger" role="alert"></p>
                        @error('donor_email') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="donor_phone" class="text-sm font-medium text-stone-700">No. WhatsApp <span class="text-xs font-normal text-stone-400">(opsional)</span></label>
                        <input id="donor_phone" name="donor_phone" type="tel" value="{{ old('donor_phone') }}"
                               placeholder="08xx xxxx xxxx" autocomplete="tel" inputmode="tel"
                               class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        @error('donor_phone') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="text-sm font-medium text-stone-700">Doa / Pesan <span class="text-xs font-normal text-stone-400">(opsional)</span></label>
                        <textarea id="message" name="message" rows="3" placeholder="Tuliskan doa terbaik Anda…"
                                  class="mt-1.5 w-full rounded-xl border-2 border-stone-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-3 sm:col-span-2">
                        <input type="hidden" name="is_anonymous" value="0">
                        <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                               class="h-5 w-5 rounded border-stone-300 accent-brand-700">
                        <span class="text-sm text-stone-700">Sembunyikan nama saya (tampil sebagai <em>Hamba Allah</em>)</span>
                    </label>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-wizard-prev class="rounded-full border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-600 transition hover:bg-stone-100">
                        Kembali
                    </button>
                    <button type="button" data-wizard-next class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand-700/25 transition hover:bg-brand-800">
                        Lanjut ke Pembayaran
                        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </button>
                </div>
            </fieldset>

            {{-- ===== STEP 3: Metode pembayaran ===== --}}
            <fieldset data-wizard-step="3" class="wizard-step rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <legend class="flex items-center gap-2 px-2 text-sm font-bold text-stone-800">
                    @include('partials.icon', ['name' => 'wallet', 'class' => 'h-4 w-4 text-brand-600'])
                    Metode Pembayaran
                </legend>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <label class="method-card flex cursor-pointer items-center gap-4 rounded-xl border-2 border-stone-200 p-4 transition hover:border-brand-400">
                        <input type="radio" name="payment_method" value="qris" class="sr-only" {{ (old('payment_method') ?? 'va_bsi') === 'qris' ? 'checked' : '' }}>
                        <img src="{{ asset('images/banks/qris.svg') }}" alt="QRIS" class="h-8 w-14 shrink-0 object-contain">
                        <span>
                            <span class="block text-sm font-bold text-stone-800">QRIS</span>
                            <span class="block text-xs text-stone-500">Scan via e-wallet / m-banking apa saja</span>
                        </span>
                    </label>
                    <label class="method-card flex cursor-pointer items-center gap-4 rounded-xl border-2 border-stone-200 p-4 transition hover:border-brand-400">
                        <input type="radio" name="payment_method" value="va_bsi" data-va class="sr-only" {{ in_array(old('payment_method') ?? 'va_bsi', ['va_bsi','va_bca','va_mandiri','va_bri']) ? 'checked' : '' }}>
                        <span>
                            <span class="block text-sm font-bold text-stone-800">Virtual Account</span>
                            <span class="block text-xs text-stone-500">Transfer otomatis via nomor VA bank</span>
                        </span>
                    </label>
                </div>

                <div data-bank-picker class="mt-3 hidden">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-stone-500">Pilih bank Virtual Account</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach ([
                        'va_bsi' => 'bsi',
                        'va_bca' => 'bca',
                        'va_mandiri' => 'mandiri',
                        'va_bri' => 'bri',
                    ] as $value => $file)
                        <label class="bank-chip flex cursor-pointer items-center justify-center rounded-xl border-2 border-stone-200 px-3 py-2.5 transition hover:border-brand-400">
                            <input type="radio" name="payment_method" value="{{ $value }}" class="sr-only" {{ (old('payment_method') ?? 'va_bsi') === $value ? 'checked' : '' }}>
                            <img src="{{ asset('images/banks/'.$file.'.svg') }}" alt="{{ strtoupper($file) }}" class="h-7 w-auto max-w-[72px] object-contain">
                        </label>
                    @endforeach
                    </div>
                </div>
                <p data-field-error="payment_method" class="mt-1 hidden text-sm text-danger" role="alert"></p>
                @error('payment_method') <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p> @enderror

                {{-- Summary --}}
                <div class="mt-6 rounded-2xl bg-stone-50 p-5">
                    <h3 class="text-sm font-bold text-stone-800">Ringkasan Donasi</h3>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Program</dt><dd class="text-right font-semibold text-stone-800">{{ $campaign->title }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Nominal</dt><dd data-summary-amount class="font-bold text-brand-700">Rp 0</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Nama Donatur</dt><dd data-summary-name class="font-semibold text-stone-800">—</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Metode</dt><dd data-summary-method class="font-semibold text-stone-800">—</dd></div>
                    </dl>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-wizard-prev class="rounded-full border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-600 transition hover:bg-stone-100">
                        Kembali
                    </button>
                    <button type="submit" data-submit-btn
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-gold-500 px-8 py-4 text-sm font-bold text-brand-950 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400 disabled:cursor-not-allowed disabled:opacity-60">
                        <span data-submit-label>Bismillah, Donasi Sekarang</span>
                        <svg data-submit-spinner class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/></svg>
                    </button>
                </div>
            </fieldset>
        </form>

        <p class="mt-6 text-center text-xs text-stone-400">
            Situs demonstrasi — pembayaran disimulasikan dan tidak memproses transaksi nyata.
        </p>
    </section>
@endsection
