<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $summary->title }}</title>
    <style>
        @page {
            margin: 34px 40px 42px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #1f2937;
            font-size: 11px;
            line-height: 1.6;
        }

        .brand {
            color: #6d28d9;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        h1 {
            margin: 6px 0 4px;
            font-size: 22px;
            line-height: 1.3;
            color: #111827;
        }

        .meta {
            color: #6b7280;
            font-size: 10px;
            margin-bottom: 14px;
        }

        .meta span {
            margin-right: 10px;
        }

        .rule {
            border-top: 2px solid #7c3aed;
            margin: 12px 0 18px;
        }

        h2 {
            font-size: 13px;
            margin: 18px 0 8px;
            color: #5b21b6;
            page-break-after: avoid;
        }

        p {
            margin: 0 0 8px;
        }

        ol, ul {
            margin: 0 0 8px 18px;
            padding: 0;
        }

        li {
            margin-bottom: 5px;
        }

        .box {
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .term {
            font-weight: bold;
            color: #111827;
        }

        .concept-title {
            font-weight: bold;
            color: #111827;
            margin-bottom: 2px;
        }

        .conclusion {
            border-left: 4px solid #7c3aed;
            background: #f5f3ff;
            padding: 10px 12px;
        }

        .footer {
            margin-top: 24px;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
            color: #9ca3af;
            font-size: 8.5px;
            text-align: center;
        }

        .muted {
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="brand">EduMindAI &middot; Rangkuman AI</div>
    <h1>{{ $summary->title }}</h1>
    <div class="meta">
        <span>Mata pelajaran: {{ $summary->subject }}</span>
        <span>Panjang: {{ $summary->lengthLabel() }}</span>
        <span>Dibuat: {{ $summary->created_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }}</span>
    </div>

    <div class="rule"></div>

    <h2>{{ __('Ringkasan Umum') }}</h2>
    <p>{{ $summary->summary ?: 'Informasi ini tidak tersedia dalam materi.' }}</p>

    <h2>{{ __('Poin-Poin Penting') }}</h2>
    @if (count((array) $summary->key_points) > 0)
        <ol>
            @foreach ($summary->key_points as $point)
                <li>{{ $point }}</li>
            @endforeach
        </ol>
    @else
        <p class="muted">{{ __('AI tidak menemukan poin penting yang bisa dipisahkan dari materi ini.') }}</p>
    @endif

    <h2>{{ __('Penjelasan Konsep Utama') }}</h2>
    @if (count((array) $summary->concepts) > 0)
        @foreach ($summary->concepts as $concept)
            <div class="box">
                <div class="concept-title">{{ $concept['title'] ?? 'Konsep' }}</div>
                <div>{{ $concept['explanation'] ?? '' }}</div>
            </div>
        @endforeach
    @else
        <p class="muted">{{ __('Tidak ada konsep khusus yang dijelaskan dalam materi.') }}</p>
    @endif

    <h2>{{ __('Istilah Penting') }}</h2>
    @if (count((array) $summary->terms) > 0)
        <ul>
            @foreach ($summary->terms as $term)
                <li><span class="term">{{ $term['term'] ?? '' }}</span>: {{ $term['definition'] ?? '' }}</li>
            @endforeach
        </ul>
    @else
        <p class="muted">{{ __('Tidak ada istilah khusus dalam materi ini.') }}</p>
    @endif

    <h2>{{ __('Kesimpulan') }}</h2>
    <div class="conclusion">
        {{ $summary->conclusion ?: 'Informasi ini tidak tersedia dalam materi.' }}
    </div>

    <div class="footer">
        {{ __('Dibuat otomatis oleh EduMindAI berdasarkan materi yang diberikan pengguna. Periksa kembali bagian yang penting.') }}
    </div>
</body>
</html>
