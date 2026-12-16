<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/demande_champs.php';

require_admin();

$type = $_GET['type'] ?? 'scolarite';
if (!isset(TYPES_DOCUMENTS[$type])) {
    $type = 'scolarite';
}

$statut = $_GET['statut'] ?? 'en_attente';
$statutFiltre = isset(STATUTS_DEMANDE[$statut]) ? $statut : null;

// Demandes regroupées par type de document
$groupes  = demandes_grouped_by_type($statutFiltre);
$demandes = $groupes[$type];

$pageTitle  = 'Demandes';
$activePage = 'demandes';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Demandes par type de document</h2>
        <p class="muted">Vérifiez le document, puis validez la demande (le document est envoyé par email) ou refusez-la en indiquant une raison.</p>
    </div>
    <form method="get" class="filters-actions">
        <input type="hidden" name="type" value="<?= e($type) ?>">
        <select name="statut" onchange="this.form.submit()" aria-label="Filtrer par statut">
            <?php foreach (STATUTS_DEMANDE as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $statutFiltre === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
            <option value="toutes" <?= $statutFiltre === null ? 'selected' : '' ?>>Toutes</option>
        </select>
    </form>
</div>

<nav class="tabs">
    <?php foreach (TYPES_DOCUMENTS as $value => $label): ?>
        <a href="?type=<?= e($value) ?>&statut=<?= e($statutFiltre ?? 'toutes') ?>" class="tab<?= $value === $type ? ' active' : '' ?>">
            <?= e($label) ?><span class="count">(<?= count($groupes[$value]) ?>)</span>
        </a>
    <?php endforeach; ?>
</nav>

<section class="card">
    <?php if (!$demandes): ?>
        <div class="empty">
            <span class="empty-icon">✓</span>
            Aucune demande <?= $statutFiltre ? '« ' . e(mb_strtolower(statut_label($statutFiltre))) . ' »' : '' ?> pour ce type de document.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Référence</th>
                    <th>Étudiant</th>
                    <th>Informations supplémentaires</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($demandes as $d): ?>
                    <tr>
                        <td class="reference"><?= e($d['reference']) ?></td>
                        <td>
                            <strong><?= e($d['prenom'] . ' ' . $d['nom']) ?></strong><br>
                            <span class="small muted">Apogée <?= e($d['apogee']) ?> · CIN <?= e($d['cin']) ?></span><br>
                            <span class="small muted"><?= e($d['niveau']) ?></span>
                        </td>
                        <td>
                            <ul class="details-list">
                                <?php foreach ($d['details'] as $key => $value): if ($value === '') continue; ?>
                                    <li><span><?= e(champ_label($d['type_document'], $key)) ?> :</span> <?= e($value) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td class="small"><?= e(date_fr($d['created_at'], true)) ?></td>
                        <td>
                            <?= statut_badge($d['statut']) ?>
                            <?php if ($d['statut'] === 'refusee' && $d['motif_refus']): ?>
                                <div class="small muted mt-1"><?= e($d['motif_refus']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="/admin/document.php?id=<?= (int) $d['id'] ?>" class="btn btn-outline btn-sm" target="_blank">▤ Voir le document</a>

                                <?php if ($d['statut'] === 'en_attente'): ?>
                                    <form method="post" action="/admin/demande_traiter.php" class="inline-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                        <input type="hidden" name="action" value="valider">
                                        <button type="submit" class="btn btn-success btn-sm"
                                                data-confirm="Valider cette demande et envoyer le document à <?= e($d['email']) ?> ?">✔ Valider</button>
                                    </form>

                                    <details class="refuse-box">
                                        <summary class="btn btn-danger btn-sm">✖ Refuser</summary>
                                        <form method="post" action="/admin/demande_traiter.php" data-validate novalidate>
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                            <input type="hidden" name="action" value="refuser">
                                            <textarea name="motif" required minlength="5" placeholder="Raison du refus (envoyée à l'étudiant)"></textarea>
                                            <button type="submit" class="btn btn-danger btn-sm mt-1">Confirmer le refus</button>
                                        </form>
                                    </details>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
