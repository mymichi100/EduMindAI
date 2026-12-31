<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#080D17">
    <meta
        name="description"
        content="EduMind AI adalah platform belajar berbasis kecerdasan buatan yang membantu pelajar memahami materi, merangkum, berlatih soal, dan mengatur jadwal belajar."
    >

    <title>@yield('title', 'Belajar Lebih Cerdas dengan AI') — {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @include('partials.turbo-meta', ['drive' => 'off'])

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-night-950 font-sans text-ink">
    <a href="#konten-utama" class="skip-link">{{ __('Lewati ke konten utama') }}</a>

    <div class="relative">
        <x-landing.navbar />

        <main id="konten-utama" tabindex="-1" class="relative outline-none">
            @yield('content')
        </main>

        <x-landing.footer />
    </div>
</body>
</html>
