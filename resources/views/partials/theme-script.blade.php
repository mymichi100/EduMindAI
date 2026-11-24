<script>
    (() => {
        const key = 'edumind-theme';
        const root = document.documentElement;

        try {
            const stored = localStorage.getItem(key);
            const preference = ['light', 'dark', 'system'].includes(stored) ? stored : 'dark';
            const isLight = preference === 'light'
                || (preference === 'system' && window.matchMedia('(prefers-color-scheme: light)').matches);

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
