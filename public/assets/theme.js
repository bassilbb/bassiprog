(() => {
  const preferenceKey = 'bassiprog-theme';
  const root = document.documentElement;
  const colorSchemePreference = window.matchMedia('(prefers-color-scheme: dark)');

  const updateToggleButtons = (theme) => {
    const nextTheme = theme === 'dark' ? 'light' : 'dark';

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      const label = button.querySelector('[data-theme-label]');

      button.setAttribute('aria-label', `Switch to ${nextTheme} mode`);
      button.setAttribute('title', `Switch to ${nextTheme} mode`);
      button.setAttribute('aria-pressed', String(theme === 'dark'));

      if (label) {
        label.textContent = theme === 'dark' ? 'Dark' : 'Light';
      }
    });
  };

  const applyTheme = (theme, persist = false) => {
    if (theme !== 'light' && theme !== 'dark') {
      return;
    }

    root.dataset.theme = theme;
    let themeColor = document.querySelector('meta[name="theme-color"]');

    if (!themeColor) {
      themeColor = document.createElement('meta');
      themeColor.name = 'theme-color';
      document.head.append(themeColor);
    }

    themeColor.setAttribute('content', theme === 'dark' ? '#09111f' : '#ffffff');
    updateToggleButtons(theme);

    if (!persist) {
      return;
    }

    root.dataset.themePreference = 'user';

    try {
      window.localStorage.setItem(preferenceKey, theme);
    } catch (error) {
      console.warn('Theme preference could not be saved to local storage.', error);
    }
  };

  applyTheme(root.dataset.theme === 'dark' ? 'dark' : 'light');

  document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
      return;
    }

    const toggle = event.target.closest('[data-theme-toggle]');

    if (!toggle) {
      return;
    }

    const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';

    root.classList.add('theme-transitioning');
    applyTheme(nextTheme, true);
    window.setTimeout(() => root.classList.remove('theme-transitioning'), 260);
  });

  colorSchemePreference.addEventListener('change', (event) => {
    if (root.dataset.themePreference === 'system') {
      applyTheme(event.matches ? 'dark' : 'light');
    }
  });
})();
