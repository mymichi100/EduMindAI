@extends('layouts.admin')

@section('title', $entry->exists ? 'Edit Pengetahuan AI' : 'Tambah Pengetahuan AI')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
@endphp

@section('content')
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.ai-assistant.knowledge.index') }}" class="rounded transition hover:text-ink">Knowledge Base AI</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span aria-current="page" class="text-brand-200">{{ $entry->exists ? 'Edit' : 'Tambah' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $entry->exists ? 'Edit Pengetahuan' : 'Tambah Pengetahuan Baru' }}</h2>
        <p class="mt-1 text-sm text-muted">Tulis fakta yang sudah diverifikasi. AI tidak akan mengarang informasi di luar sumber ini.</p>
    </div>

    <form method="POST" action="{{ $entry->exists ? route('admin.ai-assistant.knowledge.update', $entry) : route('admin.ai-assistant.knowledge.store') }}" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @if ($entry->exists)
            @method('PUT')
        @endif

        <div class="{{ $card }} space-y-4 lg:col-span-2">
            <div>
                <label for="title" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">Judul <span class="text-rose-300" aria-hidden="true">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $entry->title) }}" required maxlength="160" placeholder="Contoh: Cara membuat jadwal di Study Planner" class="{{ $input }} @error('title') border-rose-400/60 @enderror">
                @error('title')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="content" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">Isi pengetahuan <span class="text-rose-300" aria-hidden="true">*</span></label>
                <textarea id="content" name="content" rows="12" required maxlength="20000" placeholder="Jelaskan fitur, langkah penggunaan, syarat, dan batasan yang benar..." class="{{ $input }} font-mono text-[0.8rem] leading-relaxed @error('content') border-rose-400/60 @enderror">{{ old('content', $entry->content) }}</textarea>
                @error('content')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
                <p class="mt-1 text-[0.7rem] text-muted/70">Tulis dalam bahasa Indonesia, ringkas, dan langkah demi langkah bila perlu.</p>
            </div>

            <div>
                <label for="keywords" class="mb-1.5 block text-xs font-medium text-muted">Kata kunci pencarian</label>
                <input id="keywords" name="keywords" type="text" value="{{ old('keywords', $entry->keywords) }}" maxlength="1000" placeholder="study planner, jadwal, tugas, target" class="{{ $input }} @error('keywords') border-rose-400/60 @enderror">
                <p class="mt-1 text-[0.7rem] text-muted/70">Pisahkan dengan koma. Membantu pencarian RAG menemukan entri yang tepat.</p>
                @error('keywords')<p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="space-y-5">
            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">Pengaturan Entri</h3>

                <div>
                    <label for="category_id" class="mb-1.5 block text-xs font-medium text-muted">Kategori</label>
                    <select id="category_id" name="category_id" class="{{ $input }}">
                        <option value="">Umum</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $entry->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="mb-1.5 block text-xs font-medium text-muted">Prioritas</label>
                    <input id="priority" name="priority" type="number" min="0" max="100" value="{{ old('priority', $entry->priority ?? 0) }}" class="{{ $input }}">
                    <p class="mt-1 text-[0.7rem] text-muted/70">Entri berprioritas tinggi diurutkan lebih dulu.</p>
                </div>

                <div>
                    <label for="source" class="mb-1.5 block text-xs font-medium text-muted">Sumber</label>
                    <input id="source" name="source" type="text" value="{{ old('source', $entry->source) }}" maxlength="255" placeholder="Contoh: Dokumentasi fitur internal" class="{{ $input }}">
                </div>

                <label class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] p-3">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $entry->is_active)) class="mt-0.5 size-4 rounded border-white/20 bg-night-900 text-brand-500">
                    <span>
                        <span class="block text-xs font-medium text-ink">Aktifkan entri</span>
                        <span class="mt-0.5 block text-[0.68rem] leading-relaxed text-muted/70">Hanya entri aktif yang boleh dijadikan sumber jawaban AI.</span>
                    </span>
                </label>
            </div>

            <div class="{{ $card }}">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <i data-lucide="shield-check" class="size-4 text-amber-300"></i>
                    Keamanan
                </h3>
                <p class="mt-2 text-[0.7rem] leading-relaxed text-muted/70">
                    Jangan menyalin token, API key, password, isi <code class="font-mono">.env</code>, atau data pribadi pengguna ke Knowledge Base.
                </p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ route('admin.ai-assistant.knowledge.index') }}" class="{{ $secondary }}">Batal</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $entry->exists ? 'Simpan Perubahan' : 'Simpan Pengetahuan' }}
            </button>
        </div>
    </form>
@endsection
