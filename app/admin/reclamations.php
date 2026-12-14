<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();

$filtre = $_GET['statut'] ?? 'ouverte';
$statut = isset(STATUTS_RECLAMATION[$filtre]) ? $filtre : null;
$reclamations = reclamations_list($statut);

$pageTitle  = 'Réclamations';
$activePage = 'reclamations';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Réclamations des étudiants</h2>
        <p class="muted">Répondez aux réclamations : l'étudiant reçoit la réponse par email et dans son espace.</p>
    </div>
</div>

<nav class="tabs">
    <a href="?statut=ouverte" class="tab<?= $statut === 'ouverte' ? ' active' : '' ?>">En cours<span class="count">(<?= reclamations_count_ouvertes() ?>)</span></a>
    <a href="?statut=traitee" class="tab<?= $statut === 'traitee' ? ' active' : '' ?>">Traitées</a>
    <a href="?statut=toutes" class="tab<?= $statut === null ? ' active' : '' ?>">Toutes</a>
</nav>

<?php if (!$reclamations): ?>
    <section class="card empty"><span class="empty-icon">🎉</span>Aucune réclamation dans cette catégorie.</section>
<?php endif; ?>

<?php foreach ($reclamations as $r): ?>
    <article class="claim">
        <div class="claim-head">
            <div>
                <strong><?= e($r['prenom'] . ' ' . $r['nom']) ?></strong>
                <span class="small muted">· Apogée <?= e($r['apogee']) ?> · <?= e($r['email']) ?></span>
                <div class="small muted">
                    <?= e(OBJETS_RECLAMATION[$r['objet']]) ?> · reçue le <?= e(date_fr($r['created_at'], true)) ?>
                    <?php if ($r['reference']): ?>
                        · demande <span class="reference"><?= e($r['reference']) ?></span>
                        (<?= e(type_label($r['type_document'])) ?>, <?= e(mb_strtolower(statut_label($r['demande_statut']))) ?>)
                    <?php endif; ?>
                </div>
            </div>
            <?= reclamation_statut_badge($r['statut']) ?>
        </div>

        <p class="claim-message"><?= e($r['message']) ?></p>

        <?php if ($r['statut'] === 'traitee'): ?>
            <div class="claim-reply">
                <strong>Réponse envoyée</strong> <span class="small muted">· <?= e(date_fr($r['repondue_at'], true)) ?></span><br>
                <?= nl2br(e($r['reponse'])) ?>
            </div>
        <?php else: ?>
            <form method="post" action="/admin/reclamation_repondre.php" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <div class="form-group">
                    <label for="reponse-<?= (int) $r['id'] ?>">Votre réponse</label>
                    <textarea id="reponse-<?= (int) $r['id'] ?>" name="reponse" required minlength="5"
                              placeholder="Réponse envoyée à l'étudiant par email"></textarea>
                </div>
                <div class="actions" style="display:flex;gap:.5rem;justify-content:flex-end">
                    <?php if ($r['demande_statut'] === 'en_attente'): ?>
                        <a href="/admin/demandes.php?type=<?= e($r['type_document']) ?>" class="btn btn-ghost btn-sm">Voir la demande</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary btn-sm">Répondre et clôturer</button>
                </div>
            </form>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
