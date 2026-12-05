// DIS Signature – small site-wide JavaScript (no inline scripts, CSP friendly).

document.addEventListener('DOMContentLoaded', function () {
    setupHeaderShadow();
    setupCopyButtons();
    setupCategoryFilter();
});

// Add a shadow to the navbar once the user scrolls down a little.
function setupHeaderShadow() {
    var header = document.querySelector('.site-header');

    if (!header) {
        return;
    }

    function updateHeaderShadow() {
        if (window.scrollY > 10) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    updateHeaderShadow();
    window.addEventListener('scroll', updateHeaderShadow, { passive: true });
}

// "Copy" buttons on offer cards: copy the promo code to the clipboard.
// Button markup: <button class="js-copy-code" data-code="WELCOME20"><span class="js-copy-label">Copy</span></button>
function setupCopyButtons() {
    var buttons = document.querySelectorAll('.js-copy-code');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var label = button.querySelector('.js-copy-label');
            var code = button.dataset.code;

            // The Clipboard API only works on https (or localhost).
            if (!navigator.clipboard) {
                label.textContent = 'Copy not supported';
                return;
            }

            navigator.clipboard
                .writeText(code)
                .then(function () {
                    label.textContent = 'Copied!';
                })
                .catch(function () {
                    label.textContent = 'Copy failed';
                })
                .finally(function () {
                    // Put the original text back after 2 seconds.
                    setTimeout(function () {
                        label.textContent = 'Copy';
                    }, 2000);
                });
        });
    });
}

// Category filter (services and gallery pages).
// Controls: .js-filter with data-filter="all" or a category slug.
// Items to show/hide: any element with data-category="slug".
function setupCategoryFilter() {
    var controls = document.querySelectorAll('.js-filter');
    var items = document.querySelectorAll('[data-category]');

    if (controls.length === 0) {
        return;
    }

    function showCategory(slug) {
        items.forEach(function (item) {
            item.hidden = slug !== 'all' && item.dataset.category !== slug;
        });

        controls.forEach(function (control) {
            var isActive = control.dataset.filter === slug;
            // Buttons use aria-pressed, links use aria-current.
            var attribute = control.tagName === 'BUTTON' ? 'aria-pressed' : 'aria-current';

            control.classList.toggle('active', isActive);
            control.setAttribute(attribute, isActive ? 'true' : 'false');
        });
    }

    controls.forEach(function (control) {
        control.addEventListener('click', function (event) {
            event.preventDefault();
            showCategory(control.dataset.filter);
        });
    });

    // Open the page already filtered, e.g. /services#hair-colouring
    var wanted = window.location.hash.replace('#', '');

    controls.forEach(function (control) {
        if (control.dataset.filter === wanted) {
            showCategory(wanted);
        }
    });
}
