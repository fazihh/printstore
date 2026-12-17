/*
 * Adds the CodeIgniter CSRF token to every POST the page sends:
 * HTML forms (including ones submitted with form.submit()), jQuery/XHR and fetch.
 * The token name and value come from the csrf-name / csrf-token meta tags.
 */
(function () {
    'use strict';
    var nameMeta = document.querySelector('meta[name="csrf-name"]');
    var tokenMeta = document.querySelector('meta[name="csrf-token"]');
    if (!nameMeta || !tokenMeta) { return; }
    var NAME = nameMeta.getAttribute('content');
    var TOKEN = tokenMeta.getAttribute('content');

    function isSameOrigin(url) {
        try { return new URL(url, window.location.href).origin === window.location.origin; }
        catch (e) { return true; }
    }

    function addToForm(form) {
        if (!form || (form.method || '').toLowerCase() !== 'post') { return; }
        if (form.action && !isSameOrigin(form.action)) { return; }
        var input = form.querySelector('input[name="' + NAME + '"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = NAME;
            form.appendChild(input);
        }
        input.value = TOKEN;
    }

    function addToBody(body) {
        if (body instanceof FormData) {
            if (!body.has(NAME)) { body.append(NAME, TOKEN); }
            return body;
        }
        if (body instanceof URLSearchParams) {
            if (!body.has(NAME)) { body.append(NAME, TOKEN); }
            return body;
        }
        if (body === undefined || body === null || body === '') {
            return encodeURIComponent(NAME) + '=' + encodeURIComponent(TOKEN);
        }
        if (typeof body === 'string' && body.indexOf(encodeURIComponent(NAME) + '=') === -1 && body.charAt(0) !== '{' && body.charAt(0) !== '[') {
            return body + '&' + encodeURIComponent(NAME) + '=' + encodeURIComponent(TOKEN);
        }
        return body;
    }

    // XHR (covers jQuery $.ajax / $.post and DataTables)
    var origOpen = XMLHttpRequest.prototype.open;
    var origSend = XMLHttpRequest.prototype.send;
    XMLHttpRequest.prototype.open = function (method, url) {
        this._psCsrf = String(method).toUpperCase() === 'POST' && isSameOrigin(url);
        return origOpen.apply(this, arguments);
    };
    XMLHttpRequest.prototype.send = function (body) {
        if (this._psCsrf) {
            var wasEmpty = (body === undefined || body === null || body === '');
            body = addToBody(body);
            if (wasEmpty) {
                try { this.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8'); } catch (e) {}
            }
        }
        return origSend.call(this, body);
    };

    // fetch
    if (window.fetch) {
        var origFetch = window.fetch;
        window.fetch = function (input, init) {
            var url = (typeof input === 'string') ? input : (input && input.url);
            if (init && String(init.method || 'GET').toUpperCase() === 'POST' && isSameOrigin(url)) {
                init.body = addToBody(init.body);
            }
            return origFetch.call(this, input, init);
        };
    }

    // Forms
    function addToAllForms() {
        var forms = document.getElementsByTagName('form');
        for (var i = 0; i < forms.length; i++) { addToForm(forms[i]); }
    }
    document.addEventListener('submit', function (e) { addToForm(e.target); }, true);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', addToAllForms);
    } else {
        addToAllForms();
    }
    if (window.MutationObserver) {
        var pending = false;
        new MutationObserver(function () {
            if (pending) { return; }
            pending = true;
            setTimeout(function () { pending = false; addToAllForms(); }, 200);
        })
            .observe(document.documentElement, { childList: true, subtree: true });
    }
})();
