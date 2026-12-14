<?php
/**
 * Validation ou refus d'une demande par l'administrateur.
 *   - Valider : le document PDF est généré et envoyé par email à l'étudiant.
 *   - Refuser : l'étudiant est informé par email avec la raison du refus.
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/documents.php';
require_once __DIR__ . '/../includes/notifications.php';

require_post();
csrf_check();
$admin = require_admin();

$id      = (int) ($_POST['id'] ?? 0);
$action  = $_POST['action'] ?? '';
$motif   = trim((string) ($_POST['motif'] ?? ''));
$demande = demande_find($id);

if (!$demande) {
    flash('danger', 'Demande introuvable.');
    redirect('/admin/demandes.php');
}

$retour = '/admin/demandes.php?type=' . urlencode($demande['type_document']);

if ($demande['statut'] !== 'en_attente') {
    flash('warning', 'Cette demande a déjà été traitée.');
    redirect($retour);
}

if ($action === 'valider') {
    demande_update_statut($id, 'acceptee', null, (int) $admin['id']);
    $demande = demande_find($id);

    $pdf = document_generer_pdf($demande);
    $envoye = notifier_demande_acceptee($demande, $pdf, document_nom_fichier($demande));

    flash('success', 'Demande ' . $demande['reference'] . ' validée. ' .
        ($envoye ? 'Le document a été envoyé à ' . $demande['email'] . '.' : 'Attention : l\'email n\'a pas pu être envoyé.'));
} elseif ($action === 'refuser') {
    if (mb_strlen($motif) < 5) {
        flash('danger', 'Veuillez indiquer la raison du refus (5 caractères minimum).');
        redirect($retour);
    }

    demande_update_statut($id, 'refusee', $motif, (int) $admin['id']);
    $demande = demande_find($id);
    $envoye = notifier_demande_refusee($demande);

    flash('success', 'Demande ' . $demande['reference'] . ' refusée. ' .
        ($envoye ? 'L\'étudiant a été informé par email.' : 'Attention : l\'email n\'a pas pu être envoyé.'));
} else {
    flash('danger', 'Action inconnue.');
}

redirect($retour);
