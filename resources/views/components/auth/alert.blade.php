@if (session('status'))
    <div
        role="status"
        class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200"
    >
        <i data-lucide="circle-check" class="mt-0.5 size-4 shrink-0"></i>
        <p class="leading-relaxed">{{ __(session('status')) }}</p>
    </div>
@endif

@if ($errors->any())
    <div
        role="alert"
        class="mb-6 flex items-start gap-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200"
    >
        <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0"></i>
        <p class="leading-relaxed">{{ __('Periksa kembali data yang kamu masukkan, lalu coba lagi.') }}</p>
    </div>
@endif
