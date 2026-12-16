

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const target = document.getElementById(toggle.dataset.target);
    const closedEye = toggle.querySelector('[data-password-eye-closed]');
    const openEye = toggle.querySelector('[data-password-eye-open]');

    if (!target) return;

    toggle.addEventListener('click', () => {
        const shouldShow = target.type === 'password';
        target.type = shouldShow ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(shouldShow));
        toggle.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
        closedEye.hidden = shouldShow;
        openEye.hidden = !shouldShow;
        target.focus({ preventScroll: true });
    });
});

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

const formatRupiah = (value) => {
    const digits = String(value ?? '').replace(/[^0-9]/g, '');
    return digits ? `Rp ${Number(digits).toLocaleString('id-ID')}` : '';
};

const unformatRupiah = (value) => String(value ?? '').replace(/[^0-9]/g, '');

document.addEventListener('focusin', (event) => {
    const input = event.target.closest?.('[data-currency-input]');
    if (input) input.value = unformatRupiah(input.value);
});
document.addEventListener('focusout', (event) => {
    const input = event.target.closest?.('[data-currency-input]');
    if (input) input.value = formatRupiah(input.value);
});
document.addEventListener('input', (event) => {
    const input = event.target.closest?.('[data-currency-input]');
    if (!input || document.activeElement !== input) return;
    const formatted = formatRupiah(input.value);
    input.value = formatted;
    input.setSelectionRange(formatted.length, formatted.length);
});
document.addEventListener('submit', (event) => {
    event.target.querySelectorAll?.('[data-currency-input]').forEach((input) => {
        input.value = unformatRupiah(input.value);
    });
});

const confirmDialog = document.getElementById('confirm-dialog');
let pendingForm = null;
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed === 'true') return;
    event.preventDefault();
    pendingForm = form;
    document.getElementById('confirm-dialog-message').textContent = form.dataset.confirm;
    confirmDialog?.showModal();
});
document.querySelector('[data-confirm-cancel]')?.addEventListener('click', () => confirmDialog?.close());
document.querySelector('[data-confirm-accept]')?.addEventListener('click', () => {
    if (!pendingForm) return;
    pendingForm.dataset.confirmed = 'true';
    confirmDialog?.close();
    pendingForm.requestSubmit();
    pendingForm = null;
});
confirmDialog?.addEventListener('close', () => { pendingForm = null; });

