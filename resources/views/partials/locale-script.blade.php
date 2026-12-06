@php
    $jsTranslations = [];
    $translationPath = lang_path('en.json');

    if (app()->getLocale() === 'en' && is_file($translationPath)) {
        $jsTranslations = json_decode((string) file_get_contents($translationPath), true) ?: [];
    }
@endphp
<script>
    window.EduMindLocale = @json(app()->getLocale());
    window.EduMindTranslations = @json($jsTranslations);
    window.__t = (text) => window.EduMindTranslations?.[text] ?? text;
</script>
