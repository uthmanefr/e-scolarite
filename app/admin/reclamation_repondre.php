<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_post();
csrf_check();
$admin = require_admin();

$id      = (int) ($_POST['id'] ?? 0);
$reponse = trim((string) ($_POST['reponse'] ?? ''));
$reclamation = reclamation_find($id);

if (!$reclamation) {
    flash('danger', 'Réclamation introuvable.');
    redirect('/admin/reclamations.php');
}
if ($reclamation['statut'] === 'traitee') {
    flash('warning', 'Cette réclamation a déjà reçu une réponse.');
    redirect('/admin/reclamations.php');
}
if (mb_strlen($reponse) < 5) {
    flash('danger', 'La réponse doit contenir au moins 5 caractères.');
    redirect('/admin/reclamations.php');
}

reclamation_repondre($id, $reponse, (int) $admin['id']);

flash('success', 'Réponse enregistrée : l\'étudiant la verra dans son espace.');
redirect('/admin/reclamations.php');
