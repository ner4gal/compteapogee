/*
 * Shared UI helpers loaded on every page.
 *
 * UitToast.show({ type: 'success' | 'warning' | 'error' | 'info', title, message, delay })
 * Server flash messages are rendered as toasts (see partials/flash.blade.php).
 */
(function () {
    'use strict';

    var ICONS = {
        success: 'fa-circle-check',
        warning: 'fa-triangle-exclamation',
        error: 'fa-circle-exclamation',
        info: 'fa-circle-info'
    };

    function container() {
        return document.getElementById('uitToasts');
    }

    function show(options) {
        var box = container();
        if (!box) {
            return;
        }
        var type = ICONS[options.type] ? options.type : 'info';

        var toast = document.createElement('div');
        toast.className = 'toast uit-toast uit-toast-' + type;
        // Errors interrupt screen readers; the others are announced politely by the container.
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
        toast.setAttribute('aria-atomic', 'true');

        var icon = document.createElement('i');
        icon.className = 'fa ' + ICONS[type] + ' uit-toast-icon';
        icon.setAttribute('aria-hidden', 'true');

        var body = document.createElement('div');
        body.className = 'uit-toast-body';
        if (options.title) {
            var title = document.createElement('strong');
            title.className = 'uit-toast-title';
            title.textContent = options.title;
            body.appendChild(title);
        }
        if (options.message) {
            var message = document.createElement('span');
            message.textContent = options.message;
            body.appendChild(message);
        }

        var close = document.createElement('button');
        close.type = 'button';
        close.className = 'btn-close';
        close.setAttribute('data-bs-dismiss', 'toast');
        close.setAttribute('aria-label', 'Fermer la notification');

        toast.append(icon, body, close);
        box.appendChild(toast);

        var delay = options.delay || (type === 'error' || type === 'warning' ? 10000 : 6000);
        var instance = bootstrap.Toast.getOrCreateInstance(toast, { delay: delay });
        toast.addEventListener('hidden.bs.toast', function () { toast.remove(); });
        instance.show();

        return toast;
    }

    window.UitToast = { show: show };

    document.addEventListener('DOMContentLoaded', function () {
        var data = document.getElementById('uitFlash');
        if (!data) {
            return;
        }
        try {
            JSON.parse(data.textContent).forEach(show);
        } catch (error) {
            console.error('Flash messages:', error);
        }
    });
})();
