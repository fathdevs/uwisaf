@php($percent = $campaign->progressPercent())
<article class="reveal group relative flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
    <a href="{{ route('campaigns.show', $campaign) }}" class="relative block aspect-[16/10] overflow-hidden">
        <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        <span class="absolute left-3 top-3 rounded-full bg-brand-700/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-white backdrop-blur">
            {{ ucfirst($campaign->category) }}
        </span>
    </a>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <h3 class="text-sm font-bold leading-snug text-stone-900 sm:text-base">
            <a href="{{ route('campaigns.show', $campaign) }}" class="transition after:absolute after:inset-0 after:content-[''] group-hover:text-brand-700">{{ $campaign->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-2 text-xs text-stone-500 sm:text-sm">{{ $campaign->excerpt }}</p>

        <div class="mt-4">
            <div class="h-2 overflow-hidden rounded-full bg-stone-100">
                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-700" style="width: {{ $percent }}%"></div>
            </div>
            <div class="mt-2.5 flex items-baseline justify-between text-xs sm:text-sm">
                <div>
                    <span class="text-xs text-stone-500">Terkumpul</span>
                    <p class="font-bold text-brand-700">{{ rupiah($campaign->collected_amount) }}</p>
                </div>
                <span class="text-xs font-semibold text-stone-600">{{ $percent }}%</span>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-stone-100 pt-3 text-xs text-stone-500">
            <span class="flex items-center gap-1.5">
                @include('partials.icon', ['name' => 'users', 'class' => 'h-3.5 w-3.5 text-brand-500'])
                {{ $campaign->donorCount() > 0 ? $campaign->donorCount().' donatur' : 'Jadilah donatur pertama' }}
            </span>
            @if ($campaign->ends_at)
                <span class="flex items-center gap-1.5">
                    @include('partials.icon', ['name' => 'calendar', 'class' => 'h-3.5 w-3.5 text-brand-500'])
                    Berakhir {{ $campaign->ends_at->translatedFormat('M Y') }}
                </span>
            @else
                <span class="flex items-center gap-1.5">
                    @include('partials.icon', ['name' => 'infinity', 'class' => 'h-3.5 w-3.5 text-brand-500'])
                    Program berkelanjutan
                </span>
            @endif
        </div>
    </div>
</article>
