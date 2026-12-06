@extends('layouts.auth')

@section('title', __('Lupa Password'))

@section('content')
    <x-auth.card>
        <div class="mb-7 space-y-2">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">
                {{ __('Forgot Password?') }}
            </h1>
            <p class="text-sm leading-relaxed text-muted">
                {{ __('Masukkan email terdaftar dan kami akan mengirim tautan untuk mengatur ulang passwordmu.') }}
            </p>
        </div>

        <x-auth.alert />

        <form
            method="POST"
            action="{{ route('password.email') }}"
            x-data="{ submitting: false }"
            x-on:submit="submitting = true"
            class="space-y-5"
        >
            @csrf

            <x-auth.input
                name="email"
                label="{{ __('Email Address') }}"
                type="email"
                icon="mail"
                placeholder="nama@email.com"
                autocomplete="username"
                inputmode="email"
                required
                autofocus
            />

            <x-auth.button>{{ __('Kirim Tautan Reset') }}</x-auth.button>
        </form>

        <a
            href="{{ route('login') }}"
            class="mt-7 flex items-center justify-center gap-2 text-sm font-medium text-muted transition hover:text-ink focus:outline-none focus-visible:underline"
        >
            <i data-lucide="arrow-left" class="size-4"></i>
            {{ __('Kembali ke halaman masuk') }}
        </a>
    </x-auth.card>
@endsection
