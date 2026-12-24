// DS Signature – small site-wide JavaScript (no inline scripts, CSP friendly).

document.addEventListener('DOMContentLoaded', function () {
    setupThemeToggle();
    setupHeaderShadow();
    setupMenuEscape();
    setupCopyButtons();
    setupCategoryFilter();
    setupConfirmForms();
    setupSubmitOnce();
    setupLightbox();
    setupScrollReveal();
});

// Sun/moon button in the navbar: switches light <-> dark and remembers the choice.
// js/theme.js already set the starting theme in <head>; here we only react to clicks.
function setupThemeToggle() {
    var button = document.getElementById('themeToggle');
    var root = document.documentElement;

    if (!button) {
        return;
    }

    // aria-pressed="true" tells screen readers that dark mode is on.
    function showState() {
        var isDark = root.getAttribute('data-bs-theme') === 'dark';
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    }

    button.addEventListener('click', function () {
        var newTheme = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', newTheme);
        showState();

        try {
            localStorage.setItem('theme', newTheme);
        } catch (error) {
            // Storage blocked: the theme still changes, it is just not remembered.
        }
    });

    showState();
    button.hidden = false;
}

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

// Keyboard users can close the open mobile menu with the Escape key.
function setupMenuEscape() {
    var menu = document.getElementById('mainMenu');
    var toggler = document.querySelector('.navbar-toggler');

    if (!menu || !toggler) {
        return;
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && menu.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(menu).hide();
            toggler.focus();
        }
    });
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

// Forms that do something that cannot be undone (e.g. cancel a booking) ask first.
// The question is in the form's data-confirm attribute.
function setupConfirmForms() {
    document.querySelectorAll('.js-confirm').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

// Contact and review forms: disable the submit button after the first click,
// so a double click cannot send the same message or review twice.
function setupSubmitOnce() {
    document.querySelectorAll('.js-submit-once').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            // A form stopped by another handler (e.g. a confirm box) stays usable.
            if (event.defaultPrevented) {
                return;
            }

            form.querySelectorAll('button[type="submit"]').forEach(function (button) {
                button.disabled = true;
                button.setAttribute('aria-disabled', 'true');
            });
        });
    });
}

// Gallery lightbox: copy the clicked tile's title and tone into the Bootstrap modal.
function setupLightbox() {
    var modal = document.getElementById('lightbox');

    if (!modal) {
        return;
    }

    var title = modal.querySelector('.modal-title');
    var picture = modal.querySelector('.lightbox-picture');
    var photo = modal.querySelector('.lightbox-photo');

    modal.addEventListener('show.bs.modal', function (event) {
        var tile = event.relatedTarget;
        var hasPhoto = Boolean(tile.dataset.src);

        title.textContent = tile.dataset.title;
        picture.className = 'lightbox-picture gallery-tone-' + tile.dataset.tone;

        // A real photo: show it large, with the title as its description.
        photo.hidden = !hasPhoto;
        picture.hidden = hasPhoto;

        if (hasPhoto) {
            photo.src = tile.dataset.src;
            photo.alt = tile.dataset.title;
        } else {
            photo.removeAttribute('src');
        }
    });
}

// Gentle fade-in for sections as they scroll onto the screen.
// Off when the user asks for less motion. Without JavaScript every section is simply visible.
function setupScrollReveal() {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        return;
    }

    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    // Each section fades in only once.
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px' }
    );

    document.querySelectorAll('main .section').forEach(function (section) {
        // Sections already on the screen stay as they are (no flash when the page opens).
        if (section.getBoundingClientRect().top < window.innerHeight) {
            return;
        }

        section.classList.add('reveal');
        observer.observe(section);
    });
}
