@extends('layouts.admin')

@section('title', __('Kategori Materi'))

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/80 shadow-panel';
    $primary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white  ring-1 ring-white/10 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ __('Kategori Materi') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('Kelola kategori materi belajar AI. Kategori yang masih dipakai materi tidak dapat dihapus.') }}</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="{{ $primary }}">
            <i data-lucide="plus" class="size-4"></i>
            {{ __('Tambah Kategori') }}
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-4 flex items-start gap-2 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
            <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="mt-5 min-w-0 max-w-full overflow-hidden {{ $card }}" aria-label="{{ __('Daftar kategori') }}">
        @if ($categories->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="tags" title="{{ __('Belum ada kategori') }}" description="{{ __('Tambahkan kategori pertamamu untuk mengelompokkan materi belajar.') }}" />
            </div>
        @else
            <div class="w-full max-w-full overflow-x-auto">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.7rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">{{ __('Kategori') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Slug') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Materi') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Urutan') }}</th>
                            <th class="px-3 py-3 font-semibold">{{ __('Status') }}</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-5">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($categories as $category)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <p class="font-medium text-ink">{{ $category->name }}</p>
                                    <p class="mt-0.5 max-w-xs truncate text-xs text-muted">{{ $category->description ?: '—' }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $category->slug }}</td>
                                <td class="px-3 py-3.5 text-sm text-ink">{{ $category->study_materials_count + $category->learning_materials_count }}</td>
                                <td class="px-3 py-3.5 text-sm text-muted">{{ $category->sort_order }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.7rem] font-semibold {{ $category->is_active ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-rose-400/20 bg-rose-400/10 text-rose-300' }}">
                                        <span class="size-1.5 rounded-full {{ $category->is_active ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.categories.edit', $category) }}" title="{{ __('Edit kategori') }}" class="grid size-11 place-items-center rounded-lg lg:size-8 border border-white/10 bg-white/5 text-muted transition hover:border-white/20 hover:text-ink">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                            <span class="sr-only">Edit {{ $category->name }}</span>
                                        </a>

                                        <x-admin.confirm-modal
                                            :action="route('admin.categories.destroy', $category)"
                                            title="{{ __('Hapus kategori ini?') }}"
                                            :description="'Kategori '.$category->name.' akan dihapus permanen. Materi yang masih memakai kategori ini akan mencegah penghapusan.'"
                                            label="{{ __('Hapus') }}"
                                            icon-only
                                            button-class="grid size-11 place-items-center rounded-lg lg:size-8 border border-rose-400/20 bg-rose-400/5 text-rose-300 transition hover:border-rose-400/40 hover:bg-rose-400/10"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
