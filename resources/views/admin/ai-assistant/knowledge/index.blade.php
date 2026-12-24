@extends('layouts.admin')

@section('title', 'Knowledge Base AI')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Knowledge Base AI</h2>
            <p class="mt-1 text-sm text-muted">Sumber jawaban AI Assistant. Hanya entri aktif yang dipakai sebagai konteks Gemini.</p>
        </div>
        <a href="{{ route('admin.ai-assistant.knowledge.create') }}" class="{{ $primary }}">
            <i data-lucide="plus" class="size-4"></i>
            Tambah Pengetahuan
        </a>
    </div>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan pengetahuan">
        @foreach ([
            ['Total entri', $stats['total'], 'database', 'text-brand-200'],
            ['Entri aktif', $stats['active'], 'circle-check', 'text-emerald-200'],
            ['Kategori', $stats['categories'], 'layers', 'text-amber-200'],
            ['Pencarian 30 hari', $stats['searches_30'], 'search', 'text-sky-200'],
        ] as [$label, $value, $icon, $tone])
            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-night-800/50 px-4 py-3.5 backdrop-blur-xl">
                <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 {{ $tone }}">
                    <i data-lucide="{{ $icon }}" class="size-4"></i>
                </span>
                <div>
                    <p class="text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/70">{{ $label }}</p>
                    <p class="text-lg font-semibold text-ink">{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 {{ $card }}" aria-label="Daftar pengetahuan">
        <div class="border-b border-white/5 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.ai-assistant.knowledge.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-6">
                    <label for="kb-search" class="sr-only">Cari pengetahuan</label>
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-muted/60">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="kb-search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Cari judul, kata kunci, atau isi..." class="{{ $input }} pl-10">
                </div>

                <div class="md:col-span-2">
                    <label for="kb-category" class="sr-only">Filter kategori</label>
                    <select id="kb-category" name="category" class="{{ $input }}">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($filters['category'] === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="kb-status" class="sr-only">Filter status</label>
                    <select id="kb-status" name="status" class="{{ $input }}">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" class="{{ $primary }} flex-1">
                        <i data-lucide="filter" class="size-4"></i>
                        Filter
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('admin.ai-assistant.knowledge.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-3 text-sm text-muted transition hover:border-white/20 hover:text-ink" aria-label="Reset filter">
                            <i data-lucide="rotate-ccw" class="size-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if ($entries->isEmpty())
            <div class="p-5">
                <x-app.empty-state icon="database" title="Knowledge Base masih kosong" description="Tambahkan pengetahuan tentang fitur EduMindAI agar AI bisa menjawab berdasarkan sumber resmi." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[52rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/5 text-[0.62rem] font-semibold uppercase tracking-[0.12em] text-muted/60">
                            <th class="px-4 py-3 font-semibold sm:px-5">Pengetahuan</th>
                            <th class="px-3 py-3 font-semibold">Kategori</th>
                            <th class="px-3 py-3 font-semibold">Status</th>
                            <th class="px-3 py-3 font-semibold">Diperbarui</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($entries as $entry)
                            <tr class="transition hover:bg-white/[0.03]">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <a href="{{ route('admin.ai-assistant.knowledge.edit', $entry) }}" class="block max-w-[26rem] truncate font-medium text-ink transition hover:text-brand-200">{{ $entry->title }}</a>
                                    <p class="mt-0.5 max-w-[26rem] truncate text-xs text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($entry->content), 90) }}</p>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $entry->category?->name ?? 'Umum' }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.6rem] font-semibold {{ $entry->is_active ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200' : 'border-white/10 bg-white/5 text-muted' }}">
                                        <span class="size-1.5 rounded-full {{ $entry->is_active ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                                        {{ $entry->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-xs text-muted">{{ $entry->updated_at?->isoFormat('D MMM YYYY HH:mm') }}</td>
                                <td class="px-4 py-3.5 text-right sm:px-5">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.ai-assistant.knowledge.edit', $entry) }}" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-brand-400/40 hover:text-brand-200" aria-label="Edit {{ $entry->title }}">
                                            <i data-lucide="pencil" class="size-3.5"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.ai-assistant.knowledge.destroy', $entry) }}" onsubmit="return confirm('Hapus pengetahuan ini? Tindakan tidak bisa dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="grid size-8 place-items-center rounded-lg border border-white/10 bg-white/5 text-muted transition hover:border-rose-400/40 hover:text-rose-300" aria-label="Hapus {{ $entry->title }}">
                                                <i data-lucide="trash-2" class="size-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-white/5 p-4">
                {{ $entries->links() }}
            </div>
        @endif
    </section>
@endsection
