@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <x-auth.card>
        <div class="mb-7 space-y-2">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">
                Create Your Account
            </h1>
            <p class="text-sm leading-relaxed text-muted">
                Buat akun dan mulai pengalaman barumu.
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
                label="Nama Lengkap"
                icon="user-round"
                placeholder="Nama lengkap kamu"
                autocomplete="name"
                required
                autofocus
            />

            <x-auth.input
                name="email"
                label="Email Address"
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
                    label="Password"
                    autocomplete="new-password"
                    placeholder="Buat password yang kuat"
                    minlength="8"
                    x-model="password"
                    required
                />

                <p class="text-xs leading-relaxed text-muted/70">
                    Minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.
                </p>
            </div>

            <x-auth.password-input
                name="password_confirmation"
                label="Confirm Password"
                icon="key-round"
                autocomplete="new-password"
                placeholder="Ulangi password kamu"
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
                <span>Konfirmasi password belum sama dengan password.</span>
            </p>

            <x-auth.checkbox name="terms" id="terms">
                Saya menyetujui
                <span class="font-medium text-ink">Syarat &amp; Ketentuan</span>
                serta
                <span class="font-medium text-ink">Kebijakan Privasi</span>.
            </x-auth.checkbox>

            <x-auth.button>Create Account</x-auth.button>
        </form>

        <x-auth.google-button label="Daftar dengan Google" />

        <p class="mt-7 text-center text-sm text-muted">
            Sudah punya akun?
            <a
                href="{{ route('login') }}"
                class="font-semibold text-brand-300 underline-offset-4 transition hover:text-brand-400 hover:underline focus:outline-none focus-visible:underline"
            >
                Masuk di sini
            </a>
        </p>
    </x-auth.card>
@endsection
