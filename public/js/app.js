// DS Salon – small site-wide JavaScript (no inline scripts, CSP friendly).

document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.site-header');

    if (!header) {
        return;
    }

    // Add a shadow to the navbar once the user scrolls down a little.
    function updateHeaderShadow() {
        if (window.scrollY > 10) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    updateHeaderShadow();
    window.addEventListener('scroll', updateHeaderShadow, { passive: true });
});
