/*
 * PDF preview modal shared by every form that generates a PDF.
 * Markup: resources/views/components/pdf-preview-modal.blade.php
 *
 * The form is posted with fetch(). A PDF response is shown in the iframe; a 422 shows the
 * server's validation messages in the modal. Pages can cancel the request by calling
 * preventDefault() on the "pdfpreview:beforesubmit" event dispatched on the form.
 *
 * The iframe is hidden with the Bootstrap d-none class, never with an inline
 * display: none (the hosting malware scanner strips hidden iframes).
 */
(function () {
    'use strict';

    var GENERIC_ERROR = 'Erreur lors de la génération du PDF. Veuillez réessayer.';

    function messageForStatus(status) {
        switch (status) {
            case 401:
                return 'Votre session a expiré. Reconnectez-vous puis réessayez.';
            case 403:
                return "Vous n'êtes pas autorisé à effectuer cette demande.";
            case 419:
                return 'La page a expiré. Rechargez la page puis réessayez.';
            default:
                return GENERIC_ERROR + ' (code ' + status + ')';
        }
    }

    // "students.0.name" -> "students[0][name]"
    function fieldName(key) {
        var parts = key.split('.');
        return parts[0] + parts.slice(1).map(function (part) { return '[' + part + ']'; }).join('');
    }

    function filenameFromHeader(response) {
        var match = /filename="?([^";]+)"?/i.exec(response.headers.get('Content-Disposition') || '');
        return match ? match[1] : null;
    }

    function init(modalEl) {
        var form = document.getElementById(modalEl.dataset.pdfForm);
        var trigger = document.getElementById(modalEl.dataset.pdfTrigger);
        var loading = modalEl.querySelector('[data-pdf-loading]');
        var errorBox = modalEl.querySelector('[data-pdf-error]');
        var frame = modalEl.querySelector('[data-pdf-frame]');
        var download = modalEl.querySelector('[data-pdf-download]');
        var print = modalEl.querySelector('[data-pdf-print]');

        if (!form || !trigger || !loading || !errorBox || !frame || !download) {
            console.error('PDF preview: missing form, trigger or modal element (was the iframe stripped by the server?).', modalEl);
            return;
        }

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        var objectUrl = null;
        var controller = null;

        function setActionsEnabled(enabled) {
            [download, print].forEach(function (el) {
                if (!el) {
                    return;
                }
                el.classList.toggle('disabled', !enabled);
                el.setAttribute('aria-disabled', String(!enabled));
            });
        }

        function clearFieldErrors() {
            form.querySelectorAll('.is-invalid').forEach(function (el) {
                el.classList.remove('is-invalid');
            });
        }

        function reset() {
            if (controller) {
                controller.abort();
                controller = null;
            }
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
            frame.removeAttribute('src');
            frame.classList.add('d-none');
            errorBox.classList.add('d-none');
            errorBox.replaceChildren();
            loading.classList.remove('d-none');
            loading.classList.add('d-flex');
            download.setAttribute('href', '#');
            setActionsEnabled(false);
        }

        function showError(message, details) {
            loading.classList.remove('d-flex');
            loading.classList.add('d-none');

            var title = document.createElement('p');
            title.className = 'mb-0';
            title.textContent = message;
            errorBox.replaceChildren(title);

            if (details && details.length) {
                var list = document.createElement('ul');
                list.className = 'mb-0 mt-2 text-start';
                details.forEach(function (detail) {
                    var item = document.createElement('li');
                    item.textContent = detail;
                    list.appendChild(item);
                });
                title.classList.add('fw-semibold');
                errorBox.appendChild(list);
            }

            errorBox.classList.remove('d-none');
        }

        function showValidationErrors(payload) {
            var errors = (payload && payload.errors) || {};
            var messages = [];

            Object.keys(errors).forEach(function (key) {
                messages = messages.concat(errors[key]);

                var name = fieldName(key);
                var field = form.elements.namedItem(name) || form.elements.namedItem(name + '[]');
                if (field instanceof RadioNodeList) {
                    field.forEach(function (el) { el.classList.add('is-invalid'); });
                } else if (field) {
                    field.classList.add('is-invalid');
                }
            });

            showError('Veuillez corriger les erreurs suivantes :', messages.length ? messages : [payload && payload.message || GENERIC_ERROR]);
        }

        function showPdf(blob, serverFilename) {
            objectUrl = URL.createObjectURL(blob);

            loading.classList.remove('d-flex');
            loading.classList.add('d-none');
            frame.src = objectUrl;
            frame.classList.remove('d-none');

            download.href = objectUrl;
            if (!download.getAttribute('download')) {
                download.setAttribute('download', serverFilename || 'document.pdf');
            }
            setActionsEnabled(true);
        }

        async function generate() {
            reset();
            clearFieldErrors();
            modal.show();

            controller = new AbortController();
            trigger.disabled = true;

            try {
                var response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: {
                        // JSON first so Laravel answers validation failures with a 422 JSON body
                        // instead of a redirect; successful responses are still the PDF.
                        'Accept': 'application/json, application/pdf',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                var type = response.headers.get('Content-Type') || '';

                if (response.ok && type.indexOf('application/pdf') !== -1) {
                    showPdf(await response.blob(), filenameFromHeader(response));
                } else if (response.status === 422 && type.indexOf('json') !== -1) {
                    showValidationErrors(await response.json());
                } else if (response.ok) {
                    showError("Le serveur n'a pas renvoyé de PDF. Rechargez la page puis réessayez.");
                } else {
                    showError(messageForStatus(response.status));
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('PDF preview:', error);
                    showError(GENERIC_ERROR);
                }
            } finally {
                controller = null;
                trigger.disabled = false;
            }
        }

        function start() {
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var event = new CustomEvent('pdfpreview:beforesubmit', { cancelable: true });
            if (!form.dispatchEvent(event)) {
                return;
            }

            generate();
        }

        trigger.addEventListener('click', start);

        // Pressing Enter in a field would otherwise submit the form to a new tab.
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            start();
        });

        form.addEventListener('input', function (event) {
            event.target.classList.remove('is-invalid');
        });

        download.addEventListener('click', function (event) {
            if (!objectUrl) {
                event.preventDefault();
            }
        });

        if (print) {
            print.addEventListener('click', function () {
                if (!objectUrl) {
                    return;
                }
                try {
                    frame.contentWindow.focus();
                    frame.contentWindow.print();
                } catch (error) {
                    // Some browsers' PDF viewers refuse print() from the parent page.
                    window.open(objectUrl);
                }
            });
        }

        modalEl.addEventListener('hidden.bs.modal', reset);
        reset();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-pdf-preview]').forEach(init);
    });
})();
