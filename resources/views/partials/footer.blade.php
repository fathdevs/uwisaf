<footer class="bg-brand-950 text-brand-100">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo UWISAF" width="512" height="512" loading="lazy" class="h-12 w-auto rounded-lg bg-white/5 p-1">
                    <div>
                        <p class="text-lg font-bold text-white">UWISAF</p>
                        <p class="text-xs text-brand-300">Unit Wakaf, Infaq & Shodaqoh</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-brand-200/80">
                    Menghimpun dan menyalurkan wakaf, infaq, dan shodaqoh umat untuk pendidikan, kemanusiaan, dan dakwah, dari Al Furqon Palembang untuk umat.
                </p>
                <p class="mt-4 text-xs leading-relaxed text-brand-300/70">
                    Unit di bawah naungan Yayasan SIT Al Furqon Palembang.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gold-400">Program</h3>
                <ul class="mt-4 space-y-1 text-sm">
                    <li><a href="{{ route('campaigns.show', 'wakaf-lahan-smait-alfurqon') }}" class="inline-block py-1 transition hover:text-white">Wakaf Lahan SMAIT Al Furqon</a></li>
                    <li><a href="{{ route('campaigns.show', 'wakaf-mobil-ambulan-jenazah') }}" class="inline-block py-1 transition hover:text-white">Mobil Ambulan Jenazah</a></li>
                    <li><a href="{{ route('campaigns.show', 'masip-beasiswa-anak-yatim') }}" class="inline-block py-1 transition hover:text-white">Beasiswa Anak Yatim (MASIP)</a></li>
                    <li><a href="{{ route('campaigns.show', 'freedom-palestina') }}" class="inline-block py-1 transition hover:text-white">Freedom Palestina</a></li>
                    <li><a href="{{ route('campaigns.index') }}" class="inline-block py-1 transition hover:text-white">Semua Program →</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gold-400">Rekening Donasi</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ([
                        ['Infaq Shodaqoh UWISAF', 'BSI', '9292818184'],
                        ['Wakaf Infaq Shodaqoh Al Furqon', 'BSI', '9283839289'],
                    ] as [$name, $bank, $number])
                        <li class="rounded-xl bg-white/5 p-3">
                            <div class="flex items-start gap-3">
                                @include('partials.icon', ['name' => 'banknote', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-gold-400'])
                                <div class="min-w-0">
                                    <p class="font-semibold text-white">{{ $name }}</p>
                                    <p class="mt-0.5 font-mono text-brand-200">{{ $bank }} · {{ $number }}</p>
                                </div>
                            </div>
                            <button type="button" data-copy="{{ $number }}"
                                    class="mt-2.5 inline-flex items-center gap-1.5 rounded-full border border-white/20 px-3 py-1.5 text-xs font-semibold text-brand-100 transition hover:bg-white/10">
                                @include('partials.icon', ['name' => 'copy', 'class' => 'h-3.5 w-3.5'])
                                <span data-copy-label>Salin No. Rekening</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gold-400">Hubungi Kami</h3>
                <ul class="mt-4 space-y-1 text-sm">
                    <li><a href="https://wa.me/62882020655622" class="inline-flex items-center gap-2 py-1 transition hover:text-white">@include('partials.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-gold-400'])WhatsApp: +62 882-0206-55622</a></li>
                    <li><a href="https://www.instagram.com/uwisalfurqon" class="inline-flex items-center gap-2 py-1 transition hover:text-white">@include('partials.icon', ['name' => 'instagram', 'class' => 'h-4 w-4 text-gold-400'])Instagram @uwisalfurqon</a></li>
                    <li><a href="https://www.tiktok.com/@uwis_alfurqon" class="inline-flex items-center gap-2 py-1 transition hover:text-white">@include('partials.icon', ['name' => 'music', 'class' => 'h-4 w-4 text-gold-400'])TikTok @uwis_alfurqon</a></li>
                    <li><a href="https://www.youtube.com/@UnitWISAF" class="inline-flex items-center gap-2 py-1 transition hover:text-white">@include('partials.icon', ['name' => 'youtube', 'class' => 'h-4 w-4 text-gold-400'])YouTube UnitWISAF</a></li>
                    <li><a href="https://www.facebook.com/share/1EGZQixqr3/" class="inline-flex items-center gap-2 py-1 transition hover:text-white">@include('partials.icon', ['name' => 'facebook', 'class' => 'h-4 w-4 text-gold-400'])Facebook UWISAF</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-6 text-center text-xs text-brand-300/70">
            <p>© {{ now()->year }} UWISAF, Unit Wakaf, Infaq dan Shodaqoh Al Furqon Palembang. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
