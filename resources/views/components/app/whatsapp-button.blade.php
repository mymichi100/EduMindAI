@php
    // Nomor publik CS dari konfigurasi backend (bukan phone_number_id Cloud API).
    // Hanya digit yang dipakai agar wa.me menerima format internasional.
    $number = preg_replace('/\D+/', '', (string) config('services.whatsapp.cs_number'));
    $message = trim((string) config('services.whatsapp.cs_message'));

    $href = $number !== ''
        ? 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '')
        : null;
@endphp

@if ($href !== null)
    <div
        x-data="{ shown: false }"
        x-init="window.setTimeout(() => { shown = true }, 500)"
        class="fixed bottom-5 right-4 z-30 sm:bottom-6 sm:right-6"
    >
        <a
            href="{{ $href }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="{{ __('Chat WhatsApp Customer Service') }}"
            title="{{ __('Chat WhatsApp Customer Service') }}"
            x-show="shown"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="translate-y-3 scale-90 opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            class="group relative grid size-14 place-items-center rounded-full bg-[#25D366] text-night-950 shadow-[0_18px_45px_-15px_rgba(37,211,102,0.6)] ring-1 ring-white/25 transition duration-300 hover:-translate-y-0.5 hover:bg-[#20bd5a] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/80 focus-visible:ring-offset-2 focus-visible:ring-offset-night-950 sm:size-15"
        >
            <span aria-hidden="true" class="pointer-events-none absolute -inset-1 -z-10 rounded-full bg-[#25D366]/25 blur-md transition duration-300 group-hover:bg-[#25D366]/40"></span>

            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-7 sm:size-8">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                <path d="M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.334.101 11.893c0 2.096.549 4.14 1.595 5.945L0 24l6.335-1.652a12.04 12.04 0 0 0 5.71 1.447h.006c6.585 0 11.946-5.336 11.949-11.896 0-3.176-1.24-6.165-3.495-8.411zM12.05 21.785h-.004a9.9 9.9 0 0 1-5.031-1.375l-.361-.214-3.741.98 1.002-3.642-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.002-5.45 4.455-9.885 9.933-9.885a9.87 9.87 0 0 1 7.02 2.9 9.78 9.78 0 0 1 2.9 6.98c-.002 5.45-4.455 9.89-9.973 9.89z" />
            </svg>

            <span
                aria-hidden="true"
                class="pointer-events-none absolute right-full top-1/2 mr-3 hidden -translate-y-1/2 whitespace-nowrap rounded-lg border border-white/10 bg-night-800/95 px-3 py-1.5 text-xs font-medium text-ink opacity-0 shadow-[0_12px_30px_-12px_rgba(0,0,0,0.9)] backdrop-blur transition duration-200 group-hover:opacity-100 group-focus-visible:opacity-100 sm:block"
            >
                {{ __('Chat dengan Customer Service') }}
            </span>
        </a>
    </div>
@endif
