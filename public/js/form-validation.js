/* ═══════════════════════════════════════════════════════════════════════
   Inline form validation — classic POST forms (contact).
   Styles: public/css/components.css → "Form field errors".

   Declarative, on any <form data-cs-validate novalidate>:
     data-v-required="message"          empty → error
     data-v-min="20" data-v-min-msg="…"  shorter than n → error ({count} = length)
     data-v-email                        format checked by the email-validation
                                         partial (window.validateEmailField)
     data-cs-server-errors='{"name":["…"]}'  on the form: server (422) errors
                                         shown inline after the redirect.

   Submit: every field is checked, errors are shown under each one, the first
   invalid field gets focus and the request is NOT sent. The listener sits on
   document in the capture phase, so it runs before the reCAPTCHA / e-mail
   handlers bound on the form itself. After a failed attempt, fields re-check
   live as the visitor types. The server stays the authority.
   ═══════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    var uid = 0;

    // <select>s are wrapped by custom-select.js: the visible control is the
    // wrapper's trigger, so errors go under the wrapper and focus goes to it.
    function wrapper(field) {
        return field.tagName === 'SELECT' && field.closest ? field.closest('.cs-select') : null;
    }

    function errorEl(field, create) {
        var id = field.getAttribute('data-v-error-id');
        var el = id ? document.getElementById(id) : null;
        if (el || !create) return el;

        id = 'cs-err-' + (field.id || field.name || ++uid);
        el = document.createElement('p');
        el.className = 'cs-field-error';
        el.id = id;
        el.setAttribute('role', 'alert');
        el.hidden = true;
        (wrapper(field) || field).insertAdjacentElement('afterend', el);
        field.setAttribute('data-v-error-id', id);

        var described = (field.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
        if (described.indexOf(id) === -1) described.push(id);
        field.setAttribute('aria-describedby', described.join(' '));
        return el;
    }

    function mark(field, message) {
        var el = errorEl(field, true);
        el.textContent = message;
        el.hidden = false;
        field.classList.add('cs-invalid');
        field.setAttribute('aria-invalid', 'true');
        var w = wrapper(field);
        if (w) w.classList.add('is-invalid');
    }

    function unmark(field) {
        var el = errorEl(field, false);
        if (el) { el.hidden = true; el.textContent = ''; }
        field.classList.remove('cs-invalid');
        field.removeAttribute('aria-invalid');
        var w = wrapper(field);
        if (w) w.classList.remove('is-invalid');
    }

    /* Returns true when the field is valid. */
    function check(field) {
        var value = (field.value || '').trim();

        if (field.hasAttribute('data-v-required') && value === '') {
            mark(field, field.getAttribute('data-v-required'));
            return false;
        }

        var min = parseInt(field.getAttribute('data-v-min') || '0', 10);
        if (min && value !== '' && value.length < min) {
            mark(field, (field.getAttribute('data-v-min-msg') || '').replace('{count}', value.length));
            return false;
        }

        unmark(field);

        // Format / disposable domains: delegated to the e-mail partial, which
        // draws its own hint under the field.
        if (field.hasAttribute('data-v-email') && value !== '' && window.validateEmailField) {
            var fn = window.validateEmailField[field.id];
            if (typeof fn === 'function' && fn() === 'error') {
                field.classList.add('cs-invalid');
                return false;
            }
        }
        return true;
    }

    function fields(form) {
        return Array.prototype.slice.call(
            form.querySelectorAll('[data-v-required], [data-v-min], [data-v-email]')
        );
    }

    function focusFirst(form) {
        var first = form.querySelector('.cs-invalid');
        if (!first) return;
        var w = wrapper(first);
        if (w) first = w.querySelector('.cs-select__trigger') || first;
        first.focus({ preventScroll: true });
        first.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function validate(form) {
        var ok = true;
        fields(form).forEach(function (f) { if (!check(f)) ok = false; });
        return ok;
    }

    function init(form) {
        // Live re-check: only once the visitor has tried to submit, or for a
        // field that is already flagged — never nag while they first type.
        function onEdit(e) {
            var f = e.target;
            if (!f || fields(form).indexOf(f) === -1) return;
            if (form.hasAttribute('data-cs-attempted') || f.classList.contains('cs-invalid')) check(f);
        }
        form.addEventListener('input', onEdit);
        form.addEventListener('change', onEdit);
        // Leaving a field the visitor actually typed in: check it.
        form.addEventListener('focusout', function (e) {
            var f = e.target;
            if (f && fields(form).indexOf(f) !== -1 && (f.value || '').trim() !== '') check(f);
        });

        // Server-side errors (after a redirect): show them where they belong.
        var raw = form.getAttribute('data-cs-server-errors');
        if (raw) {
            var errs = null;
            try { errs = JSON.parse(raw); } catch (e) { /* ignore */ }
            if (errs) {
                Object.keys(errs).forEach(function (name) {
                    var f = form.querySelector('[name="' + name + '"]');
                    var msg = Array.isArray(errs[name]) ? errs[name][0] : errs[name];
                    if (f && msg) mark(f, msg);
                });
                form.setAttribute('data-cs-attempted', '');
                focusFirst(form);
            }
        }
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.hasAttribute || !form.hasAttribute('data-cs-validate')) return;
        form.setAttribute('data-cs-attempted', '');
        if (!validate(form)) {
            e.preventDefault();
            e.stopImmediatePropagation();
            focusFirst(form);
        }
    }, true);

    function boot() {
        Array.prototype.forEach.call(document.querySelectorAll('form[data-cs-validate]'), init);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    window.csFormValidation = { validate: validate, mark: mark, unmark: unmark, focusFirst: focusFirst };
})();
