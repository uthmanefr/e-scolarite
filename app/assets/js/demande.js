/**
 * Formulaire de demande : affiche uniquement les informations supplémentaires
 * correspondant au type de document choisi, et contrôle les dates de stage.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('demande-form');
    if (!form) return;

    const select = form.querySelector('#type_document');
    const sections = form.querySelectorAll('[data-details-for]');

    function updateSections() {
        sections.forEach(section => {
            const active = section.dataset.detailsFor === select.value;
            section.hidden = !active;
            // Les champs cachés sont désactivés : ils ne sont ni validés ni envoyés
            section.querySelectorAll('input, select, textarea').forEach(field => {
                field.disabled = !active;
            });
        });
    }

    select.addEventListener('change', updateSections);
    updateSections();

    // CIN en majuscules
    const cin = form.querySelector('#cin');
    if (cin) cin.addEventListener('input', () => { cin.value = cin.value.toUpperCase(); });

    // Convention de stage : la date de fin doit être après la date de début
    const debut = form.querySelector('#convention_date_debut');
    const fin = form.querySelector('#convention_date_fin');

    function checkDates() {
        if (!debut || !fin) return;
        fin.min = debut.value || '';
        if (debut.value && fin.value && fin.value <= debut.value) {
            fin.setCustomValidity('La date de fin doit être postérieure à la date de début.');
        } else {
            fin.setCustomValidity('');
        }
    }

    if (debut && fin) {
        debut.addEventListener('change', checkDates);
        fin.addEventListener('change', checkDates);
        checkDates();
    }

    // Évite le double envoi
    form.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        const button = form.querySelector('button[type=submit]');
        button.disabled = true;
        button.textContent = 'Envoi en cours…';
    });
});
