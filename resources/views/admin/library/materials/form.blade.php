@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Materi' : 'Edit Materi')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $longFields = [
        ['objectives', 'Tujuan pembelajaran', 'Satu tujuan per baris. Contoh: Menjelaskan pengertian bilangan real.', 4],
        ['competencies', 'Kompetensi yang akan diperoleh', 'Satu kompetensi per baris.', 4],
        ['introduction', 'Materi pengantar', 'Paragraf pembuka yang menghubungkan materi dengan pengalaman siswa.', 4],
        ['theory', 'Penjelasan teori', 'Gunakan format: baris berawalan "## Judul Subbab", lalu tulis isi subbab di bawahnya. Ulangi untuk subbab berikutnya.', 14],
        ['key_terms', 'Istilah penting', 'Satu istilah per baris dengan format: Istilah: penjelasan singkat.', 5],
        ['applications', 'Contoh penerapan dalam kehidupan nyata', 'Satu contoh penerapan per baris.', 4],
        ['examples', 'Contoh soal dan pembahasan', 'Format: "Soal: ..." lalu baris "Pembahasan: ...". Pisahkan setiap contoh soal dengan baris berisi tiga tanda minus (---).', 12],
        ['common_mistakes', 'Kesalahan umum siswa', 'Satu kesalahan umum per baris, sertakan cara memperbaikinya bila perlu.', 4],
        ['summary', 'Rangkuman', 'Rangkuman bab dalam satu sampai tiga paragraf.', 4],
        ['references', 'Referensi atau sumber bacaan', 'Satu referensi per baris. Gunakan sumber yang kredibel dan nyata.', 4],
    ];
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.library.subjects.index') }}" class="transition hover:text-ink">{{ __('Perpustakaan Materi') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('admin.library.chapters.index', $chapter->subject) }}" class="transition hover:text-ink">{{ $chapter->subject->name }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <a href="{{ route('admin.library.chapters.show', $chapter) }}" class="transition hover:text-ink">{{ $chapter->title }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ $mode === 'create' ? 'Tambah Materi' : 'Edit Materi' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Materi' : 'Edit Materi' }}</h2>
        <p class="mt-1 text-sm text-muted">Bab: {{ $chapter->title }} · {{ $chapter->subject->name }}</p>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.library.materials.store', $chapter) : route('admin.library.materials.update', $material) }}" enctype="multipart/form-data" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="space-y-5 lg:col-span-2">
            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Identitas Materi') }}</h3>
                <x-app.input name="title" label="Judul materi" :value="$material->title" required maxlength="180" />
                <x-app.input name="description" label="Deskripsi singkat" type="textarea" :value="$material->description" rows="3" maxlength="2000" hint="Tampil pada kartu materi dan hasil pencarian." />
            </div>

            <div class="{{ $card }} space-y-4">
                <div>
                    <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Isi Materi Terstruktur') }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Isi lengkap ini tersimpan permanen di database dan dipakai juga sebagai konteks AI Tutor.</p>
                </div>

                @foreach ($longFields as [$field, $label, $hint, $rows])
                    <x-app.input :name="$field" :label="$label" type="textarea" :value="$form[$field] ?? ''" :rows="$rows" :hint="$hint" />
                @endforeach
            </div>
        </div>

        <div class="space-y-5">
            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Publikasi dan Urutan') }}</h3>

                <x-app.input name="sort_order" label="Urutan materi dalam bab" type="number" :value="$material->sort_order ?? 0" min="0" max="999" hint="Angka kecil tampil lebih dulu." />

                <label class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-3 text-sm text-muted">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" class="size-4 accent-brand-500" @checked(old('is_published', $material->is_published))>
                    <span>Publikasikan materi (terlihat oleh siswa)</span>
                </label>
            </div>

            <div class="{{ $card }} space-y-3">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Gambar Pendukung') }}</h3>

                @if ($material->imageUrl())
                    <img src="{{ $material->imageUrl() }}" alt="Gambar {{ $material->title }}" class="max-h-44 w-full rounded-xl border border-white/10 object-cover">
                @endif

                <label for="image" class="block text-xs font-medium text-muted">Unggah gambar (opsional)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="{{ $input }} text-xs file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-500/15 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-200">
                @error('image')
                    <p class="text-[0.7rem] text-rose-300">{{ $message }}</p>
                @enderror
                <p class="text-[0.68rem] leading-relaxed text-muted/60">JPG, PNG, atau WEBP. Maksimal 2 MB. Gambar lama tetap dipakai bila kamu tidak mengunggah gambar baru.</p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end lg:col-span-3">
            <a href="{{ route('admin.library.chapters.show', $chapter) }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Materi' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>
@endsection
