<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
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
    <div class="relative">
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-48 left-1/2 size-[42rem] -translate-x-1/2 rounded-full glow-brand-700-strong"></div>
            <div class="absolute bottom-[-20%] left-[-10%] size-[30rem] rounded-full glow-sky-500"></div>
        </div>

        <x-landing.navbar />

        <main class="relative">
            @yield('content')
        </main>

        <x-landing.footer />
    </div>
</body>
</html>
