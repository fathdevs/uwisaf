<div data-chatbot class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <div data-chatbot-panel class="hidden w-[calc(100vw-2.5rem)] max-w-sm overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl shadow-stone-900/20">
        <div class="flex items-center gap-3 bg-brand-950 px-5 py-4 text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-700">
                @include('partials.icon', ['name' => 'message-circle', 'class' => 'h-5 w-5'])
            </span>
            <div class="flex-1">
                <p class="text-sm font-bold">Admin UWISAF</p>
                <p class="text-[11px] text-brand-300">Biasanya membalas dalam beberapa menit</p>
            </div>
        </div>

        <div data-chatbot-messages class="flex h-72 flex-col gap-2.5 overflow-y-auto bg-stone-50 px-4 py-4"></div>

        <form data-chatbot-form class="flex items-center gap-2 border-t border-stone-200 bg-white p-3">
            <input data-chatbot-input type="text" required maxlength="60" placeholder="Tulis di sini..."
                   class="flex-1 rounded-full border border-stone-200 px-4 py-2.5 text-sm outline-none focus:border-brand-500">
            <button type="submit" aria-label="Kirim"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-700 text-white transition hover:bg-brand-800">
                @include('partials.icon', ['name' => 'send', 'class' => 'h-4 w-4'])
            </button>
        </form>
    </div>

    <button data-chatbot-toggle aria-expanded="false" aria-label="Chat dengan admin"
            class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-700 text-white shadow-xl shadow-brand-900/30 transition hover:bg-brand-800">
        <span data-chatbot-icon-open>@include('partials.icon', ['name' => 'message-circle', 'class' => 'h-6 w-6'])</span>
        <span data-chatbot-icon-close class="hidden">@include('partials.icon', ['name' => 'x', 'class' => 'h-6 w-6'])</span>
    </button>
</div>
