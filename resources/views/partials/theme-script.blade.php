@php
    $accountTheme = auth()->user()?->preference?->theme;
@endphp
<script>
    (() => {
        const key = 'edumind-theme';
        const root = document.documentElement;
        const accountTheme = {{ \Illuminate\Support\Js::from(in_array($accountTheme, ['light', 'dark', 'system'], true) ? $accountTheme : null) }};

        try {
            const stored = localStorage.getItem(key);
            const preference = accountTheme
                || (['light', 'dark', 'system'].includes(stored) ? stored : 'dark');
            const isLight = preference === 'light'
                || (preference === 'system' && window.matchMedia('(prefers-color-scheme: light)').matches);

            if (accountTheme && stored !== accountTheme) {
                localStorage.setItem(key, accountTheme);
            }

            root.classList.toggle('light', isLight);
            root.classList.toggle('dark', !isLight);
            root.style.colorScheme = isLight ? 'light' : 'dark';

            document.querySelector('meta[name="theme-color"]')
                ?.setAttribute('content', isLight ? '#F4F5FA' : '#0B1120');
        } catch (error) {
            root.classList.add('dark');
        }
    })();
</script>
