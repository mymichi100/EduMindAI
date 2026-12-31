@extends('layouts.auth')

@section('title', __('Atur Ulang Password'))

@section('content')
    <x-auth.card>
        <div class="mb-7 space-y-2">
            <h1 class="font-display text-[1.9rem] leading-[1.15] text-ink sm:text-[2.1rem]">
                {{ __('Atur Ulang Password') }}
            </h1>
            <p class="text-sm leading-relaxed text-muted">
                {{ __('Buat password baru yang kuat untuk mengamankan akunmu.') }}
            </p>
        </div>

        <x-auth.alert />

        <form
            method="POST"
            action="{{ route('password.store') }}"
            x-data="{ submitting: false }"
            x-on:submit="submitting = true"
            class="space-y-5"
        >
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-auth.input
                name="email"
                label="{{ __('Alamat Email') }}"
                type="email"
                icon="mail"
                placeholder="nama@email.com"
                autocomplete="username"
                inputmode="email"
                :value="$request->email"
                required
                autofocus
            />

            <x-auth.password-input
                name="password"
                label="{{ __('Password Baru') }}"
                autocomplete="new-password"
                placeholder="{{ __('Buat password yang kuat') }}"
                minlength="8"
                required
            />

            <x-auth.password-input
                name="password_confirmation"
                label="{{ __('Konfirmasi Password') }}"
                icon="key-round"
                autocomplete="new-password"
                placeholder="{{ __('Ulangi password baru') }}"
                minlength="8"
                required
            />

            <p class="text-xs leading-relaxed text-muted/70">
                {{ __('Minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.') }}
            </p>

            <x-auth.button>{{ __('Simpan Password Baru') }}</x-auth.button>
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
