@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Materi' : 'Edit Materi')

@php
    $card = 'rounded-2xl border border-white/10 bg-night-800/50 p-5 shadow-[0_20px_50px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-6';
    $input = 'w-full rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/40 hover:border-white/20 focus:border-brand-400/60 focus:ring-2 focus:ring-brand-500/30';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-brand-500 via-brand-600 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/30 ring-1 ring-white/10 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300 disabled:cursor-wait disabled:opacity-70';
    $secondary = 'inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-muted transition hover:border-white/20 hover:text-ink';
    $longFields = [
        ['objectives', 'Tujuan pembelajaran', 'Satu tujuan per baris. Contoh: Menjelaskan pengertian bilangan real.', 4],
        ['competencies', 'Kompetensi yang akan diperoleh', 'Satu kompetensi per baris.', 4],
        ['introduction', 'Materi pengantar', 'Paragraf pembuka yang menghubungkan materi dengan pengalaman siswa.', 4],
        ['theory', 'Penjelasan teori', 'Gunakan format: baris berawalan "## Judul Subbab", lalu tulis isi subbab di bawahnya. Ulangi untuk subbab berikutnya.', 14],
        ['key_terms', 'Istilah penting', 'Satu istilah per baris dengan format: Istilah: penjelasan singkat.', 5],
        ['applications', 'Contoh penerapan dalam kehidupan nyata', 'Satu contoh penerapan per baris.', 4],
        ['examples', 'Contoh soal dan pembahasan', 'Format: "Soal: ..." lalu baris "Pembahasan: ...". Pisahkan setiap contoh soal dengan baris berisi tiga minus (---).', 12],
        ['common_mistakes', 'Kesalahan umum siswa', 'Satu kesalahan umum per baris, sertakan cara memperbaikinya bila perlu.', 4],
        ['summary', 'Rangkuman dan kesimpulan', 'Rangkuman materi dalam satu sampai tiga paragraf.', 4],
        ['references', 'Referensi atau sumber bacaan', 'Satu referensi per baris. Gunakan sumber yang kredibel dan nyata.', 4],
    ];
@endphp

@section('content')
    <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs text-muted/70">
        <a href="{{ route('admin.learning.index') }}" class="transition hover:text-ink">{{ __('Materi Belajar') }}</a>
        <i data-lucide="chevron-right" class="size-3.5 text-muted/40"></i>
        <span class="text-brand-200">{{ $mode === 'create' ? 'Tambah Materi' : 'Edit Materi' }}</span>
    </nav>

    <div class="mt-3">
        <h2 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">{{ $mode === 'create' ? 'Tambah Materi' : 'Edit Materi' }}</h2>
        <p class="mt-1 text-sm text-muted">{{ __('Isi materi, pilih kategori, lalu simpan. Gunakan bantuan AI bila ingin menyusun draf lebih cepat.') }}</p>
    </div>

    <form id="learning-material-form" method="POST" action="{{ $mode === 'create' ? route('admin.learning.store') : route('admin.learning.update', $material) }}" enctype="multipart/form-data" class="mt-5 grid gap-5 lg:grid-cols-3">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif
        <input type="hidden" name="is_published" value="0">

        <div class="space-y-5 lg:col-span-2">
            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Identitas Materi') }}</h3>
                <x-app.input name="title" label="Judul materi" :value="$material->title" required maxlength="180" />
                <x-app.input name="description" label="Deskripsi singkat" type="textarea" :value="$material->description" rows="3" maxlength="2000" hint="Tampil pada kartu materi dan hasil pencarian." />
            </div>

            <div class="{{ $card }} space-y-4">
                <div>
                    <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Isi Materi') }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Isi lengkap tersimpan permanen di database dan dipakai siswa serta sebagai konteks AI Tutor.</p>
                </div>

                @foreach ($longFields as [$field, $label, $hint, $rows])
                    <x-app.input :name="$field" :label="$label" type="textarea" :value="$form[$field] ?? ''" :rows="$rows" :hint="$hint" />
                @endforeach
            </div>
        </div>

        <div class="space-y-5">
            <div class="{{ $card }} space-y-3" aria-labelledby="bantuan-ai-judul">
                <h3 id="bantuan-ai-judul" class="flex items-center gap-2 text-base font-semibold tracking-tight text-ink">
                    <i data-lucide="sparkles" class="size-4 text-brand-300"></i>
                    {{ __('Bantuan AI') }}
                </h3>
                <p class="text-xs leading-relaxed text-muted">{{ __('Tulis topik, lalu biarkan AI mengisi draf isi materi. Periksa dan sunting sebelum menyimpan.') }}</p>
                <label for="ai_topic" class="block text-xs font-medium text-muted">Topik materi</label>
                <input id="ai_topic" type="text" maxlength="180" value="{{ old('ai_topic', old('title', $material->title)) }}" placeholder="Contoh: Persamaan kuadrat" class="{{ $input }}">
                <button type="button" id="ai-draft-button" class="{{ $primary }} w-full">
                    <i data-lucide="sparkles" class="size-4"></i>
                    <span>{{ __('Buat dengan AI') }}</span>
                </button>
                <p id="ai-draft-status" class="text-xs leading-relaxed text-muted" role="status" aria-live="polite"></p>
            </div>

            <div class="{{ $card }} space-y-4">
                <h3 class="text-base font-semibold tracking-tight text-ink">{{ __('Kategori & Publikasi') }}</h3>

                <div>
                    <label for="subject_id" class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                        {{ __('Kategori') }} <span class="text-rose-300" aria-hidden="true">*</span>
                    </label>
                    <select id="subject_id" name="subject_id" class="{{ $input }} @error('subject_id') border-rose-400/60 @enderror">
                        <option value="">{{ __('Pilih kategori') }}</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((int) old('subject_id', $currentSubjectId) === $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <p class="mt-1 text-[0.7rem] text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <x-app.input name="new_category" label="Kategori baru" :value="''" maxlength="100" optional hint="Isi bila kategori belum ada. Kategori baru otomatis dibuat." />

                <x-app.input name="chapter_title" label="Bab" :value="$currentChapterTitle" maxlength="180" optional hint="Kosongkan untuk memakai bab Materi Umum." />

                <x-app.input name="sort_order" label="Urutan materi" type="number" :value="$material->sort_order ?? 0" min="0" max="999" optional hint="Angka kecil tampil lebih dulu. Kosongkan untuk urutan terakhir." />

                <label class="flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-3 text-sm text-muted">
                    <input type="checkbox" name="is_published" value="1" class="size-4 accent-brand-500" @checked(old('is_published', $material->exists ? $material->is_published : true))>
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
            <a href="{{ route('admin.learning.index') }}" class="{{ $secondary }}">{{ __('Batal') }}</a>
            <button type="submit" class="{{ $primary }}">
                <i data-lucide="save" class="size-4"></i>
                {{ $mode === 'create' ? 'Simpan Materi' : 'Simpan Perubahan' }}
            </button>
        </div>
    </form>

    <script>
        (function () {
            const button = document.getElementById('ai-draft-button');
            const topicInput = document.getElementById('ai_topic');
            const status = document.getElementById('ai-draft-status');
            const form = document.getElementById('learning-material-form');
            const fields = ['description', 'objectives', 'competencies', 'introduction', 'theory', 'key_terms', 'applications', 'examples', 'common_mistakes', 'summary', 'references'];
            const endpoint = '{{ route('admin.learning.ai') }}';
            const token = document.querySelector('meta[name=csrf-token]')?.content;

            if (! button || ! form || ! token) {
                return;
            }

            const setStatus = (message, tone) => {
                status.textContent = message;
                status.className = 'text-xs leading-relaxed ' + (tone === 'error' ? 'text-rose-300' : tone === 'success' ? 'text-emerald-200' : 'text-muted');
            };

            button.addEventListener('click', async function () {
                const topic = topicInput.value.trim();

                if (topic.length < 3) {
                    setStatus('Tulis topik materi terlebih dahulu (minimal 3 karakter).', 'error');
                    topicInput.focus();
                    return;
                }

                const hasContent = fields.some((name) => {
                    const field = form.elements[name];

                    return field && typeof field.value === 'string' && field.value.trim() !== '';
                });

                if (hasContent && ! window.confirm('Isi materi yang sudah ada akan diganti dengan draf dari AI. Lanjutkan?')) {
                    return;
                }

                const categorySelect = form.elements['subject_id'];
                const newCategory = form.elements['new_category']?.value.trim() || '';
                const category = newCategory || (categorySelect && categorySelect.selectedIndex > 0 ? categorySelect.options[categorySelect.selectedIndex].text : '');
                const existing = ['title', 'description', 'theory', 'examples', 'summary']
                    .map((name) => form.elements[name]?.value?.trim() || '')
                    .filter(Boolean)
                    .join("\n\n")
                    .slice(0, 18000);

                button.disabled = true;
                setStatus('AI sedang menyusun draf materi...', 'info');

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: JSON.stringify({ topic, category, context: existing }),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (! response.ok) {
                        setStatus(data.message || 'AI belum dapat dihubungi. Coba lagi beberapa saat lagi.', 'error');
                        return;
                    }

                    const titleField = form.elements['title'];

                    if (titleField && titleField.value.trim() === '' && data.title) {
                        titleField.value = data.title;
                    }

                    fields.forEach((name) => {
                        const field = form.elements[name];

                        if (field && typeof (data.fields?.[name] ?? '') === 'string') {
                            field.value = data.fields[name] ?? '';
                        }
                    });

                    setStatus('Draf AI sudah diisi ke formulir. Periksa kembali isinya sebelum menyimpan.', 'success');
                } catch (error) {
                    setStatus('Koneksi ke layanan AI gagal. Coba lagi.', 'error');
                } finally {
                    button.disabled = false;
                }
            });
        })();
    </script>
@endsection
