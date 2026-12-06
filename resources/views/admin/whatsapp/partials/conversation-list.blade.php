@props(['conversations', 'selectedId' => null])

@if ($conversations === [])
    <div class="px-2 py-4">
        <x-app.empty-state
            icon="inbox"
            title="Tidak ada percakapan"
            description="Tidak ada percakapan yang cocok dengan pencarian atau filter. Coba ubah kata kunci atau status."
        />
    </div>
@else
    <ul class="space-y-1" aria-label="Daftar percakapan WhatsApp">
        @foreach ($conversations as $conversation)
            <li>
                <x-whatsapp.conversation-item :conversation="$conversation" :active="$selectedId === $conversation['id']" />
            </li>
        @endforeach
    </ul>
@endif
