@extends('layouts.auth')

@section('title', __('Daftar'))

@section('content')
    <x-auth.card>
        <div class="mb-7 space-y-2">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">
                {{ __('Create Your Account') }}
            </h1>
            <p class="text-sm leading-relaxed text-muted">
                {{ __('Buat akun dan mulai pengalaman barumu.') }}
            </p>
        </div>

        <x-auth.alert />

        <form
            method="POST"
            action="{{ route('register') }}"
            x-data="{
                submitting: false,
                password: '',
                passwordConfirmation: '',
                get passwordMismatch() {
                    return this.passwordConfirmation.length > 0 && this.password !== this.passwordConfirmation;
                },
            }"
            x-on:submit="submitting = true"
            class="space-y-5"
        >
            @csrf

            <x-auth.input
                name="name"
                label="{{ __('Nama Lengkap') }}"
                icon="user-round"
                placeholder="{{ __('Nama lengkap kamu') }}"
                autocomplete="name"
                required
                autofocus
            />

            <x-auth.input
                name="email"
                label="{{ __('Email Address') }}"
                type="email"
                icon="mail"
                placeholder="nama@email.com"
                autocomplete="username"
                inputmode="email"
                required
            />

            <div class="space-y-2">
                <x-auth.password-input
                    name="password"
                    label="{{ __('Password') }}"
                    autocomplete="new-password"
                    placeholder="{{ __('Buat password yang kuat') }}"
                    minlength="8"
                    x-model="password"
                    required
                />

                <p class="text-xs leading-relaxed text-muted/70">
                    {{ __('Minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.') }}
                </p>
            </div>

            <x-auth.password-input
                name="password_confirmation"
                label="{{ __('Confirm Password') }}"
                icon="key-round"
                autocomplete="new-password"
                placeholder="{{ __('Ulangi password kamu') }}"
                minlength="8"
                x-model="passwordConfirmation"
                x-bind:aria-invalid="passwordMismatch ? 'true' : null"
                required
            />

            <p
                x-show="passwordMismatch"
                x-cloak
                class="flex items-start gap-1.5 text-xs leading-relaxed text-rose-300"
            >
                <i data-lucide="circle-alert" class="mt-px size-3.5 shrink-0"></i>
                <span>{{ __('Konfirmasi password belum sama dengan password.') }}</span>
            </p>

            <x-auth.checkbox name="terms" id="terms">
                {{ __('Saya menyetujui') }}
                <span class="font-medium text-ink">Syarat &amp; Ketentuan</span>
                {{ __('serta') }}
                <span class="font-medium text-ink">{{ __('Kebijakan Privasi') }}</span>.
            </x-auth.checkbox>

            <x-auth.button>{{ __('Create Account') }}</x-auth.button>
        </form>

        <x-auth.google-button label="{{ __('Daftar dengan Google') }}" />

        <p class="mt-7 text-center text-sm text-muted">
            {{ __('Sudah punya akun?') }}
            <a
                href="{{ route('login') }}"
                class="font-semibold text-brand-300 underline-offset-4 transition hover:text-brand-400 hover:underline focus:outline-none focus-visible:underline"
            >
                {{ __('Masuk di sini') }}
            </a>
        </p>
    </x-auth.card>
@endsection
