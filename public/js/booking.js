// Booking form: one step at a time, with Next/Back and a progress bar.
// Free times and the promo code price come from the server with fetch().
// The browser never sends a price: the server works it out again when the form is sent.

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
    // The red "Please check your booking" box (only there after the server sent the form back).
    var errorBox = document.querySelector('.js-booking-errors');
    var slotsBox = form.querySelector('.js-slots');
    var slotsStatus = form.querySelector('.js-slots-status');
    var applyButton = form.querySelector('.js-apply-code');
    var promoInput = form.elements.promo_code;
    var promoMessage = document.getElementById('promo-message');
    // The time chosen before the form came back with an error (picked again if still free).
    var oldTime = slotsBox.dataset.oldTime;
    // Counts slot requests, so an old answer that arrives late is ignored.
    var slotRequest = 0;
    // true only when "Apply" accepted the code that is in the box right now.
    var codeAccepted = false;
    var current = 0;
    // true when the stylist came from "Book with {name}" (?staff=) and can do the chosen item:
    // then the stylist step is skipped and the date step shows "Stylist: {name} — Change".
    var skipStaffStep = !errorBox && staffChosen();

    // We check one step at a time ourselves, so hidden steps do not block the form.
    form.noValidate = true;
    progress.hidden = false;

    // ---------- Steps ----------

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

        updateErrorBox();
    }

    // ---------- Errors sent back by the server ----------

    function stepHasServerError(index) {
        return steps[index].querySelector('.invalid-feedback') !== null;
    }

    // Show the red box only on a step that still has a server error.
    function updateErrorBox() {
        if (errorBox) {
            errorBox.hidden = !stepHasServerError(current);
        }
    }

    // The visitor changed a field, so its old server error no longer applies: remove it.
    function clearServerError(field) {
        var names = [field.name];

        // The service/package radios also carry the errors for service_id and package_id.
        if (field.name === 'item') {
            names.push('service_id', 'package_id');
        }

        names.forEach(function (name) {
            var message = document.getElementById(name + '-error');

            if (message) {
                message.remove();
            }
        });

        field.classList.remove('is-invalid');
        field.removeAttribute('aria-invalid');
        updateErrorBox();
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

        // The time step has no radios until the times are loaded, so check it separately.
        if (steps[current].contains(slotsBox) && !checked('start_time')) {
            slotsStatus.textContent = 'Please choose a time.';
            return false;
        }

        // Step 5: a promo code must be accepted by "Apply", or the box must be empty.
        if (steps[current].contains(promoInput) && promoInput.value.trim() !== '' && !codeAccepted) {
            showPromoError('Your promo code is not applied. Press Apply, change the code, or clear the box to continue.');
            promoInput.focus();
            return false;
        }

        return true;
    }

    // Step 1 → step 3 when the stylist step is skipped, otherwise the next step.
    function nextIndex() {
        return current === 0 && skipStaffStep ? 2 : current + 1;
    }

    // Step 3 → step 1 when the stylist step was skipped, otherwise the step before.
    function previousIndex() {
        return current === 2 && skipStaffStep ? 0 : current - 1;
    }

    function goTo(index) {
        showStep(index);
        // Move keyboard and screen reader users to the new step.
        steps[index].querySelector('legend').focus();
    }

    // After the server sent the form back, open the first step that has an error.
    function firstStepWithError() {
        for (var i = 0; i < steps.length; i++) {
            if (steps[i].querySelector('.invalid-feedback')) {
                return i;
            }
        }

        return 0;
    }

    // ---------- Helpers ----------

    function checked(name) {
        return form.querySelector('input[name="' + name + '"]:checked');
    }

    // A real stylist is chosen (not "Any stylist").
    function staffChosen() {
        var radio = checked('staff_id');
        return radio !== null && radio.value !== '';
    }

    function checkedData(name, key) {
        var radio = checked(name);
        return radio ? radio.dataset[key] : '';
    }

    // "service:3" → { type: 'service', id: '3' }
    function chosenItem() {
        var radio = checked('item');

        if (!radio) {
            return null;
        }

        var parts = radio.value.split(':');
        return { type: parts[0], id: parts[1] };
    }

    // "13:30" → "1:30 pm" (New Zealand style).
    function formatTime(time) {
        var parts = time.split(':');
        var hour = parseInt(parts[0], 10);
        var suffix = hour >= 12 ? 'pm' : 'am';
        var hour12 = hour % 12 === 0 ? 12 : hour % 12;

        return hour12 + ':' + parts[1] + ' ' + suffix;
    }

    function money(amount) {
        return '$' + Number(amount).toFixed(2);
    }

    // GET a JSON route. Rejects when the server answers with an error (422, 429, 500 …).
    function getJson(url, params) {
        return fetch(url + '?' + params.toString(), {
            headers: { Accept: 'application/json' },
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Request failed');
            }

            return response.json();
        });
    }

    // ---------- Step 2: stylists ----------

    // Only show stylists who can do the chosen service or package.
    function updateStaffOptions() {
        var item = checked('item');

        if (!item) {
            return;
        }

        var allowed = item.dataset.staff.split(' ');
        var wasReset = false;

        form.querySelectorAll('input[name="staff_id"]').forEach(function (radio) {
            var canDoIt = radio.value === '' || allowed.indexOf(radio.value) !== -1;
            radio.closest('.choice').hidden = !canDoIt;
            radio.disabled = !canDoIt;

            if (!canDoIt && radio.checked) {
                radio.checked = false;
                wasReset = true;
            }
        });

        if (wasReset) {
            form.querySelector('input[name="staff_id"][value=""]').checked = true;
            // The chosen stylist cannot do it, so the visitor must see the stylist step.
            skipStaffStep = false;
        }

        form.querySelector('.js-staff-note').hidden = !wasReset;
        form.querySelector('.js-selected-staff').hidden = !skipStaffStep;
    }

    // ---------- Step 4: free times ----------

    function loadSlots() {
        var item = chosenItem();
        var date = checked('booking_date');

        slotsBox.replaceChildren();

        if (!item || !date) {
            slotsStatus.textContent = 'Choose a service and a date to see the free times.';
            return;
        }

        var params = new URLSearchParams();
        params.append('date', date.value);
        params.append(item.type + '_id', item.id);

        var staff = checked('staff_id');

        if (staff && staff.value !== '') {
            params.append('staff_id', staff.value);
        }

        slotRequest++;
        var thisRequest = slotRequest;
        slotsStatus.textContent = 'Loading free times…';
        slotsBox.setAttribute('aria-busy', 'true');

        getJson(slotsBox.dataset.url, params)
            .then(function (data) {
                if (thisRequest === slotRequest) {
                    showSlots(data.slots);
                }
            })
            .catch(function () {
                if (thisRequest === slotRequest) {
                    slotsStatus.textContent = 'Sorry, we could not load the times. Please try again, or phone us.';
                }
            })
            .finally(function () {
                slotsBox.removeAttribute('aria-busy');
            });
    }

    // Build one radio per free time. createElement + textContent never run HTML (safe against XSS).
    function showSlots(slots) {
        if (slots.length === 0) {
            slotsStatus.textContent = 'No times left on this day. Please choose another date.';
            updateSummary();
            return;
        }

        slotsStatus.textContent = slots.length + ' free times. Please choose one.';

        slots.forEach(function (time) {
            var label = document.createElement('label');
            label.className = 'choice';

            var radio = document.createElement('input');
            radio.type = 'radio';
            radio.className = 'form-check-input';
            radio.name = 'start_time';
            radio.value = time;
            radio.required = true;
            radio.dataset.name = formatTime(time);
            radio.checked = time === oldTime;

            var text = document.createElement('span');
            text.textContent = formatTime(time);

            label.append(radio, text);
            slotsBox.append(label);
        });

        oldTime = '';
        updateSummary();
    }

    // ---------- Step 5: price and promo code ----------

    // Show the price of the chosen item (display only) and hide any old discount.
    function showBasePrice() {
        var price = checkedData('item', 'price');
        setSummary('original', price, 'Not chosen');
        setSummary('final', price, 'Not chosen');
        setDiscount(0);
    }

    function setDiscount(amount) {
        form.querySelectorAll('.js-discount-row').forEach(function (element) {
            element.hidden = amount <= 0;
        });
        setSummary('discount', '−' + money(amount), '');
    }

    // A normal message under the promo box (green text not needed: the words say it).
    function showPromoMessage(text) {
        promoInput.classList.remove('is-invalid');
        promoInput.removeAttribute('aria-invalid');
        promoMessage.classList.remove('text-danger');
        promoMessage.textContent = text;
    }

    // A problem with the code: red box border and red text (Bootstrap's is-invalid).
    function showPromoError(text) {
        promoInput.classList.add('is-invalid');
        promoInput.setAttribute('aria-invalid', 'true');
        promoMessage.classList.add('text-danger');
        promoMessage.textContent = text;
    }

    function applyCode() {
        var item = chosenItem();
        var code = promoInput.value.trim();

        if (!item) {
            showPromoError('Please choose a service or package first.');
            return;
        }

        if (code === '') {
            showPromoMessage('Please type a promo code first.');
            return;
        }

        var params = new URLSearchParams();
        params.append(item.type + '_id', item.id);
        params.append('code', code);

        showPromoMessage('Checking your code…');
        applyButton.disabled = true;

        getJson(applyButton.dataset.url, params)
            .then(function (data) {
                codeAccepted = data.code_applied;
                // Keep the word "From" for a starting price.
                var from = checkedData('item', 'priceFrom') || '';
                setSummary('original', from + money(data.original), '');
                setSummary('final', from + money(data.final), '');
                setDiscount(data.discount);

                if (codeAccepted) {
                    showPromoMessage(data.message + ' You save ' + money(data.discount) + '.');
                } else {
                    showPromoError(data.message + ' Change the code or clear the box to continue.');
                }
            })
            .catch(function () {
                codeAccepted = false;
                showPromoError('Sorry, we could not check this code. Use letters, numbers and hyphens only.');
            })
            .finally(function () {
                applyButton.disabled = false;
            });
    }

    // The code in the box is new or changed, so it is not accepted yet.
    function resetCode(text) {
        codeAccepted = false;
        showBasePrice();
        showPromoMessage(text);
    }

    // ---------- Summary ----------

    // Write text into the summary. textContent never runs HTML (safe against XSS).
    function setSummary(key, text, emptyText) {
        form.querySelectorAll('[data-summary="' + key + '"]').forEach(function (element) {
            element.textContent = text || emptyText;
        });
    }

    function updateSummary() {
        setSummary('item', checkedData('item', 'name'), 'Not chosen');
        setSummary('staff', checkedData('staff_id', 'name'), 'Not chosen');
        setSummary('date', checkedData('booking_date', 'name'), 'Not chosen');
        setSummary('time', checkedData('start_time', 'name'), 'Not chosen');
        setSummary('name', form.elements.name.value, 'Not entered');
        setSummary('phone', form.elements.phone.value, 'Not entered');
        setSummary('email', form.elements.email.value, 'Not entered');
    }

    // ---------- Events ----------

    nextButton.addEventListener('click', function () {
        if (stepIsValid()) {
            goTo(nextIndex());
        }
    });

    backButton.addEventListener('click', function () {
        goTo(previousIndex());
    });

    // "Change" next to the preselected service or package: back to step 1.
    form.querySelector('.js-change-item').addEventListener('click', function () {
        goTo(0);
    });

    // "Change" next to the preselected stylist: show the stylist step again (no more skipping).
    form.querySelector('.js-change-staff').addEventListener('click', function () {
        skipStaffStep = false;
        form.querySelector('.js-selected-staff').hidden = true;
        goTo(1);
    });

    applyButton.addEventListener('click', applyCode);

    // Enter inside the promo code box checks the code (instead of going to the next step).
    promoInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            applyCode();
        }
    });

    // Coming back with the browser's Back button: make the button usable again.
    window.addEventListener('pageshow', function () {
        submitButton.disabled = false;
    });

    // A changed code is not checked yet, so go back to the normal price.
    promoInput.addEventListener('input', function () {
        resetCode(promoInput.value.trim() ? 'Press Apply to check your code.' : '');
    });

    // Typing in a text field: its old server error disappears.
    form.addEventListener('input', function (event) {
        clearServerError(event.target);
    });

    form.addEventListener('change', function (event) {
        var name = event.target.name;

        clearServerError(event.target);

        if (name === 'item') {
            updateStaffOptions();
            resetCode(promoInput.value.trim() ? 'Press Apply to check your code for this choice.' : '');
        }

        // A new service, stylist or date can change which times are free.
        if (name === 'item' || name === 'staff_id' || name === 'booking_date') {
            loadSlots();
        }

        updateSummary();
    });

    form.addEventListener('submit', function (event) {
        if (!stepIsValid()) {
            event.preventDefault();
            return;
        }

        // Pressing Enter on an earlier step moves forward instead of sending the form.
        if (current < steps.length - 1) {
            event.preventDefault();
            goTo(nextIndex());
            return;
        }

        // Stop a double click from sending the booking twice.
        submitButton.disabled = true;
    });

    updateStaffOptions();
    showBasePrice();
    updateSummary();
    loadSlots();

    // Back from the server with a promo code in the box: check it again, so the price is right.
    if (promoInput.value.trim() !== '' && chosenItem()) {
        applyCode();
    }

    // Back from the server with errors: open the step with the first error.
    if (document.querySelector('.js-booking-errors')) {
        showStep(firstStepWithError());
    } else if (chosenItem()) {
        // Opened from "Book this" (?service= or ?package=): the choice is made, so start on the stylist step,
        // or on the date step when "?staff=" also chose a stylist who can do it.
        form.querySelector('.js-selected-item').hidden = false;
        showStep(skipStaffStep ? 2 : 1);
    } else {
        showStep(0);
    }
});
