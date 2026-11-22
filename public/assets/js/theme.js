(() => {
    const STORAGE_KEY = 'theme';
    const root = document.documentElement;
    const toggleButton = document.querySelector('[data-theme-toggle]');

    if (!toggleButton) {
        return;
    }

    function getCurrentTheme() {
        const attr = root.getAttribute('data-theme');
        if (attr === 'dark' || attr === 'light') {
            return attr;
        }
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme, persist) {
        root.setAttribute('data-theme', theme);

        const isDark = theme === 'dark';
        toggleButton.setAttribute('aria-pressed', String(isDark));
        toggleButton.textContent = isDark ? 'Tryb jasny' : 'Tryb ciemny';

        if (persist) {
            try {
                localStorage.setItem(STORAGE_KEY, theme);
            } catch (e) {
                // Ignorujemy brak dostępu do localStorage (np. tryb prywatny)
            }
        }
    }

    applyTheme(getCurrentTheme(), false);

    toggleButton.addEventListener('click', () => {
        const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme, true);
    });
})();
