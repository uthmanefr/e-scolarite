<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$etudiant     = require_etudiant();
$reclamations = reclamations_by_etudiant((int) $etudiant['id']);

$pageTitle  = 'Mes réclamations';
$activePage = 'mes-reclamations';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Suivi de mes réclamations</h2>
        <p class="muted">Les réponses du service de scolarité apparaissent ici et vous sont envoyées par email.</p>
    </div>
    <a href="/etudiant/reclamation.php" class="btn btn-primary">✉️ Nouvelle réclamation</a>
</div>

<?php if (!$reclamations): ?>
    <section class="card empty">
        <span class="empty-icon">💬</span>
        Vous n'avez déposé aucune réclamation.
    </section>
<?php endif; ?>

<?php foreach ($reclamations as $r): ?>
    <article class="claim">
        <div class="claim-head">
            <div>
                <strong><?= e(OBJETS_RECLAMATION[$r['objet']]) ?></strong>
                <?php if ($r['reference']): ?>
                    <span class="muted small"> · <span class="reference"><?= e($r['reference']) ?></span> (<?= e(type_label($r['type_document'])) ?>)</span>
                <?php endif; ?>
                <div class="small muted">Envoyée le <?= e(date_fr($r['created_at'], true)) ?></div>
            </div>
            <?= reclamation_statut_badge($r['statut']) ?>
        </div>
        <p class="claim-message"><?= e($r['message']) ?></p>

        <?php if ($r['reponse']): ?>
            <div class="claim-reply">
                <strong>Réponse du service de scolarité</strong> <span class="small muted">· <?= e(date_fr($r['repondue_at'], true)) ?></span><br>
                <?= nl2br(e($r['reponse'])) ?>
            </div>
        <?php else: ?>
            <p class="small muted">⏳ En attente de réponse.</p>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
