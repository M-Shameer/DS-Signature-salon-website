// Booking form: one step at a time, with Next/Back and a progress bar.
// DESIGN ONLY: nothing is sent yet (time slots, price and saving come in C4).

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('booking-form');

    if (!form) {
        return;
    }

    var steps = form.querySelectorAll('.booking-step');
    var backButton = form.querySelector('.js-back');
    var nextButton = form.querySelector('.js-next');
    var submitButton = form.querySelector('.js-submit');
    var progress = document.querySelector('.booking-progress');
    var current = 0;

    // We check one step at a time ourselves, so hidden steps do not block the form.
    form.noValidate = true;
    progress.hidden = false;

    function showStep(index) {
        current = index;

        steps.forEach(function (step, i) {
            step.hidden = i !== index;
        });

        var isLast = index === steps.length - 1;
        backButton.hidden = index === 0;
        nextButton.hidden = isLast;
        submitButton.hidden = !isLast;

        document.getElementById('step-label').textContent =
            'Step ' + (index + 1) + ' of ' + steps.length + ': ' + steps[index].dataset.title;

        var bar = progress.querySelector('.progress-bar');
        bar.style.width = ((index + 1) / steps.length) * 100 + '%';
        progress.querySelector('.progress').setAttribute('aria-valuenow', index + 1);
    }

    // Show the browser's own error bubble for the first wrong field in the step.
    function stepIsValid() {
        var fields = steps[current].querySelectorAll('input, textarea');

        for (var i = 0; i < fields.length; i++) {
            if (!fields[i].checkValidity()) {
                fields[i].reportValidity();
                return false;
            }
        }

        return true;
    }

    function goTo(index) {
        showStep(index);
        // Move keyboard and screen reader users to the new step.
        steps[index].querySelector('legend').focus();
    }

    // Only show stylists who can do the chosen service or package.
    function updateStaffOptions() {
        var item = form.querySelector('input[name="item"]:checked');

        if (!item) {
            return;
        }

        var allowed = item.dataset.staff.split(' ');
        var wasReset = false;

        form.querySelectorAll('input[name="staff"]').forEach(function (radio) {
            var canDoIt = radio.value === '' || allowed.indexOf(radio.value) !== -1;
            radio.closest('.choice').hidden = !canDoIt;
            radio.disabled = !canDoIt;

            if (!canDoIt && radio.checked) {
                radio.checked = false;
                wasReset = true;
            }
        });

        if (wasReset) {
            form.querySelector('input[name="staff"][value=""]').checked = true;
        }

        form.querySelector('.js-staff-note').hidden = !wasReset;
    }

    // Write text into the summary. textContent never runs HTML (safe against XSS).
    function setSummary(key, text, emptyText) {
        form.querySelectorAll('[data-summary="' + key + '"]').forEach(function (element) {
            element.textContent = text || emptyText;
        });
    }

    function checkedData(name, key) {
        var radio = form.querySelector('input[name="' + name + '"]:checked');
        return radio ? radio.dataset[key] : '';
    }

    function updateSummary() {
        setSummary('item', checkedData('item', 'name'), 'Not chosen');
        setSummary('price', checkedData('item', 'price'), 'Not chosen');
        setSummary('staff', checkedData('staff', 'name'), 'Not chosen');
        setSummary('date', checkedData('booking_date', 'name'), 'Not chosen');
        setSummary('time', checkedData('start_time', 'name'), 'Not chosen');
        setSummary('name', form.elements.name.value, 'Not entered');
        setSummary('phone', form.elements.phone.value, 'Not entered');
        setSummary('email', form.elements.email.value, 'Not entered');
    }

    nextButton.addEventListener('click', function () {
        if (stepIsValid()) {
            goTo(current + 1);
        }
    });

    backButton.addEventListener('click', function () {
        goTo(current - 1);
    });

    form.addEventListener('change', function (event) {
        if (event.target.name === 'item') {
            updateStaffOptions();
        }

        updateSummary();
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (!stepIsValid()) {
            return;
        }

        // Pressing Enter on an earlier step moves forward instead of submitting.
        if (current < steps.length - 1) {
            goTo(current + 1);
            return;
        }

        form.querySelector('.js-coming-soon-message').hidden = false;
    });

    updateStaffOptions();
    updateSummary();
    showStep(0);
});
