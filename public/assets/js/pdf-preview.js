/*
 * PDF preview modal shared by every form that generates a PDF.
 * Markup: resources/views/components/pdf-preview-modal.blade.php
 *
 * The form is posted with fetch(). A PDF response is shown in the iframe (or, on small
 * screens, as a "document ready" card with download/open buttons). Invalid fields are
 * reported under each field, both before sending (browser constraints) and after a 422
 * from the server.
 *
 * Events dispatched on the form:
 *   pdfpreview:beforesubmit  (cancelable) before the request is sent
 *   pdfpreview:success       a PDF was generated (the demand has been saved)
 *
 * The iframe is hidden with the Bootstrap d-none class, never with an inline
 * display: none (the hosting malware scanner strips hidden iframes).
 */
(function () {
    'use strict';

    var GENERIC_ERROR = 'Erreur lors de la génération du PDF. Veuillez réessayer.';
    var SMALL_SCREEN = '(max-width: 767.98px)';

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

    /* ------------------------------------------------------------ inline field errors */

    function isChoice(el) {
        return el.type === 'radio' || el.type === 'checkbox';
    }

    function groupOf(form, el) {
        return isChoice(el) && el.name
            ? Array.prototype.slice.call(form.querySelectorAll('[name="' + CSS.escape(el.name) + '"]'))
            : [el];
    }

    function containerOf(el) {
        return el.closest('[data-field]') || (isChoice(el) ? (el.closest('.form-check') || el).parentElement : el.parentElement);
    }

    function feedbackFor(container, key) {
        var feedback = container.querySelector('[data-feedback]');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.setAttribute('data-feedback', '');
            feedback.id = 'err-' + key.replace(/[^A-Za-z0-9_-]/g, '-');
            container.appendChild(feedback);
        }
        return feedback;
    }

    function describe(el, id, add) {
        var ids = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean)
            .filter(function (existing) { return existing !== id; });
        if (add) {
            ids.push(id);
        }
        if (ids.length) {
            el.setAttribute('aria-describedby', ids.join(' '));
        } else {
            el.removeAttribute('aria-describedby');
        }
    }

    function setFieldError(form, el, message) {
        var container = containerOf(el);
        var feedback = feedbackFor(container, el.name || el.id || 'field');
        feedback.textContent = message;
        feedback.classList.add('d-block');
        container.classList.add('has-error');

        groupOf(form, el).forEach(function (member) {
            member.classList.add('is-invalid');
            member.setAttribute('aria-invalid', 'true');
            describe(member, feedback.id, true);
        });
    }

    function clearFieldError(form, el) {
        var container = containerOf(el);
        var feedback = container.querySelector('[data-feedback]');
        groupOf(form, el).forEach(function (member) {
            member.classList.remove('is-invalid');
            member.removeAttribute('aria-invalid');
            if (feedback) {
                describe(member, feedback.id, false);
            }
        });
        container.classList.remove('has-error');
        if (feedback) {
            feedback.textContent = '';
            feedback.classList.remove('d-block');
        }
    }

    function clearAllErrors(form) {
        form.querySelectorAll('[aria-invalid="true"], .is-invalid').forEach(function (el) {
            clearFieldError(form, el);
        });
        form.querySelectorAll('[data-error-for]').forEach(function (box) {
            box.textContent = '';
            box.classList.add('d-none');
        });
    }

    function clientMessage(el) {
        var validity = el.validity;
        if (validity.valueMissing) {
            if (el.type === 'radio') {
                return 'Veuillez choisir une option.';
            }
            if (el.type === 'checkbox') {
                return 'Veuillez cocher au moins une case.';
            }
            return el.tagName === 'SELECT' ? 'Veuillez sélectionner une valeur.' : 'Ce champ est obligatoire.';
        }
        if (validity.typeMismatch && el.type === 'email') {
            return 'Adresse e-mail invalide.';
        }
        return el.validationMessage;
    }

    function focusField(el) {
        // select2 hides the real <select>: focus its visible combobox instead.
        var select2 = el.tagName === 'SELECT' && el.nextElementSibling && el.nextElementSibling.classList.contains('select2-container')
            ? el.nextElementSibling.querySelector('.select2-selection')
            : null;
        var target = select2 || el;
        target.focus({ preventScroll: true });
        (containerOf(el) || target).scrollIntoView({ block: 'center', behavior: 'smooth' });
    }

    function firstInvalid(form) {
        return form.querySelector('[aria-invalid="true"]');
    }

    /* Returns true when the form passes the browser constraints; otherwise shows the errors inline. */
    function validateClientSide(form) {
        clearAllErrors(form);
        var groupsValid = validateGroups(form);
        if (form.checkValidity() && groupsValid) {
            return true;
        }
        var seen = {};
        Array.prototype.forEach.call(form.elements, function (el) {
            if (!el.willValidate || el.validity.valid) {
                return;
            }
            var key = isChoice(el) ? el.name : (el.name || el.id);
            if (seen[key]) {
                return;
            }
            seen[key] = true;
            setFieldError(form, el, clientMessage(el));
        });
        focusFirst(form);
        return false;
    }

    // Checkbox groups where at least one box must be ticked (no native constraint exists).
    function validateGroups(form) {
        var valid = true;
        form.querySelectorAll('[data-required-group]').forEach(function (group) {
            var boxes = form.querySelectorAll('[name="' + CSS.escape(group.dataset.requiredGroup) + '"]');
            var ticked = Array.prototype.some.call(boxes, function (box) { return box.checked; });
            if (!ticked && boxes.length) {
                setFieldError(form, boxes[0], 'Veuillez cocher au moins une case.');
                valid = false;
            }
        });
        return valid;
    }

    function focusFirst(form) {
        var first = firstInvalid(form);
        if (first) {
            focusField(first);
        }
    }

    /* ------------------------------------------------------------ modal */

    function init(modalEl) {
        var form = document.getElementById(modalEl.dataset.pdfForm);
        var trigger = document.getElementById(modalEl.dataset.pdfTrigger);
        var q = function (selector) { return modalEl.querySelector(selector); };
        var qa = function (selector) { return Array.prototype.slice.call(modalEl.querySelectorAll(selector)); };
        var loading = q('[data-pdf-loading]');
        var errorBox = q('[data-pdf-error]');
        var errorMessage = q('[data-pdf-error-message]');
        var errorList = q('[data-pdf-error-list]');
        var fixButton = q('[data-pdf-fix]');
        var ready = q('[data-pdf-ready]');
        var frame = q('[data-pdf-frame]');
        var status = q('[data-pdf-status]');
        var downloads = qa('[data-pdf-download]');
        var opens = qa('[data-pdf-open]');
        var print = q('[data-pdf-print]');
        var toolbarActions = qa('[data-pdf-toolbar-action]');

        if (!form || !trigger || !loading || !errorBox || !frame || !downloads.length) {
            console.error('PDF preview: missing form, trigger or modal element (was the iframe stripped by the server?).', modalEl);
            return;
        }

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        var objectUrl = null;
        var controller = null;
        var focusAfterClose = null;

        // Bootstrap focuses the modal itself once it is shown: wait for that before moving focus.
        function focusInModal(el) {
            if (shown) {
                el.focus();
            } else {
                modalEl.addEventListener('shown.bs.modal', function () { el.focus(); }, { once: true });
            }
        }

        var shown = false;
        var hiding = false;
        modalEl.addEventListener('shown.bs.modal', function () { shown = true; });
        modalEl.addEventListener('hide.bs.modal', function () { shown = false; hiding = true; });

        function announce(text) {
            if (status) {
                status.textContent = text;
            }
        }

        function setActionsEnabled(enabled) {
            downloads.concat(opens).forEach(function (el) {
                el.classList.toggle('disabled', !enabled);
                el.setAttribute('aria-disabled', String(!enabled));
                el.setAttribute('href', enabled ? objectUrl : '#');
                if (!enabled) {
                    el.setAttribute('tabindex', '-1');
                } else {
                    el.removeAttribute('tabindex');
                }
            });
            if (print) {
                print.disabled = !enabled;
            }
        }

        function showState(state) {
            loading.classList.toggle('d-none', state !== 'loading');
            errorBox.classList.toggle('d-none', state !== 'error');
            if (ready) {
                ready.classList.toggle('d-none', state !== 'ready');
            }
            frame.classList.toggle('d-none', state !== 'preview');

            // On the "ready" card the download/open buttons are in the card itself.
            toolbarActions.forEach(function (el) { el.classList.toggle('d-none', state === 'ready'); });
            if (print) {
                print.classList.toggle('d-none', state === 'ready');
            }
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
            errorList.replaceChildren();
            errorList.classList.add('d-none');
            errorMessage.textContent = '';
            setActionsEnabled(false);
            showState('loading');
            announce('');
        }

        function showError(message, details, canFix) {
            errorMessage.textContent = message;
            errorList.replaceChildren();
            (details || []).forEach(function (detail) {
                var item = document.createElement('li');
                item.textContent = detail;
                errorList.appendChild(item);
            });
            errorList.classList.toggle('d-none', !(details && details.length));
            fixButton.classList.toggle('d-none', !canFix);
            showState('error');
            announce('Le PDF n\'a pas pu être généré. ' + message);
            focusInModal(canFix ? fixButton : q('[data-pdf-edit]'));
        }

        function showValidationErrors(payload) {
            var errors = (payload && payload.errors) || {};
            var messages = [];

            Object.keys(errors).forEach(function (key) {
                var text = [].concat(errors[key]);
                messages = messages.concat(text);

                var name = fieldName(key);
                var field = form.elements.namedItem(name) || form.elements.namedItem(name + '[]');
                if (field && typeof field.length === 'number' && !field.tagName) {
                    field = field[0]; // RadioNodeList
                }
                if (field) {
                    setFieldError(form, field, text[0]);
                    return;
                }
                // Errors on a whole list (e.g. "students") have a dedicated box.
                var box = form.querySelector('[data-error-for="' + CSS.escape(key) + '"]');
                if (box) {
                    box.textContent = text[0];
                    box.classList.remove('d-none');
                }
            });

            showError(
                'Veuillez corriger ' + (messages.length > 1 ? 'les ' + messages.length + ' points suivants' : 'le point suivant') + ' :',
                messages.length ? messages : [payload && payload.message || GENERIC_ERROR],
                true
            );
        }

        function showPdf(blob, serverFilename) {
            objectUrl = URL.createObjectURL(blob);
            downloads.forEach(function (el) {
                if (!el.getAttribute('download')) {
                    el.setAttribute('download', serverFilename || 'document.pdf');
                }
            });
            setActionsEnabled(true);

            var inline = !window.matchMedia(SMALL_SCREEN).matches && navigator.pdfViewerEnabled !== false;
            if (inline) {
                frame.src = objectUrl;
                showState('preview');
            } else {
                showState('ready');
            }
            announce('Le document PDF est prêt.');
            focusInModal(inline ? downloads[0] : (ready.querySelector('[data-pdf-download]') || downloads[0]));

            form.dispatchEvent(new CustomEvent('pdfpreview:success'));
        }

        async function generate() {
            reset();
            modal.show();
            announce('Génération du PDF en cours.');

            controller = new AbortController();
            trigger.disabled = true;
            trigger.setAttribute('aria-busy', 'true');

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
                    showError("Le serveur n'a pas renvoyé de PDF. Rechargez la page puis réessayez.", [], false);
                } else {
                    showError(messageForStatus(response.status), [], false);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('PDF preview:', error);
                    showError(GENERIC_ERROR, [], false);
                }
            } finally {
                controller = null;
                trigger.disabled = false;
                trigger.removeAttribute('aria-busy');
            }
        }

        function start() {
            if (trigger.disabled || !validateClientSide(form)) {
                return;
            }

            var event = new CustomEvent('pdfpreview:beforesubmit', { cancelable: true });
            if (!form.dispatchEvent(event)) {
                return;
            }

            // Bootstrap ignores show() while the modal is still closing: wait for the end.
            if (hiding) {
                modalEl.addEventListener('hidden.bs.modal', generate, { once: true });
            } else {
                generate();
            }
        }

        trigger.addEventListener('click', start);

        // Pressing Enter in a field would otherwise submit the form to a new tab.
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            start();
        });

        ['input', 'change'].forEach(function (type) {
            form.addEventListener(type, function (event) {
                if (event.target.getAttribute && event.target.getAttribute('aria-invalid') === 'true') {
                    clearFieldError(form, event.target);
                }
            });
        });

        downloads.forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (!objectUrl) {
                    event.preventDefault();
                    return;
                }
                if (window.UitToast && modalEl.dataset.pdfNextStep) {
                    window.UitToast.show({ type: 'success', title: 'Document téléchargé', message: modalEl.dataset.pdfNextStep, delay: 12000 });
                }
            });
        });

        opens.forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (!objectUrl) {
                    event.preventDefault();
                }
            });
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

        fixButton.addEventListener('click', function () {
            focusAfterClose = firstInvalid(form);
            modal.hide();
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            hiding = false;
            reset();
            if (focusAfterClose) {
                focusField(focusAfterClose);
                focusAfterClose = null;
            }
        });

        reset();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-pdf-preview]').forEach(init);
    });
})();
