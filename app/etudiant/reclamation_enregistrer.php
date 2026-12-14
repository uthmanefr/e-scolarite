<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_post();
csrf_check();
$etudiant = require_etudiant();

$demandeId = (int) ($_POST['demande_id'] ?? 0) ?: null;
$objet     = (string) ($_POST['objet'] ?? '');
$message   = trim((string) ($_POST['message'] ?? ''));
$errors    = [];

if (!isset(OBJETS_RECLAMATION[$objet])) {
    $errors[] = 'Veuillez choisir l\'objet de la réclamation.';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'Le message doit contenir au moins 10 caractères.';
}
if (mb_strlen($message) > 2000) {
    $errors[] = 'Le message ne doit pas dépasser 2000 caractères.';
}

if ($demandeId !== null) {
    $demande = demande_find($demandeId);
    if (!$demande || (int) $demande['etudiant_id'] !== (int) $etudiant['id']) {
        $errors[] = 'La demande choisie est introuvable.';
    }
}

if ($errors) {
    $_SESSION['reclamation_errors'] = $errors;
    $_SESSION['reclamation_old'] = ['demande_id' => $demandeId, 'objet' => $objet, 'message' => $message];
    redirect('/etudiant/reclamation.php');
}

reclamation_create((int) $etudiant['id'], $demandeId, $objet, $message);

flash('success', 'Votre réclamation a été envoyée. Vous serez notifié par email dès qu\'une réponse sera apportée.');
redirect('/etudiant/mes_reclamations.php');
