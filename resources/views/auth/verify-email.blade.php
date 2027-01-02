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
                @if ($mailConfigured)
                    {{ __('Tautan verifikasi dikirim ke alamat email akunmu melalui konfigurasi mail aplikasi. Tekan tombol di bawah untuk mengirim atau mengirim ulang tautan verifikasi.') }}
                @else
                    {{ __('Pengiriman email ke kotak masuk belum dikonfigurasi di server. Kamu tetap bisa meminta tautan verifikasi; untuk sementara tautan hanya tercatat di log server sampai admin mengatur SMTP.') }}
                @endif
            </p>
            <p class="mt-1 break-all text-sm font-medium text-brand-200">{{ $email }}</p>
        </div>

        @if (! $mailConfigured)
            <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-amber-300/25 bg-amber-400/10 px-4 py-3 text-xs leading-relaxed text-amber-100">
                <i data-lucide="triangle-alert" class="mt-0.5 size-4 shrink-0"></i>
                <span>{{ __('Email belum akan masuk ke kotak masuk sampai admin mengatur MAIL_MAILER=smtp beserta data SMTP di .env server. Fitur belajar inti tetap dapat dipakai; fitur AI memerlukan email terverifikasi.') }}</span>
            </div>
        @endif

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

            <form method="POST" action="{{ route('logout') }}" data-turbo="false">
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
