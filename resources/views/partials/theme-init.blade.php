<link rel="icon" href="{{ asset('assets/images/brand/bassiprofaviconlogo.png') }}" type="image/png" />
<script>
  (() => {
    const preferenceKey = 'bassiprog-theme';
    let savedTheme = null;

    try {
      savedTheme = window.localStorage.getItem(preferenceKey);
    } catch (error) {
      console.warn('Theme preference could not be read from local storage.', error);
    }

    const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    document.documentElement.dataset.theme = hasSavedTheme ? savedTheme : (systemPrefersDark ? 'dark' : 'light');
    document.documentElement.dataset.themePreference = hasSavedTheme ? 'user' : 'system';
  })();
</script>
<script src="{{ asset('assets/theme.js') }}" defer></script>
