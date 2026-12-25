<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="description" content="Masuk atau buat akun untuk mulai menggunakan {{ config('app.name') }}.">

    <title>@yield('title', 'Masuk') — {{ config('app.name') }}</title>

    @include('partials.theme-script')

    @include('partials.locale-script')

    @include('partials.turbo-meta', ['drive' => 'off'])

    {{-- Halaman auth tidak boleh disimpan sebagai snapshot Turbo. --}}
    <meta name="turbo-cache-control" content="no-cache">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-night-950 font-sans text-ink">
    <div class="relative flex min-h-screen flex-col overflow-x-hidden lg:flex-row">
        <x-auth.brand-panel />

        <main class="relative flex flex-1 items-center justify-center px-4 py-10 sm:px-6 lg:px-12 lg:py-16">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 right-[-10%] size-[30rem] rounded-full bg-brand-700/20 blur-[120px]"></div>
                <div class="absolute -bottom-48 left-[-10%] size-[26rem] rounded-full bg-brand-500/10 blur-[120px]"></div>
            </div>

            <div class="relative w-full max-w-[27rem] animate-fade-up">
                <div class="mb-8 flex justify-center lg:hidden">
                    <x-auth.logo size="md" :tagline="true" />
                </div>

                @yield('content')

                <p class="mt-8 text-center text-xs text-muted/70">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </main>
    </div>

    <x-guest-assistant />
</body>
</html>
