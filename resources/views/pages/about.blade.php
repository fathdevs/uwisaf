@extends('layouts.app')

@section('title', 'Tentang UWISAF')

@section('content')
    <section class="bg-brand-950 py-16 text-white">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UWISAF" width="512" height="512" loading="lazy" class="mx-auto h-20 w-auto rounded-2xl bg-white/10 p-2">
            <h1 class="mt-6 text-3xl font-bold tracking-tight sm:text-4xl">Tentang UWISAF</h1>
            <p class="mx-auto mt-4 max-w-2xl text-brand-100/90">Unit Wakaf, Infaq dan Shodaqoh Al Furqon Palembang, lembaga pengelola dana kebaikan umat di bawah Yayasan SIT Al Furqon Palembang.</p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="prose prose-stone max-w-none prose-p:leading-relaxed">
            <p><strong>UWISAF</strong> (Unit Wakaf, Infaq dan Shodaqoh Al Furqon) adalah unit penghimpunan dan penyaluran dana kebaikan yang berada di bawah naungan Yayasan SIT Al Furqon Palembang. Dana yang terhimpun disalurkan untuk program pendidikan, kemanusiaan, dakwah, dan pemberdayaan ekonomi umat.</p>

            <h2>Program Kami</h2>
            <ul>
                <li><strong>Wakaf</strong>: pembebasan lahan pendidikan, mushaf Al-Qur'an, fasilitas masjid, mobil ambulan jenazah, serta wakaf produktif (peternakan & pertanian).</li>
                <li><strong>Infaq & Shodaqoh</strong>: beasiswa anak yatim (MASIP), kencleng sedekah subuh (KISAH), tanggap bencana (Totalitas Benahi), bantuan Palestina (FREEDOOM), Ramadhan (RELIGI), dan kolaborasi CSR (CIUS).</li>
                <li><strong>Zakat</strong>: zakat mal, zakat fitrah, zakat emas, zakat pertanian, dan fidyah, disalurkan kepada delapan asnap.</li>
            </ul>

            <h2>Amanah Kami</h2>
            <p>Semakin banyak kita meringankan beban orang lain, maka percayalah bahwa Allah juga akan meringankan beban kita. Setiap rupiah yang Anda titipkan kami kelola secara amanah dan transparan.</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="flex items-center gap-2 font-bold text-stone-900">
                    <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.297c-.892.44-1.966.02-2.256-.743a11.7 11.7 0 0 1-3.5-3.5c-.763-.29-1.183-1.364-.743-2.256l1.297-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                    WhatsApp
                </h3>
                <p class="mt-2 text-sm text-stone-600">Admin UWISAF: <a href="https://wa.me/62882020655622" class="font-semibold text-brand-700 hover:underline">+62 882-0206-55622</a></p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="flex items-center gap-2 font-bold text-stone-900">
                    <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m-16.559-6.67A8.959 8.959 0 0 0 3 12c0 .778.099 1.533.284 2.253"/></svg>
                    Media Sosial
                </h3>
                <p class="mt-2 text-sm text-stone-600">
                    <a href="https://www.instagram.com/uwisalfurqon" class="font-semibold text-brand-700 hover:underline">Instagram</a> ·
                    <a href="https://www.tiktok.com/@uwis_alfurqon" class="font-semibold text-brand-700 hover:underline">TikTok</a> ·
                    <a href="https://www.youtube.com/@UnitWISAF" class="font-semibold text-brand-700 hover:underline">YouTube</a>
                </p>
            </div>
        </div>
    </section>
@endsection
