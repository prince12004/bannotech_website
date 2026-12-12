/* Enquiry + newsletter forms: validation, AJAX submit and result dialog */
(function () {
    'use strict';

    var modal = document.getElementById('leadModal');
    var lastFocus = null;

    function showModal(ok, message, title) {
        lastFocus = document.activeElement;
        modal.classList.toggle('is-error', !ok);
        modal.querySelector('h3').textContent = title || (ok ? 'Message Sent!' : 'Not Sent');
        modal.querySelector('p').textContent = message;
        modal.querySelector('.lead-modal__icon span').className = ok ? 'fas fa-check' : 'fas fa-exclamation';
        modal.hidden = false;
        modal.querySelector('.lead-modal__ok').focus();
    }
    function closeModal() {
        modal.hidden = true;
        if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
    }
    modal.addEventListener('click', function (e) { if (e.target.closest('[data-close]')) { closeModal(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) { closeModal(); } });

    var rules = {
        name: function (v) { return v.length < 2 ? 'Please enter your name.' : ''; },
        email: function (v) { return !v ? 'Please enter your email.' : (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? '' : 'Please enter a valid email address.'); },
        phone: function (v, required) {
            if (!v) { return required ? 'Please enter your phone number.' : ''; }
            var digits = v.replace(/\D/g, '').length;
            return /^\+?[0-9\s().\-]{7,30}$/.test(v) && digits >= 7 && digits <= 15 ? '' : 'Please enter a valid phone number.';
        },
        subject: function (v, required) { return required && !v ? 'Please enter a subject.' : ''; },
        message: function (v) { return v.length < 3 ? 'Please write your message.' : ''; }
    };

    function setError(field, text) {
        var holder = field.parentNode;
        var note = holder.querySelector('.field-error');
        if (!note) {
            note = document.createElement('small');
            note.className = 'field-error';
            holder.appendChild(note);
        }
        var old = holder.querySelector('.error_message');
        if (old) { old.textContent = ''; }
        note.textContent = text;
        field.setAttribute('aria-invalid', text ? 'true' : 'false');
    }

    function validate(form) {
        var first = null;
        var short = /^(chat|sidebar)$/.test((form.querySelector('[name="source"]') || {}).value || '');
        Object.keys(rules).forEach(function (name) {
            var field = form.querySelector('[name="' + name + '"]');
            if (!field) { return; }
            var text = rules[name](field.value.trim(), name === 'phone' || !short);
            setError(field, text);
            if (text && !first) { first = field; }
        });
        if (first) { first.focus(); }
        return !first;
    }

    function send(form, done) {
        var button = form.querySelector('[type="submit"]');
        button.disabled = true;
        form.classList.add('is-sending');
        fetch(form.getAttribute('action'), {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (response) {
            return response.json().catch(function () {
                return { ok: false, message: response.status === 403 ? 'Your session expired. Please refresh the page and try again.' : 'Something went wrong. Please try again.' };
            });
        }).then(done).catch(function () {
            done({ ok: false, message: 'We could not reach the server. Please check your connection and try again.' });
        }).then(function () {
            button.disabled = false;
            form.classList.remove('is-sending');
        });
    }

    document.querySelectorAll('.js-lead-form').forEach(function (form) {
        form.addEventListener('input', function (e) {
            if (e.target.getAttribute('aria-invalid') === 'true') { setError(e.target, ''); }
        });
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!validate(form)) { return; }
            send(form, function (result) {
                if (result.ok) {
                    form.reset();
                    showModal(true, result.message);
                    return;
                }
                var errors = result.errors || {};
                var names = Object.keys(errors);
                names.forEach(function (name) {
                    var field = form.querySelector('[name="' + name + '"]');
                    if (field) { setError(field, errors[name]); }
                });
                if (!names.length) { showModal(false, result.message); }
            });
        });
    });

    document.querySelectorAll('.js-subscribe-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var email = form.querySelector('[name="email"]');
            var agree = form.querySelector('[name="agree"]');
            var problem = rules.email(email.value.trim()) || (agree && !agree.checked ? 'Please accept the Privacy Policy to subscribe.' : '');
            if (problem) { showModal(false, problem, 'Check your details'); return; }
            send(form, function (result) {
                if (result.ok) { form.reset(); }
                showModal(result.ok, result.message, result.ok ? 'Subscribed!' : 'Not Subscribed');
            });
        });
    });

    if (modal.getAttribute('data-success')) { showModal(true, modal.getAttribute('data-success')); }
    else if (modal.getAttribute('data-error')) { showModal(false, modal.getAttribute('data-error')); }
})();

/* Sticky header: let the thin top bar scroll away and keep the main menu on screen. */
(function () {
    var header = document.querySelector('.page-wrapper > .main-header');
    if (!header) { return; }
    var bar = header.querySelector('.main-menu__top');
    var offset = 0;
    function mark() { header.classList.toggle('is-stuck', window.pageYOffset > offset); }
    function measure() {
        offset = bar ? bar.offsetHeight : 0;
        header.style.top = -offset + 'px';
        mark();
    }
    window.addEventListener('scroll', mark, { passive: true });
    window.addEventListener('resize', measure);
    window.addEventListener('load', measure);
    measure();
})();

/* Achievement cards: fade in and count up the first time they are seen. */
(function () {
    var cards = document.querySelectorAll('.bstats__card');
    var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!cards.length || calm || !('IntersectionObserver' in window)) { return; }
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) { return; }
            observer.unobserve(entry.target);
            entry.target.classList.add('is-in');
            var el = entry.target.querySelector('.js-count');
            var to = parseInt(el.getAttribute('data-to'), 10);
            var start = null;
            window.requestAnimationFrame(function step(time) {
                start = start || time;
                var p = Math.min((time - start) / 1100, 1);
                el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                if (p < 1) { window.requestAnimationFrame(step); }
            });
        });
    }, { threshold: 0.35 });
    cards.forEach(function (card) { card.classList.add('will-animate'); observer.observe(card); });
})();
