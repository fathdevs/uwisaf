// UWISAF front-end interactions

// ---- Hero slider (Gates-style rotating headlines) ----
function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const slides = [...hero.querySelectorAll('[data-slide]')];
    const dots = [...hero.querySelectorAll('[data-slide-dot]')];
    const fills = [...hero.querySelectorAll('.hero-progress-fill')];
    const pauseBtn = hero.querySelector('[data-hero-pause]');
    const interval = Number(hero.dataset.interval || 7000);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0;
    let timer = null;
    let paused = false;

    const activate = (i) => {
        index = (i + slides.length) % slides.length;
        slides.forEach((s, n) => s.classList.toggle('is-active', n === index));
        fills.forEach((f, n) => f.classList.toggle('is-active', n === index));
    };

    // hide per-slide loader once its image has loaded (covers cached + late loads)
    slides.forEach((slide) => {
        const img = slide.querySelector('img');
        const loader = slide.querySelector('[data-slide-loader]');
        if (!img || !loader) return;
        const done = () => loader.classList.add('hidden');
        if (img.complete && img.naturalWidth > 0) done();
        else {
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
        }
    });

    const play = () => {
        clearInterval(timer);
        if (paused || reduced) return;
        timer = setInterval(() => activate(index + 1), interval);
    };

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            activate(i);
            play();
        });
    });

    if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
            paused = !paused;
            pauseBtn.setAttribute('aria-pressed', String(paused));
            pauseBtn.setAttribute('aria-label', paused ? 'Putar rotasi slide' : 'Jeda rotasi slide');
            pauseBtn.querySelector('[data-icon-pause]').classList.toggle('hidden', paused);
            pauseBtn.querySelector('[data-icon-play]').classList.toggle('hidden', !paused);
            hero.classList.toggle('hero-paused', paused);
            if (paused) clearInterval(timer);
            else play();
        });
    }

    hero.addEventListener('mouseenter', () => clearInterval(timer));
    hero.addEventListener('mouseleave', play);

    activate(0);
    play();
}

// ---- Reveal on scroll ----
function initReveal() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    els.forEach((el) => io.observe(el));
}

// ---- Animated counters ----
function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            io.unobserve(entry.target);

            const el = entry.target;
            const target = Number(el.dataset.count);
            const prefix = el.dataset.prefix ?? '';
            const suffix = el.dataset.suffix ?? '';

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                el.textContent = prefix + new Intl.NumberFormat('id-ID').format(target) + suffix;
                return;
            }

            const duration = 1600;
            const start = performance.now();

            const tick = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = prefix + new Intl.NumberFormat('id-ID').format(Math.round(target * eased)) + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
    }, { threshold: 0.4 });

    counters.forEach((el) => io.observe(el));
}

// ---- Copy to clipboard ----
function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.dataset.copy;
            try {
                await navigator.clipboard.writeText(text);
            } catch {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            const label = btn.querySelector('[data-copy-label]');
            const original = label?.textContent;
            if (label) {
                label.textContent = 'Tersalin!';
                btn.classList.add('!bg-brand-600', '!text-white');
                setTimeout(() => {
                    label.textContent = original;
                    btn.classList.remove('!bg-brand-600', '!text-white');
                }, 1800);
            }
        });
    });
}

// ---- Donation amount presets ----
function initAmountPresets() {
    const form = document.querySelector('[data-donation-form]');
    if (!form) return;

    const chips = form.querySelectorAll('.amount-chip input');
    const custom = form.querySelector('[data-amount-input]');

    const syncChips = () => {
        chips.forEach((c) => {
            const label = c.closest('label');
            label.classList.toggle('border-brand-600', c.checked);
            label.classList.toggle('bg-brand-50', c.checked);
            label.classList.toggle('text-brand-800', c.checked);
        });
    };

    chips.forEach((chip) => {
        chip.addEventListener('change', () => {
            if (chip.checked) {
                custom.value = chip.value;
                custom.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });

    custom?.addEventListener('input', () => {
        const digits = custom.value.replace(/\D/g, '');
        if (custom.value !== digits) custom.value = digits; // titik/koma langsung dibuang
        chips.forEach((c) => { c.checked = Number(c.value) === Number(digits); });
        syncChips();
    });

    // Live formatted preview
    const preview = form.querySelector('[data-amount-preview]');
    custom?.addEventListener('input', () => {
        const digits = custom.value.replace(/\D/g, '');
        if (preview) preview.textContent = digits ? 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(digits)) : 'Rp 0';
    });

    // Sync chips + preview with pre-filled amount
    if (custom?.value) custom.dispatchEvent(new Event('input', { bubbles: true }));
}

// ---- Payment method toggle ----
function initPaymentMethods() {
    const form = document.querySelector('[data-donation-form]');
    if (!form) return;
    const radios = form.querySelectorAll('input[name="payment_method"]');
    if (!radios.length) return;
    const picker = form.querySelector('[data-bank-picker]');

    const sync = () => {
        const checked = form.querySelector('input[name="payment_method"]:checked');
        if (!checked) return;
        if (picker) picker.classList.toggle('hidden', !checked.value.startsWith('va_'));
        radios.forEach((r) => {
            // Kartu VA (data-va) tetap terlihat terpilih saat bank chip aktif
            const isSelected = r.checked || (r.hasAttribute('data-va') && checked.value.startsWith('va_'));
            const label = r.closest('label');
            label.classList.toggle('border-brand-600', isSelected);
            label.classList.toggle('bg-brand-50', isSelected);
            label.classList.toggle('ring-2', isSelected);
            label.classList.toggle('ring-brand-600/25', isSelected);
        });
    };

    radios.forEach((r) => r.addEventListener('change', sync));
    sync();
}

// ---- Payment countdown ----
function initCountdown() {
    const el = document.querySelector('[data-countdown]');
    if (!el) return;

    const deadline = new Date(el.dataset.deadline).getTime();
    const render = () => {
        const diff = deadline - Date.now();
        if (diff <= 0) {
            el.textContent = '00:00:00';
            return;
        }
        const h = String(Math.floor(diff / 3600000)).padStart(2, '0');
        const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
        const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
        requestAnimationFrame(() => setTimeout(render, 1000 - (Date.now() % 1000)));
    };
    render();
}

// ---- WhatsApp chatbot ----
function initChatbot() {
    const root = document.querySelector('[data-chatbot]');
    if (!root) return;
    const toggle = root.querySelector('[data-chatbot-toggle]');
    const panel = root.querySelector('[data-chatbot-panel]');
    const messages = root.querySelector('[data-chatbot-messages]');
    const form = root.querySelector('[data-chatbot-form]');
    const input = root.querySelector('[data-chatbot-input]');
    const iconOpen = root.querySelector('[data-chatbot-icon-open]');
    const iconClose = root.querySelector('[data-chatbot-icon-close]');
    const waNumber = '62882020655622';

    let step = 'name';
    let name = '';
    let origin = '';

    const addMsg = (text, who) => {
        const el = document.createElement('div');
        el.className = who === 'bot'
            ? 'max-w-[85%] rounded-2xl rounded-bl-md bg-white px-4 py-2.5 text-sm leading-relaxed text-stone-700 shadow-sm'
            : 'ml-auto max-w-[85%] rounded-2xl rounded-br-md bg-brand-700 px-4 py-2.5 text-sm leading-relaxed text-white';
        el.textContent = text;
        messages.appendChild(el);
        messages.scrollTop = messages.scrollHeight;
    };

    const finish = () => {
        const text = encodeURIComponent(`Assalamualaikum, saya ${name} dari ${origin}. Saya ingin bertanya tentang program donasi UWISAF.`);
        addMsg(`Terima kasih, ${name}! Klik tombol di bawah untuk melanjutkan percakapan ke WhatsApp admin UWISAF.`, 'bot');
        const btn = document.createElement('a');
        btn.href = `https://wa.me/${waNumber}?text=${text}`;
        btn.target = '_blank';
        btn.rel = 'noopener';
        btn.className = 'ml-auto flex items-center gap-2 rounded-full bg-[#25d366] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-105';
        btn.textContent = 'Chat WhatsApp Admin';
        messages.appendChild(btn);
        messages.scrollTop = messages.scrollHeight;
        form.classList.add('hidden');
    };

    toggle.addEventListener('click', () => {
        const open = panel.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
        iconOpen.classList.toggle('hidden', open);
        iconClose.classList.toggle('hidden', !open);
        if (open && !messages.childElementCount) {
            addMsg('Assalamualaikum! Selamat datang di UWISAF. Boleh tahu nama Anda?', 'bot');
            input.focus();
        }
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const value = input.value.trim();
        if (!value) return;
        addMsg(value, 'user');
        input.value = '';
        if (step === 'name') {
            name = value;
            step = 'origin';
            setTimeout(() => addMsg(`Hai, ${name}! Anda dari mana? (kota / instansi)`, 'bot'), 400);
        } else if (step === 'origin') {
            origin = value;
            setTimeout(finish, 400);
        }
    });
}

// ---- Dummy donation toast ----
function initDonationToasts() {
    const host = document.querySelector('[data-donation-toast]');
    if (!host) return;
    const people = [
        ['Andi Saputra', 25000, 'Wakaf Mobil Ambulan Jenazah'],
        ['Budi Hartono', 50000, 'MASIP: Beasiswa Anak Yatim & Dhuafa'],
        ['Rina Oktaviani', 100000, 'Wakaf Mushaf Al-Qur\'an'],
        ['Joko Prasetyo', 150000, 'Freedom Palestina'],
        ['Maya Anggraini', 25000, 'KISAH: Kencleng Infaq & Shodaqoh Amalan Harian'],
        ['Doni Kusuma', 200000, 'Wakaf Pembebasan Lahan SMAIT Al Furqon'],
        ['Lina Sari', 75000, 'Wakaf Fasilitas Masjid'],
        ['Rudi Hidayat', 300000, 'Totalitas Benahi: Tanggap Bencana Alam'],
    ];
    const fmt = new Intl.NumberFormat('id-ID');
    let last = -1;

    const show = () => {
        let i;
        do { i = Math.floor(Math.random() * people.length); } while (i === last);
        last = i;
        const [name, amount, program] = people[i];
        const el = document.createElement('div');
        el.className = 'pointer-events-none flex items-center gap-3 rounded-2xl border border-stone-200 bg-white px-4 py-3 shadow-xl shadow-stone-900/10 opacity-0 translate-y-2 transition-all duration-300';
        el.innerHTML = `<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">${name.charAt(0)}</span>`
            + `<div class="min-w-0"><p class="text-sm text-stone-600"><span class="font-semibold text-stone-800">${name}</span> sudah berdonasi <span class="font-bold text-brand-700">Rp ${fmt.format(amount)}</span></p>`
            + `<p class="truncate text-[11px] font-semibold text-gold-600">${program}</p></div>`;
        host.appendChild(el);
        requestAnimationFrame(() => el.classList.remove('opacity-0', 'translate-y-2'));
        setTimeout(() => {
            el.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => el.remove(), 300);
        }, 5000);
    };

    const schedule = () => {
        const delays = [10, 30, 25, 15, 45];
        setTimeout(() => { show(); schedule(); }, delays[Math.floor(Math.random() * delays.length)] * 1000);
    };

    setTimeout(show, 3000);
    schedule();
}

// ---- Mobile nav ----
function initMobileNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(open));
    });
}

// ---- Donation wizard (3 langkah) ----
function initDonationWizard() {
    const form = document.querySelector('[data-donation-form]');
    if (!form || !form.querySelector('[data-wizard-step]')) return;

    const steps = [...form.querySelectorAll('[data-wizard-step]')];
    const indicators = [...document.querySelectorAll('[data-step-ind]')];
    const amountInput = form.querySelector('[data-amount-input]');
    const nameInput = form.querySelector('#donor_name');
    const emailInput = form.querySelector('#donor_email');
    const anonInput = form.querySelector('input[name="is_anonymous"][value="1"]');
    const submitBtn = form.querySelector('[data-submit-btn]');
    const submitLabel = form.querySelector('[data-submit-label]');
    const submitSpinner = form.querySelector('[data-submit-spinner]');
    let current = 1;

    const fmt = new Intl.NumberFormat('id-ID');

    const setError = (field, msg) => {
        const el = form.querySelector(`[data-field-error="${field}"]`);
        if (!el) return;
        el.textContent = msg;
        el.classList.toggle('hidden', !msg);
    };

    const clearErrors = () => ['amount', 'donor_name', 'donor_email', 'payment_method'].forEach((f) => setError(f, ''));

    const amountDigits = () => Number((amountInput?.value || '').replace(/\D/g, ''));

    const validateStep = (step) => {
        if (step === 1) {
            if (!amountDigits() || amountDigits() < 10000) {
                setError('amount', 'Nominal donasi minimum Rp 10.000.');
                amountInput?.focus();
                return false;
            }
        }
        if (step === 2) {
            if (!nameInput.value.trim()) {
                setError('donor_name', 'Nama donatur wajib diisi.');
                nameInput.focus();
                return false;
            }
            if (emailInput.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
                setError('donor_email', 'Format email tidak valid.');
                emailInput.focus();
                return false;
            }
        }
        if (step === 3 && !form.querySelector('input[name="payment_method"]:checked')) {
            setError('payment_method', 'Pilih metode pembayaran terlebih dahulu.');
            return false;
        }
        return true;
    };

    const syncSummary = () => {
        const amount = form.querySelector('[data-summary-amount]');
        const name = form.querySelector('[data-summary-name]');
        const method = form.querySelector('[data-summary-method]');
        const checked = form.querySelector('input[name="payment_method"]:checked');

        if (amount) amount.textContent = 'Rp ' + fmt.format(amountDigits() || 0);
        if (name) {
            const anon = anonInput?.checked;
            name.textContent = anon ? 'Hamba Allah' : (nameInput.value.trim() || '—');
        }
        if (method) {
            const labels = { qris: 'QRIS', va_bsi: 'Virtual Account BSI', va_bca: 'Virtual Account BCA', va_mandiri: 'Virtual Account Mandiri', va_bri: 'Virtual Account BRI' };
            method.textContent = checked ? (labels[checked.value] ?? checked.value) : '—';
        }
    };

    const goTo = (step) => {
        current = step;
        steps.forEach((s) => s.classList.toggle('is-active', Number(s.dataset.wizardStep) === step));
        indicators.forEach((ind) => {
            const n = Number(ind.dataset.stepInd);
            const dot = ind.children[0];
            const label = ind.children[1];
            const done = n < step;
            const active = n === step;
            dot.className = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 text-xs font-bold transition '
                + (done ? 'border-brand-600 bg-brand-600 text-white'
                  : active ? 'border-brand-600 bg-white text-brand-700'
                  : 'border-stone-200 bg-white text-stone-400');
            dot.textContent = done ? '✓' : String(n);
            if (label) label.className = 'hidden text-xs font-semibold transition sm:block ' + (done || active ? 'text-stone-700' : 'text-stone-400');
        });
        clearErrors();
        syncSummary();
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    form.querySelectorAll('[data-wizard-next]').forEach((btn) =>
        btn.addEventListener('click', () => {
            if (validateStep(current)) goTo(Math.min(current + 1, steps.length));
        }));
    form.querySelectorAll('[data-wizard-prev]').forEach((btn) =>
        btn.addEventListener('click', () => goTo(Math.max(current - 1, 1))));

    // Bersihkan error saat field diedit
    amountInput?.addEventListener('input', () => setError('amount', ''));
    nameInput?.addEventListener('input', () => setError('donor_name', ''));
    emailInput?.addEventListener('input', () => setError('donor_email', ''));
    form.querySelectorAll('input[name="payment_method"]').forEach((r) =>
        r.addEventListener('change', () => setError('payment_method', '')));

    // Ringkasan ikut berubah live
    amountInput?.addEventListener('input', syncSummary);
    nameInput?.addEventListener('input', syncSummary);
    anonInput?.addEventListener('change', syncSummary);
    form.querySelectorAll('input[name="payment_method"]').forEach((r) => r.addEventListener('change', syncSummary));

    // Validasi final + kunci submit agar tidak dobel
    form.addEventListener('submit', (e) => {
        // Ulangi validasi semua langkah dari awal
        for (let s = 1; s <= steps.length; s++) {
            if (!validateStep(s)) {
                e.preventDefault();
                goTo(s);
                return;
            }
        }
        if (submitBtn.disabled) {
            e.preventDefault();
            return;
        }
        submitBtn.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Memproses…';
        submitSpinner?.classList.remove('hidden');
    });

    goTo(1);
}

document.addEventListener('DOMContentLoaded', () => {
    initHero();
    initReveal();
    initCounters();
    initCopy();
    initAmountPresets();
    initPaymentMethods();
    initDonationWizard();
    initCountdown();
    initChatbot();
    initDonationToasts();
    initMobileNav();
});
