<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#145C43">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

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
