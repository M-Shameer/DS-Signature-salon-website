// Light/dark switch. js/theme.js already set the starting theme in <head>; here we only react to clicks.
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

document.addEventListener('DOMContentLoaded', function () {

setupThemeToggle();

document.querySelectorAll('[data-confirm]').forEach(function (button) {
    button.addEventListener('click', function (event) {
        const message = button.getAttribute('data-confirm');

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});

    console.log('Salon Admin Panel loaded successfully.');
});

document.addEventListener('submit', function(event) {
    const message = event.target.dataset.formConfirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

// Load server-approved slots for appointment creation and rescheduling.
document.querySelectorAll('[data-slot-form]').forEach(function(form) {
    const time = form.elements.start_time;
    const message = form.querySelector('[data-slot-message]');
    const button = form.querySelector('[data-load-slots]');
    ['service_id', 'package_id', 'staff_id', 'booking_date'].forEach(function(name) {
        if (!form.elements[name]) return;
        form.elements[name].addEventListener('change', function() {
            if (name === 'service_id' && this.value) form.elements.package_id.value = '';
            if (name === 'package_id' && this.value) form.elements.service_id.value = '';
            time.replaceChildren(new Option('Load times first', ''));
        });
    });
    button.addEventListener('click', async function() {
        const params = new URLSearchParams();
        ['service_id','package_id','staff_id','booking_date','booking_id'].forEach(function(name) {
            if (form.elements[name] && form.elements[name].value) params.set(name, form.elements[name].value);
        });
        time.replaceChildren(new Option('Choose a time', ''));
        message.textContent = 'Loading...';
        button.disabled = true;
        try {
            const response = await fetch(form.dataset.slotUrl + '?' + params.toString(), {headers:{Accept:'application/json'}});
            if (!response.ok) throw new Error('Unable to load times');
            const slots = await response.json();
            slots.forEach(function(slot) { const start = slot.start_time.slice(0,5); time.add(new Option(start,start)); });
            message.textContent = slots.length ? 'Choose an available time.' : 'No times available. Try another date or staff member.';
        } catch (error) { message.textContent = 'Could not load times. Check your selection and try again.'; }
        finally { button.disabled = false; }
    });
});
