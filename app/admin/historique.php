<?php
require_once __DIR__ . '/../includes/bootstrap.php';
//consultation et filtrage des demandes acceptees et refusees
require_admin();

$filtres = historique_filtres($_GET);
$lignes  = historique_search($filtres);
$total   = count($lignes);
$actifs  = array_filter($filtres, fn($v) => $v !== '');

$pageTitle   = 'Historique';
$activePage  = 'historique';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Historique des demandes traitées</h2>
        <p class="muted"><?= $total ?> demande(s) acceptée(s) ou refusée(s)<?= $actifs ? ' correspondant aux filtres' : '' ?>.</p>
    </div>
</div>

<form method="get" class="card filters">
    <div class="form-group">
        <label for="q">Recherche</label>
        <input type="text" id="q" name="q" value="<?= e($filtres['q']) ?>" placeholder="Nom, Apogée, CIN ou référence">
    </div>
    <div class="form-group">
        <label for="statut">Statut</label>
        <select id="statut" name="statut">
            <option value="">Tous</option>
            <option value="acceptee" <?= $filtres['statut'] === 'acceptee' ? 'selected' : '' ?>>Acceptée</option>
            <option value="refusee" <?= $filtres['statut'] === 'refusee' ? 'selected' : '' ?>>Refusée</option>
        </select>
    </div>
    <div class="form-group">
        <label for="type">Document</label>
        <select id="type" name="type">
            <option value="">Tous</option>
            <?php foreach (TYPES_DOCUMENTS as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $filtres['type'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filters-actions">
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="/admin/historique.php" class="btn btn-ghost" title="Réinitialiser">↺</a>
    </div>
</form>

<section class="card">
    <?php if (!$lignes): ?>
        <div class="empty"><span class="empty-icon">⌕</span>Aucune demande ne correspond à ces critères.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Référence</th>
                    <th>Étudiant</th>
                    <th>Document</th>
                    <th>Demandée le</th>
                    <th>Traitée le</th>
                    <th>Statut</th>
                    <th>Par</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($lignes as $l): ?>
                    <tr>
                        <td class="reference"><?= e($l['reference']) ?></td>
                        <td>
                            <?= e($l['prenom'] . ' ' . $l['nom']) ?><br>
                            <span class="small muted"><?= e($l['apogee']) ?> · <?= e($l['cin']) ?></span>
                        </td>
                        <td><?= e(type_label($l['type_document'])) ?></td>
                        <td class="small"><?= e(date_fr($l['created_at'])) ?></td>
                        <td class="small"><?= e(date_fr($l['traitee_at'], true)) ?></td>
                        <td>
                            <?= statut_badge($l['statut']) ?>
                            <?php if ($l['statut'] === 'refusee'): ?>
                                <div class="small muted"><?= e($l['motif_refus']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= e($l['admin_nom'] ?? '—') ?></td>
                        <td><a href="/admin/document.php?id=<?= (int) $l['id'] ?>" target="_blank" class="btn btn-ghost btn-sm" title="Voir le document">▤</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
