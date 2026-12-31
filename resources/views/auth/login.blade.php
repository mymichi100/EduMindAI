@extends('layouts.auth')

@section('title', __('Masuk'))

@section('content')
    <x-auth.card>
        <div class="mb-7 space-y-2">
            <h1 class="font-display text-[1.9rem] leading-[1.15] text-ink sm:text-[2.1rem]">
                {{ __('Selamat Datang Kembali!') }}
            </h1>
            <p class="text-sm leading-relaxed text-muted">
                {{ __('Masuk ke akunmu untuk melanjutkan aktivitas.') }}
            </p>
        </div>

        <x-auth.alert />

        <form
            method="POST"
            action="{{ route('login') }}"
            x-data="{ submitting: false }"
            x-on:submit="submitting = true"
            class="space-y-5"
        >
            @csrf

            <x-auth.input
                name="email"
                label="{{ __('Alamat Email') }}"
                type="email"
                icon="mail"
                placeholder="nama@email.com"
                autocomplete="username"
                inputmode="email"
                required
                autofocus
            />

            <x-auth.password-input
                name="password"
                label="{{ __('Password') }}"
                autocomplete="current-password"
                placeholder="{{ __('Masukkan password') }}"
                required
            >
                <x-slot:aside>
                    <a
                        href="{{ route('password.request') }}"
                        class="rounded text-xs font-medium text-brand-300 transition hover:text-brand-400 focus:outline-none focus-visible:underline focus-visible:ring-2 focus-visible:ring-brand-400/60 focus-visible:ring-offset-2 focus-visible:ring-offset-night-800"
                    >
                        {{ __('Lupa password?') }}
                    </a>
                </x-slot:aside>
            </x-auth.password-input>

            <x-auth.checkbox name="remember" id="remember">
                {{ __('Ingat saya') }}
            </x-auth.checkbox>

            <x-auth.button>{{ __('Login') }}</x-auth.button>
        </form>

        <x-auth.google-button label="{{ __('Masuk dengan Google') }}" />

        <p class="mt-7 text-center text-sm text-muted">
            {{ __('Belum punya akun?') }}
            <a
                href="{{ route('register') }}"
                class="font-semibold text-brand-300 underline-offset-4 transition hover:text-brand-400 hover:underline focus:outline-none focus-visible:underline"
            >
                {{ __('Daftar sekarang') }}
            </a>
        </p>
    </x-auth.card>
@endsection
