<?php
/**
 * Menu latéral : le contenu change selon le rôle connecté (étudiant ou administrateur).
 */
$isAdmin = current_admin() !== null;

if ($isAdmin) {
    $menu = [
        ['id' => 'dashboard',    'label' => 'Tableau de bord', 'icon' => '📊', 'href' => '/admin/dashboard.php'],
        ['id' => 'demandes',     'label' => 'Demandes',        'icon' => '📄', 'href' => '/admin/demandes.php',     'badge' => demandes_count_en_attente()],
        ['id' => 'historique',   'label' => 'Historique',      'icon' => '🕘', 'href' => '/admin/historique.php'],
        ['id' => 'reclamations', 'label' => 'Réclamations',    'icon' => '💬', 'href' => '/admin/reclamations.php', 'badge' => reclamations_count_ouvertes()],
    ];
} else {
    $menu = [
        ['id' => 'espace',           'label' => 'Mon espace',        'icon' => '🏠', 'href' => '/etudiant/espace.php'],
        ['id' => 'demande',          'label' => 'Nouvelle demande',  'icon' => '➕', 'href' => '/etudiant/demande.php'],
        ['id' => 'reclamation',      'label' => 'Réclamation',       'icon' => '✉️', 'href' => '/etudiant/reclamation.php'],
        ['id' => 'mes-reclamations', 'label' => 'Mes réclamations',  'icon' => '💬', 'href' => '/etudiant/mes_reclamations.php'],
    ];
}
?>
<aside class="sidebar" data-sidebar>
    <div class="sidebar-brand">
        <span class="brand-logo">É</span>
        <div>
            <strong><?= e(APP_NAME) ?></strong>
            <small><?= $isAdmin ? 'Administration' : 'Espace étudiant' ?></small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($menu as $item): ?>
            <a href="<?= e($item['href']) ?>" class="nav-link<?= $activePage === $item['id'] ? ' active' : '' ?>">
                <span class="nav-icon"><?= $item['icon'] ?></span>
                <span><?= e($item['label']) ?></span>
                <?php if (!empty($item['badge'])): ?>
                    <span class="nav-badge"><?= (int) $item['badge'] ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <a href="/logout.php" class="nav-link nav-logout">
        <span class="nav-icon">⏻</span><span>Déconnexion</span>
    </a>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>
