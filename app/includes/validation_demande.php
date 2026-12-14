<?php
/**
 * Validation d'une demande de document avant son enregistrement.
 */

require_once __DIR__ . '/demande_champs.php';

/**
 * Valide les données envoyées par le formulaire.
 *
 * @return array{0: array, 1: array} [liste des erreurs, données nettoyées]
 */
function valider_demande(array $input): array
{
    $errors = [];

    $email  = trim((string) ($input['email'] ?? ''));
    $apogee = trim((string) ($input['apogee'] ?? ''));
    $cin    = strtoupper(trim((string) ($input['cin'] ?? '')));
    $type   = (string) ($input['type_document'] ?? '');

    // 1. Champs d'identification
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse email invalide.';
    }
    if (!preg_match('/^\d{8}$/', $apogee)) {
        $errors[] = 'Le N° Apogée doit contenir 8 chiffres.';
    }
    if (!preg_match('/^[A-Z]{1,2}\d{4,8}$/', $cin)) {
        $errors[] = 'Le format du CIN est invalide (ex : BK123456).';
    }

    // 2. Type de document
    $champs = champs_par_type();
    if (!isset($champs[$type])) {
        $errors[] = 'Veuillez choisir un type de document.';
        return [$errors, []];
    }

    // 3. Informations supplémentaires propres au type choisi
    $rawDetails = $input['details'][$type] ?? [];
    $details = [];

    foreach ($champs[$type] as $champ) {
        $name  = $champ['name'];
        $value = trim((string) ($rawDetails[$name] ?? ''));

        if ($value === '') {
            if (!empty($champ['required'])) {
                $errors[] = 'Le champ « ' . $champ['label'] . ' » est obligatoire.';
            }
            $details[$name] = '';
            continue;
        }

        switch ($champ['type']) {
            case 'select':
                if (!in_array($value, $champ['options'], true)) {
                    $errors[] = 'Valeur invalide pour « ' . $champ['label'] . ' ».';
                }
                break;
            case 'number':
                if (!ctype_digit($value) || (int) $value < ($champ['min'] ?? 0) || (int) $value > ($champ['max'] ?? PHP_INT_MAX)) {
                    $errors[] = '« ' . $champ['label'] . ' » doit être compris entre ' . $champ['min'] . ' et ' . $champ['max'] . '.';
                }
                break;
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Adresse email invalide pour « ' . $champ['label'] . ' ».';
                }
                break;
            case 'date':
                $d = DateTime::createFromFormat('Y-m-d', $value);
                if (!$d || $d->format('Y-m-d') !== $value) {
                    $errors[] = 'Date invalide pour « ' . $champ['label'] . ' ».';
                }
                break;
        }

        $details[$name] = mb_substr($value, 0, 1000);
    }

    // Règle spécifique : dates de stage cohérentes
    if ($type === 'convention' && $details['date_debut'] !== '' && $details['date_fin'] !== '') {
        if ($details['date_fin'] <= $details['date_debut']) {
            $errors[] = 'La date de fin du stage doit être postérieure à la date de début.';
        }
    }

    return [$errors, [
        'email'         => $email,
        'apogee'        => $apogee,
        'cin'           => $cin,
        'type_document' => $type,
        'details'       => $details,
    ]];
}
