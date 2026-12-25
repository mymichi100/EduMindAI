@extends('layouts.auth')

@section('title', __('Verifikasi Email'))

@php
    $primary = 'inline-flex w-full items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 outline-none transition duration-300 hover:brightness-110 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:ring-offset-2 focus-visible:ring-offset-night-900';
    $secondary = 'inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted outline-none transition hover:border-white/20 hover:text-ink focus-visible:ring-2 focus-visible:ring-brand-400/60';
@endphp

@section('content')
    <x-auth.card>
        <div class="text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl border border-brand-400/25 bg-gradient-to-br from-brand-500/25 via-brand-500/10 to-transparent text-brand-100 shadow-lg shadow-brand-900/30 ring-1 ring-white/10">
                <i data-lucide="mail-check" class="size-6"></i>
            </span>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight text-ink">{{ __('Verifikasi Email') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-muted">
                {{ __('Kami telah mengirim tautan verifikasi ke alamat email akunmu. Buka tautan tersebut untuk memverifikasi email.') }}
            </p>
            <p class="mt-1 break-all text-sm font-medium text-brand-200">{{ $email }}</p>
        </div>

        <x-auth.alert />

        <div class="mt-6 space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="{{ $primary }}">
                    <i data-lucide="send" class="size-4"></i>
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </button>
            </form>

            <a href="{{ route('dashboard') }}" class="{{ $secondary }}">
                <i data-lucide="layout-dashboard" class="size-4"></i>
                {{ __('Kembali ke Dashboard') }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="{{ $secondary }}">
                    <i data-lucide="log-out" class="size-4"></i>
                    {{ __('Keluar') }}
                </button>
            </form>
        </div>

        <p class="mt-5 text-center text-xs leading-relaxed text-muted">
            {{ __('Jika email tidak masuk dalam beberapa menit, periksa folder spam atau kirim ulang tautan verifikasi.') }}
        </p>
    </x-auth.card>
@endsection
