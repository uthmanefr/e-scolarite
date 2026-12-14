<?php
/**
 * Enregistrement d'une demande :
 *   1. validation du formulaire
 *   2. vérification simultanée email + N° Apogée + CIN dans la table des étudiants
 *   3. oui → enregistrement + email de confirmation ; non → message d'erreur
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/validation_demande.php';
require_once __DIR__ . '/../includes/notifications.php';

require_post();
csrf_check();
$etudiant = require_etudiant();

[$errors, $data] = valider_demande($_POST);

if (!$errors) {
    $verifie = etudiant_find_by_credentials($data['email'], $data['apogee'], $data['cin']);

    if (!$verifie) {
        $errors[] = 'Les informations saisies (email, N° Apogée et CIN) ne correspondent à aucun étudiant.';
    } elseif ((int) $verifie['id'] !== (int) $etudiant['id']) {
        $errors[] = 'Vous ne pouvez faire une demande que pour votre propre dossier.';
    }
}

if ($errors) {
    $_SESSION['demande_errors'] = $errors;
    $_SESSION['demande_old'] = $data ?: $_POST;
    redirect('/etudiant/demande.php');
}

$demande = demande_create((int) $etudiant['id'], $data['type_document'], $data['details']);

notifier_confirmation_demande($demande);

redirect('/etudiant/confirmation.php?id=' . $demande['id']);
