<?php
require_once __DIR__ . '/../includes/bootstrap.php';
//affichage du profil et suivi des demandes administrative
$etudiant = require_etudiant();
$demandes = demandes_by_etudiant((int) $etudiant['id']);
$counts   = demandes_count_by_etudiant((int) $etudiant['id']);

$pageTitle  = 'Mon espace';
$activePage = 'espace';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Bonjour <?= e($etudiant['prenom']) ?></h2>
        <p class="muted">Retrouvez vos informations et le suivi de vos demandes de documents.</p>
    </div>
    <a href="/etudiant/demande.php" class="btn btn-primary">+ Nouvelle demande</a>
</div>

<div class="grid grid-main">
    <section class="card">
        <div class="profile-head">
            <div class="profile-avatar"><?= e(mb_substr($etudiant['prenom'], 0, 1) . mb_substr($etudiant['nom'], 0, 1)) ?></div>
            <div>
                <h2 class="mt-0"><?= e($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></h2>
                <span class="badge badge-soft"><?= e($etudiant['niveau']) ?> · <?= e($etudiant['annee_universitaire']) ?></span>
            </div>
        </div>

        <h3>Informations personnelles et académiques</h3>
        <dl class="info-list">
            <div><dt>N° Apogée</dt><dd><?= e($etudiant['apogee']) ?></dd></div>
            <div><dt>CIN</dt><dd><?= e($etudiant['cin']) ?></dd></div>
            <div><dt>Adresse email</dt><dd><?= e($etudiant['email']) ?></dd></div>
            <div><dt>Date de naissance</dt><dd><?= e(date_fr($etudiant['date_naissance'])) ?></dd></div>
            <div><dt>Filière</dt><dd><?= e($etudiant['filiere']) ?></dd></div>
            <div><dt>Niveau</dt><dd><?= e($etudiant['niveau']) ?></dd></div>
            <div><dt>Année universitaire</dt><dd><?= e($etudiant['annee_universitaire']) ?></dd></div>
            <div><dt>Établissement</dt><dd><?= e(APP_ETABLISSEMENT) ?></dd></div>
        </dl>
    </section>

    <section class="grid">
        <div class="card stat-card stat-pending">
            <span class="stat-icon">◷</span>
            <div><div class="stat-value"><?= $counts['en_attente'] ?></div><div class="stat-label">En attente</div></div>
        </div>
        <div class="card stat-card stat-ok">
            <span class="stat-icon">✓</span>
            <div><div class="stat-value"><?= $counts['acceptee'] ?></div><div class="stat-label">Acceptées</div></div>
        </div>
        <div class="card stat-card stat-ko">
            <span class="stat-icon">×</span>
            <div><div class="stat-value"><?= $counts['refusee'] ?></div><div class="stat-label">Refusées</div></div>
        </div>
    </section>
</div>

<section class="card mt-1">
    <div class="card-header">
        <h2>Mes demandes</h2>
        <a href="/etudiant/reclamation.php" class="btn btn-ghost btn-sm">✉ Faire une réclamation</a>
    </div>

    <?php if (!$demandes): ?>
        <div class="empty">
            <span class="empty-icon">—</span>
            Vous n'avez encore fait aucune demande.<br>
            <a href="/etudiant/demande.php">Demander un document</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Référence</th>
                    <th>Document</th>
                    <th>Date de demande</th>
                    <th>Statut</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($demandes as $d): ?>
                    <tr>
                        <td class="reference"><?= e($d['reference']) ?></td>
                        <td><?= e(type_label($d['type_document'])) ?></td>
                        <td><?= e(date_fr($d['created_at'], true)) ?></td>
                        <td><?= statut_badge($d['statut']) ?></td>
                        <td class="small">
                            <?php if ($d['statut'] === 'refusee'): ?>
                                <?= e($d['motif_refus']) ?><br>
                                <a href="/etudiant/reclamation.php?demande=<?= (int) $d['id'] ?>">Contester ce refus</a>
                            <?php elseif ($d['statut'] === 'acceptee'): ?>
                                Document envoyé par email le <?= e(date_fr($d['traitee_at'])) ?>
                            <?php else: ?>
                                <span class="muted">En cours de traitement</span><br>
                                <a href="/etudiant/reclamation.php?demande=<?= (int) $d['id'] ?>">Signaler un retard</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
