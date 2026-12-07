// Runs in <head> so the saved theme applies before first paint.
(function () {
    try {
        var saved = localStorage.getItem('slms-theme');
        var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    } catch (e) { /* storage unavailable: keep the light theme */ }
})();
