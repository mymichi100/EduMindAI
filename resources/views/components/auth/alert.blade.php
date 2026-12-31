@if (session('status'))
    <div
        role="status"
        class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200"
    >
        <i data-lucide="circle-check" class="mt-0.5 size-4 shrink-0"></i>
        <p class="min-w-0 flex-1 break-words leading-relaxed">{{ __(session('status')) }}</p>
    </div>
@endif

@if (session('warning'))
    <div
        role="status"
        class="mb-6 flex items-start gap-3 rounded-xl border border-amber-300/25 bg-amber-400/10 px-4 py-3 text-sm text-amber-100"
    >
        <i data-lucide="triangle-alert" class="mt-0.5 size-4 shrink-0"></i>
        <p class="min-w-0 flex-1 break-words leading-relaxed">{{ __(session('warning')) }}</p>
    </div>
@endif

@if ($errors->any())
    <div
        role="alert"
        class="mb-6 flex items-start gap-3 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200"
    >
        <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0"></i>
        <div class="min-w-0 flex-1 break-words leading-relaxed">
            @if ($errors->count() === 1)
                <p>{{ __($errors->first()) }}</p>
            @else
                <p class="font-medium">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ __($error) }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endif
