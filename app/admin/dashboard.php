<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$admin = require_admin();

$stats        = stats_par_statut();
$reclamations = reclamations_count_ouvertes();

$pageTitle   = 'Tableau de bord';
$activePage  = 'dashboard';
$pageScripts = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js', '/assets/js/dashboard.js'];
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Bonjour <?= e($admin['nom']) ?></h2>
        <p class="muted">Vue d'ensemble des demandes de documents au <?= date('d/m/Y') ?>.</p>
    </div>
    <a href="/admin/demandes.php" class="btn btn-primary">Traiter les demandes en attente</a>
</div>

<div class="grid grid-stats">
    <div class="card stat-card stat-total">
        <span class="stat-icon">▤</span>
        <div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Demandes au total</div></div>
    </div>
    <a class="card stat-card stat-pending" href="/admin/demandes.php?statut=en_attente">
        <span class="stat-icon">◷</span>
        <div><div class="stat-value"><?= $stats['en_attente'] ?></div><div class="stat-label">En attente</div></div>
    </a>
    <a class="card stat-card stat-ok" href="/admin/historique.php?statut=acceptee">
        <span class="stat-icon">✓</span>
        <div><div class="stat-value"><?= $stats['acceptee'] ?></div><div class="stat-label">Acceptées</div></div>
    </a>
    <a class="card stat-card stat-ko" href="/admin/historique.php?statut=refusee">
        <span class="stat-icon">×</span>
        <div><div class="stat-value"><?= $stats['refusee'] ?></div><div class="stat-label">Refusées</div></div>
    </a>
    <a class="card stat-card stat-claims" href="/admin/reclamations.php">
        <span class="stat-icon">▱</span>
        <div><div class="stat-value"><?= $reclamations ?></div><div class="stat-label">Réclamations ouvertes</div></div>
    </a>
</div>

<div class="grid grid-main mt-1">
    <section class="card">
        <div class="card-header"><h2>Demandes par type de document</h2></div>
        <div class="chart-box"><canvas id="chart-types" aria-label="Demandes par type"></canvas></div>
    </section>
    <section class="card">
        <?php require __DIR__ . '/../includes/partials/activite_recente.php'; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
