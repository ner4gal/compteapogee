/*
 * Behaviour shared by the demand forms, switched on with data attributes:
 *
 *   form[data-uit-form]              unsaved-changes warning, [data-reset] button
 *   input[data-default-today]        filled with today's date when empty
 *   select[data-remember="key"]      last choice remembered in localStorage
 *   select[data-searchable]          select2 with search, French texts
 *   textarea[data-char-counter="id"] live character count in #id
 *   [data-student-table]             editable list of students (see initStudentTable)
 *
 * Field names are never changed except the row index of list fields, which is kept
 * contiguous (students[0], students[1], ...) so server errors map to the right row.
 */
(function () {
    'use strict';

    var STORAGE_PREFIX = 'uit:';

    function storageGet(key) {
        try {
            return window.localStorage.getItem(STORAGE_PREFIX + key);
        } catch (error) {
            return null;
        }
    }

    function storageSet(key, value) {
        try {
            window.localStorage.setItem(STORAGE_PREFIX + key, value);
        } catch (error) {
            // Private browsing or storage disabled: the default stays empty.
        }
    }

    function today() {
        var d = new Date();
        var pad = function (n) { return String(n).padStart(2, '0'); };
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function plural(count, one, many) {
        return count + ' ' + (count > 1 ? many : one);
    }

    function hasSelect2(select) {
        return window.jQuery && jQuery.fn.select2 && select.classList.contains('select2-hidden-accessible');
    }

    // select2 only triggers jQuery events: listen through jQuery when it is active.
    function onSelectChange(select, handler) {
        if (window.jQuery) {
            jQuery(select).on('change', handler);
        } else {
            select.addEventListener('change', handler);
        }
    }

    function setSelectValue(select, value) {
        select.value = value;
        if (hasSelect2(select)) {
            jQuery(select).trigger('change.select2');
        }
    }

    /* ------------------------------------------------------------ defaults */

    function applyDefaults(form) {
        form.querySelectorAll('input[data-default-today]').forEach(function (input) {
            if (!input.value) {
                input.value = today();
            }
        });
        form.querySelectorAll('select[data-remember]').forEach(function (select) {
            var saved = storageGet(select.dataset.remember);
            var exists = saved && Array.prototype.some.call(select.options, function (o) { return o.value === saved; });
            if (!select.value && exists) {
                setSelectValue(select, saved);
            }
        });
    }

    function initRemember(form) {
        form.querySelectorAll('select[data-remember]').forEach(function (select) {
            onSelectChange(select, function () {
                if (select.value) {
                    storageSet(select.dataset.remember, select.value);
                }
            });
        });
    }

    /* ------------------------------------------------------------ searchable select */

    function initSearchable(form) {
        if (!window.jQuery || !jQuery.fn.select2) {
            return;
        }
        form.querySelectorAll('select[data-searchable]').forEach(function (select) {
            var $select = jQuery(select);
            $select.select2({
                width: '100%',
                placeholder: select.dataset.placeholder || 'Choisir…',
                language: {
                    noResults: function () { return 'Aucun résultat'; },
                    searching: function () { return 'Recherche…'; }
                }
            });

            // Keep the visible combobox tied to the field's <label> and validation state.
            var label = form.querySelector('label[for="' + CSS.escape(select.id) + '"]');
            var selection = select.nextElementSibling.querySelector('.select2-selection');
            if (label && selection) {
                label.id = label.id || select.id + '-label';
                selection.setAttribute('aria-labelledby', label.id);
                label.addEventListener('click', function (event) {
                    event.preventDefault();
                    $select.select2('open');
                });
            }
            // Forward the change to native listeners (validation, unsaved-changes guard).
            $select.on('select2:select select2:clear', function () {
                select.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }

    /* ------------------------------------------------------------ character counter */

    function initCounters(form) {
        form.querySelectorAll('textarea[data-char-counter]').forEach(function (textarea) {
            var output = document.getElementById(textarea.dataset.charCounter);
            if (!output) {
                return;
            }
            var update = function () {
                output.textContent = plural(textarea.value.length, 'caractère', 'caractères');
            };
            textarea.addEventListener('input', update);
            form.addEventListener('reset', function () { setTimeout(update); });
            update();
        });
    }

    /* ------------------------------------------------------------ students table */

    function initStudentTable(root, form) {
        var list = root.querySelector('[data-rows]');
        var template = root.querySelector('template[data-row-template]');
        var counter = root.querySelector('[data-row-count]');
        var addButton = root.querySelector('[data-add-row]');
        var duplicateBox = root.querySelector('[data-duplicate-warning]');
        var pasteToggle = root.querySelector('[data-paste-toggle]');
        var pastePanel = root.querySelector('[data-paste-panel]');
        var pasteInput = root.querySelector('[data-paste-input]');
        var pasteImport = root.querySelector('[data-paste-import]');
        var pasteCancel = root.querySelector('[data-paste-cancel]');
        var prefix = root.dataset.name || 'students';
        var one = root.dataset.one || 'ligne';
        var many = root.dataset.many || 'lignes';
        var removeLabel = root.dataset.removeLabel || 'la ligne';
        var duplicateCol = root.dataset.duplicate || null;
        var duplicateLabel = root.dataset.duplicateLabel || 'numéro';
        var columns = Array.prototype.map.call(template.content.querySelectorAll('[data-col]'), function (input) {
            return input.dataset.col;
        });
        var initial = [];
        try {
            initial = root.dataset.initial ? JSON.parse(root.dataset.initial) : [];
        } catch (error) {
            console.error('Rows: invalid data-initial', error);
        }

        function rows() {
            return Array.prototype.slice.call(list.querySelectorAll('[data-row]'));
        }

        // Rewrites indexes, ids, labels and names so they stay contiguous after add/remove.
        function renumber() {
            var all = rows();
            all.forEach(function (row, i) {
                row.querySelector('[data-row-num]').textContent = i + 1;
                row.querySelectorAll('[data-col]').forEach(function (input) {
                    var col = input.dataset.col;
                    var id = prefix + '_' + i + '_' + col;
                    input.name = prefix + '[' + i + '][' + col + ']';
                    input.id = id;
                    var label = row.querySelector('label[data-for-col="' + col + '"]');
                    if (label) {
                        label.htmlFor = id;
                        label.querySelector('[data-row-label-num]').textContent = i + 1;
                    }
                });
                var remove = row.querySelector('[data-remove-row]');
                remove.setAttribute('aria-label', 'Retirer ' + removeLabel + ' ' + (i + 1));
                remove.disabled = all.length === 1;
            });
            counter.textContent = plural(all.length, one, many);
            checkDuplicates();
        }

        function addRow(values, focus) {
            var fragment = template.content.cloneNode(true);
            var row = fragment.querySelector('[data-row]');
            if (values) {
                row.querySelectorAll('[data-col]').forEach(function (input) {
                    input.value = values[input.dataset.col] || '';
                });
            }
            list.appendChild(fragment);
            renumber();
            if (focus) {
                row.querySelector('[data-col]').focus();
            }
            return row;
        }

        function isEmpty(row) {
            return Array.prototype.every.call(row.querySelectorAll('[data-col]'), function (input) { return !input.value.trim(); });
        }

        function removeRow(row) {
            var all = rows();
            if (all.length === 1) {
                return;
            }
            var index = all.indexOf(row);
            row.remove();
            renumber();
            var next = rows()[Math.min(index, rows().length - 1)];
            next.querySelector('[data-remove-row]:not(:disabled)') ? next.querySelector('[data-remove-row]').focus() : addButton.focus();
            form.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function checkDuplicates() {
            if (!duplicateCol) {
                return;
            }
            var seen = {};
            var inputs = list.querySelectorAll('[data-col="' + duplicateCol + '"]');
            inputs.forEach(function (input, i) {
                var value = input.value.trim();
                input.classList.remove('is-duplicate');
                if (value) {
                    (seen[value] = seen[value] || []).push(i + 1);
                }
            });
            var duplicates = Object.keys(seen).filter(function (value) { return seen[value].length > 1; });
            duplicates.forEach(function (value) {
                seen[value].forEach(function (line) { inputs[line - 1].classList.add('is-duplicate'); });
            });

            if (!duplicateBox) {
                return;
            }
            var text = duplicateBox.querySelector('[data-duplicate-text]');
            if (duplicates.length) {
                text.textContent = duplicates.map(function (value) {
                    return 'Le ' + duplicateLabel + ' ' + value + ' apparaît plusieurs fois (lignes ' + seen[value].join(', ') + ').';
                }).join(' ') + ' Vérifiez la liste avant de générer le PDF.';
                duplicateBox.classList.remove('d-none');
            } else {
                duplicateBox.classList.add('d-none');
            }
        }

        // One row per line, cells separated by tabs (Excel) or semicolons, in the column order of
        // the table. Extra cells are joined into the last column (e.g. a name split in two cells).
        function parsePaste(text) {
            var students = [];
            var skipped = 0;
            text.split(/\r?\n/).forEach(function (line, i) {
                if (!line.trim()) {
                    return;
                }
                // Header row copied with the data ("N° Apogée | Nom"): it has no digit.
                if (i === 0 && !/\d/.test(line)) {
                    return;
                }
                var cells = line.split(/\t|;/).map(function (c) { return c.trim(); }).filter(Boolean);
                if (cells.length < columns.length) {
                    skipped++;
                    return;
                }
                var row = {};
                columns.forEach(function (col, c) {
                    row[col] = c === columns.length - 1 ? cells.slice(c).join(' ') : cells[c];
                });
                students.push(row);
            });
            return { students: students, skipped: skipped };
        }

        function importPaste() {
            var result = parsePaste(pasteInput.value);
            if (!result.students.length) {
                pasteInput.classList.add('is-invalid');
                pasteInput.focus();
                return;
            }
            rows().filter(isEmpty).forEach(function (row) { row.remove(); });
            result.students.forEach(function (student) { addRow(student, false); });
            if (!rows().length) {
                addRow(null, false);
            }
            renumber();
            closePaste();
            form.dispatchEvent(new Event('change', { bubbles: true }));

            if (window.UitToast) {
                window.UitToast.show({
                    type: result.skipped ? 'warning' : 'success',
                    title: plural(result.students.length, one + ' ajouté', many + ' ajoutés'),
                    message: result.skipped
                        ? plural(result.skipped, 'ligne ignorée', 'lignes ignorées') + ' : chaque ligne doit contenir ' + columns.length + ' colonnes.'
                        : 'Vérifiez la liste avant de générer le PDF.'
                });
            }
        }

        function openPaste() {
            pastePanel.classList.remove('d-none');
            pasteToggle.setAttribute('aria-expanded', 'true');
            pasteInput.focus();
        }

        function closePaste() {
            pastePanel.classList.add('d-none');
            pasteToggle.setAttribute('aria-expanded', 'false');
            pasteInput.value = '';
            pasteInput.classList.remove('is-invalid');
            pasteToggle.focus();
        }

        addButton.addEventListener('click', function () { addRow(null, true); });

        list.addEventListener('click', function (event) {
            var button = event.target.closest('[data-remove-row]');
            if (button) {
                removeRow(button.closest('[data-row]'));
            }
        });

        list.addEventListener('input', function (event) {
            if (event.target.dataset.col === 'apogee') {
                checkDuplicates();
            }
        });

        // Enter in the last field of the last row adds a new row instead of submitting.
        list.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter' || !event.target.dataset.col) {
                return;
            }
            event.preventDefault();
            var row = event.target.closest('[data-row]');
            var inputs = Array.prototype.slice.call(row.querySelectorAll('[data-col]'));
            var position = inputs.indexOf(event.target);
            if (position < inputs.length - 1) {
                inputs[position + 1].focus();
            } else if (row === rows()[rows().length - 1]) {
                addRow(null, true);
            } else {
                rows()[rows().indexOf(row) + 1].querySelector('[data-col]').focus();
            }
        });

        if (pasteToggle) {
            pasteToggle.addEventListener('click', function () {
                pastePanel.classList.contains('d-none') ? openPaste() : closePaste();
            });
            pasteImport.addEventListener('click', importPaste);
            pasteCancel.addEventListener('click', closePaste);
            pasteInput.addEventListener('input', function () { pasteInput.classList.remove('is-invalid'); });
            pasteInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    closePaste();
                }
            });
        }

        // Edit pages start with the saved rows; "Réinitialiser" goes back to them.
        function fillInitial() {
            list.replaceChildren();
            (initial.length ? initial : [null]).forEach(function (values) { addRow(values, false); });
        }

        root.uitReset = function () {
            fillInitial();
            if (pastePanel && !pastePanel.classList.contains('d-none')) {
                closePaste();
            }
        };

        fillInitial();
    }

    /* ------------------------------------------------------------ unsaved changes + reset */

    function initGuard(form) {
        var dirty = false;
        var markDirty = function () { dirty = true; };
        form.addEventListener('input', markDirty);
        form.addEventListener('change', markDirty);

        // Once the PDF is generated the demand is saved.
        form.addEventListener('pdfpreview:success', function () { dirty = false; });

        window.addEventListener('beforeunload', function (event) {
            if (dirty) {
                event.preventDefault();
                event.returnValue = '';
            }
        });

        var resetButton = document.querySelector('[data-reset="' + form.id + '"]');
        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (!window.confirm('Effacer toutes les informations saisies dans ce formulaire ?')) {
                    return;
                }
                form.reset();
                form.querySelectorAll('[data-student-table]').forEach(function (table) { table.uitReset(); });
                form.querySelectorAll('[aria-invalid="true"]').forEach(function (el) {
                    el.removeAttribute('aria-invalid');
                    el.classList.remove('is-invalid');
                });
                form.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
                form.querySelectorAll('[data-feedback]').forEach(function (el) { el.textContent = ''; el.classList.remove('d-block'); });
                // form.reset() restored each <select> to its initial option (empty on a new
                // demand, the saved value on an edit page): show it in select2 too.
                form.querySelectorAll('select[data-searchable]').forEach(function (select) {
                    if (hasSelect2(select)) {
                        jQuery(select).trigger('change.select2');
                    }
                });
                applyDefaults(form);
                dirty = false;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                var first = form.querySelector('select, input:not([type=hidden]), textarea');
                if (first) {
                    (first.nextElementSibling && first.nextElementSibling.classList.contains('select2-container')
                        ? first.nextElementSibling.querySelector('.select2-selection')
                        : first).focus({ preventScroll: true });
                }
                if (window.UitToast) {
                    window.UitToast.show({ type: 'info', message: 'Le formulaire a été réinitialisé.' });
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-uit-form]').forEach(function (form) {
            initSearchable(form);
            initRemember(form);
            applyDefaults(form);
            initCounters(form);
            form.querySelectorAll('[data-student-table]').forEach(function (root) { initStudentTable(root, form); });
            initGuard(form);
        });
    });
})();
