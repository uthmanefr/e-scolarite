<?php
/**
 * Informations supplémentaires demandées pour chaque type de document.
 * Utilisé pour : afficher le formulaire, valider les données, afficher les détails côté administration.
 */

function annees_universitaires(): array
{
    $debut = (int) date('n') >= 9 ? (int) date('Y') : (int) date('Y') - 1;
    $annees = [];
    for ($a = $debut; $a >= $debut - 4; $a--) {
        $annees[] = $a . '-' . ($a + 1);
    }
    return $annees;
}

function champs_par_type(): array
{
    $annees = annees_universitaires();

    return [
        'scolarite' => [
            ['name' => 'annee_universitaire', 'label' => 'Année universitaire', 'type' => 'select', 'options' => $annees, 'required' => true],
            ['name' => 'nombre_exemplaires', 'label' => 'Nombre d\'exemplaires', 'type' => 'number', 'min' => 1, 'max' => 5, 'default' => '1', 'required' => true],
            ['name' => 'motif', 'label' => 'Motif de la demande', 'type' => 'text', 'required' => false, 'placeholder' => 'Ex : dossier de bourse, visa...'],
        ],
        'reussite' => [
            ['name' => 'annee_universitaire', 'label' => 'Année de réussite', 'type' => 'select', 'options' => array_slice($annees, 1), 'required' => true],
            ['name' => 'niveau_obtenu', 'label' => 'Niveau validé', 'type' => 'select', 'options' => ['1ère année', '2ème année', '3ème année', 'Diplôme'], 'required' => true],
        ],
        'releve' => [
            ['name' => 'annee_universitaire', 'label' => 'Année universitaire', 'type' => 'select', 'options' => $annees, 'required' => true],
            ['name' => 'semestre', 'label' => 'Semestre', 'type' => 'select', 'options' => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'], 'required' => true],
        ],
        'convention' => [
            ['name' => 'entreprise', 'label' => 'Entreprise d\'accueil', 'type' => 'text', 'required' => true],
            ['name' => 'ville_entreprise', 'label' => 'Ville', 'type' => 'text', 'required' => true],
            ['name' => 'encadrant_entreprise', 'label' => 'Encadrant en entreprise', 'type' => 'text', 'required' => true, 'placeholder' => 'Nom et prénom'],
            ['name' => 'email_encadrant', 'label' => 'Email de l\'encadrant', 'type' => 'email', 'required' => true],
            ['name' => 'date_debut', 'label' => 'Date de début', 'type' => 'date', 'required' => true],
            ['name' => 'date_fin', 'label' => 'Date de fin', 'type' => 'date', 'required' => true],
            ['name' => 'sujet', 'label' => 'Sujet du stage', 'type' => 'textarea', 'required' => true],
        ],
    ];
}

/** Libellé lisible d'un champ supplémentaire. */
function champ_label(string $type, string $name): string
{
    foreach (champs_par_type()[$type] ?? [] as $champ) {
        if ($champ['name'] === $name) {
            return $champ['label'];
        }
    }
    return ucfirst(str_replace('_', ' ', $name));
}

/** Affiche un champ supplémentaire dans le formulaire. */
function render_champ(string $type, array $champ, array $values): string
{
    $id    = $type . '_' . $champ['name'];
    $name  = 'details[' . $type . '][' . $champ['name'] . ']';
    $value = (string) ($values[$champ['name']] ?? ($champ['default'] ?? ''));
    $req   = !empty($champ['required']) ? ' required' : '';

    $html = '<div class="form-group"><label for="' . e($id) . '">' . e($champ['label'])
          . (!empty($champ['required']) ? ' <span class="req">*</span>' : '') . '</label>';

    switch ($champ['type']) {
        case 'select':
            $html .= '<select id="' . e($id) . '" name="' . e($name) . '"' . $req . '><option value="">— Choisir —</option>';
            foreach ($champ['options'] as $option) {
                $selected = $option === $value ? ' selected' : '';
                $html .= '<option value="' . e($option) . '"' . $selected . '>' . e($option) . '</option>';
            }
            $html .= '</select>';
            break;

        case 'textarea':
            $html .= '<textarea id="' . e($id) . '" name="' . e($name) . '"' . $req . '>' . e($value) . '</textarea>';
            break;

        default:
            $extra = '';
            foreach (['min', 'max', 'placeholder'] as $attr) {
                if (isset($champ[$attr])) {
                    $extra .= ' ' . $attr . '="' . e($champ[$attr]) . '"';
                }
            }
            $html .= '<input type="' . e($champ['type']) . '" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '"' . $req . $extra . '>';
    }

    return $html . '</div>';
}
