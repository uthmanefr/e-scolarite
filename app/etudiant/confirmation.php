<?php
/**
 * Notification de confirmation affichée après l'envoi d'une demande.
 */
require_once __DIR__ . '/../includes/bootstrap.php';

$etudiant = require_etudiant();
$demande  = demande_find((int) ($_GET['id'] ?? 0));

// L'étudiant ne peut voir que ses propres demandes
if (!$demande || (int) $demande['etudiant_id'] !== (int) $etudiant['id']) {
    redirect('/etudiant/espace.php');
}

$pageTitle  = 'Demande envoyée';
$activePage = 'demande';
require __DIR__ . '/../includes/header.php';
?>
<section class="card confirm-box">
    <div class="confirm-icon">✓</div>
    <h2>Votre demande a bien été envoyée</h2>
    <p class="muted">Un email de confirmation a été envoyé à <strong><?= e($demande['email']) ?></strong>.</p>

    <p>
        Document : <strong><?= e(type_label($demande['type_document'])) ?></strong><br>
        Référence : <span class="reference"><?= e($demande['reference']) ?></span><br>
        Statut : <?= statut_badge($demande['statut']) ?>
    </p>

    <p class="small muted">Conservez cette référence : elle vous sera demandée en cas de réclamation.
        Vous serez notifié par email dès que votre demande sera traitée.</p>

    <div class="form-actions" style="justify-content:center">
        <a href="/etudiant/espace.php" class="btn btn-primary">Suivre mes demandes</a>
        <a href="/etudiant/demande.php" class="btn btn-ghost">Nouvelle demande</a>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
