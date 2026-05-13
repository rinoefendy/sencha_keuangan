/**
 * Modul Akun — pola terpisah per fitur (sesuai docs/DESIGN-FRONTEND-STANDAR.md).
 */
function initAccountDeleteConfirm() {
    document.querySelectorAll('form[data-sencha-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-sencha-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

function initAccountFormClientHints() {
    const form = document.getElementById('form-rekening');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const code = form.querySelector('#code')?.value?.trim() ?? '';
        const name = form.querySelector('#name')?.value?.trim() ?? '';
        const errors = [];

        if (!code) {
            errors.push('Kode akun wajib diisi.');
        }
        if (!name) {
            errors.push('Nama wajib diisi.');
        }

        if (errors.length > 0) {
            event.preventDefault();
            window.alert(errors.join('\n'));
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAccountDeleteConfirm();
    initAccountFormClientHints();
});
