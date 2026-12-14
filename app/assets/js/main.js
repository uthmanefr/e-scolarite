/**
 * Scripts communs : menu latéral mobile, fermeture des alertes, validation simple des formulaires.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Menu latéral sur mobile
    const sidebar = document.querySelector('[data-sidebar]');
    document.querySelectorAll('[data-sidebar-toggle]').forEach(btn =>
        btn.addEventListener('click', () => sidebar && sidebar.classList.toggle('open'))
    );
    document.querySelectorAll('[data-sidebar-close]').forEach(el =>
        el.addEventListener('click', () => sidebar && sidebar.classList.remove('open'))
    );

    // Alertes : bouton de fermeture + disparition automatique des messages de succès
    document.querySelectorAll('[data-dismissible]').forEach(alert => {
        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'alert-close';
        close.setAttribute('aria-label', 'Fermer');
        close.textContent = '×';
        close.addEventListener('click', () => alert.remove());
        alert.appendChild(close);

        if (alert.classList.contains('alert-success')) {
            setTimeout(() => alert.remove(), 6000);
        }
    });

    // Validation côté navigateur des formulaires marqués data-validate
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', event => {
            let valid = true;
            form.querySelectorAll('.error-text').forEach(el => el.remove());
            form.querySelectorAll('.field-error').forEach(el => el.classList.remove('field-error'));

            form.querySelectorAll('input, select, textarea').forEach(field => {
                if (field.disabled || field.type === 'hidden') return;
                if (!field.checkValidity()) {
                    valid = false;
                    showFieldError(field, messageFor(field));
                }
            });

            if (!valid) {
                event.preventDefault();
                const first = form.querySelector('.field-error');
                if (first) first.focus();
            }
        });
    });

    // Demande de confirmation avant une action importante
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', event => {
            if (!window.confirm(el.dataset.confirm)) event.preventDefault();
        });
    });
});

function messageFor(field) {
    if (field.validity.valueMissing) return 'Ce champ est obligatoire.';
    if (field.validity.customError) return field.validationMessage;
    if (field.validity.typeMismatch && field.type === 'email') return 'Adresse email invalide.';
    if (field.validity.patternMismatch) return field.dataset.patternMessage || 'Format invalide.';
    if (field.validity.rangeUnderflow || field.validity.rangeOverflow) return 'Valeur hors limites.';
    return 'Valeur invalide.';
}

function showFieldError(field, message) {
    field.classList.add('field-error');
    const error = document.createElement('div');
    error.className = 'error-text';
    error.textContent = message;
    field.insertAdjacentElement('afterend', error);
}
