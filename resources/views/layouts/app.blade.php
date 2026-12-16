<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'UWISAF'), Unit Wakaf, Infaq & Shodaqoh Al Furqon Palembang</title>
    <meta name="description" content="@yield('meta_description', 'UWISAF, Unit Wakaf, Infaq dan Shodaqoh Al Furqon Palembang. Salurkan wakaf, infaq, dan shodaqoh terbaik Anda untuk pendidikan, kemanusiaan, dan dakwah.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-sans text-stone-800 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2">Lewati ke konten utama</a>

    @include('partials.nav')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    <div data-donation-toast class="fixed bottom-5 left-5 z-40 flex flex-col gap-2"></div>
    @include('partials.chatbot')
    @stack('scripts')
</body>
</html>
