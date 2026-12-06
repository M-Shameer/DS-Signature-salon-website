// Sets light or dark mode BEFORE the page is drawn, so there is no flash of the wrong colours.
// Loaded in <head> without "defer" on purpose (it is tiny). The toggle button is wired in app.js.
// Order: the visitor's saved choice -> otherwise the device setting (prefers-color-scheme).
(function () {
    var saved = null;

    try {
        saved = localStorage.getItem('theme');
    } catch (error) {
        // Storage can be blocked (private mode, strict settings): just use the device setting.
    }

    var theme = saved;
    if (theme !== 'light' && theme !== 'dark') {
        theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    document.documentElement.setAttribute('data-bs-theme', theme);
})();
