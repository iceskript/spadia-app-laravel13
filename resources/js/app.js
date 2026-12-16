

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('[data-toast]').forEach((toast) => {
    const dismiss = () => {
        toast.classList.add('opacity-0', 'transition-opacity', 'duration-200');
        window.setTimeout(() => toast.remove(), 200);
    };

    toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 4000);
});

const showDialog = (dialog) => {
    if (!(dialog instanceof HTMLDialogElement)) return;

    if (typeof dialog.showModal === 'function') {
        if (dialog.open) dialog.close();
        dialog.showModal();
        return;
    }

    dialog.setAttribute('open', '');
};

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const trigger = event.target.closest('[data-open-dialog]');
    if (trigger) {
        showDialog(document.getElementById(trigger.dataset.openDialog));
    }

    const closeButton = event.target.closest('[data-close-dialog]');
    const dialog = closeButton?.closest('dialog');
    if (dialog?.open) dialog.close();

    if (event.target instanceof HTMLDialogElement && event.target.open) {
        event.target.close();
    }
});

document.querySelectorAll('[data-autoshow-dialog]').forEach((dialog) => {
    showDialog(dialog);
});

document.getElementById('create-report-dialog')?.addEventListener('close', () => {
    const currentUrl = new URL(window.location.href);
    if (currentUrl.searchParams.has('buat')) {
        currentUrl.searchParams.delete('buat');
        window.history.replaceState(null, '', currentUrl);
    }
});

