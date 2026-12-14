<?php
/**
 * En-tête commun.
 * Variables attendues avant l'inclusion :
 *   $pageTitle  (string)  titre de la page
 *   $layout     (string)  'auth' pour les pages sans menu (accueil, connexion), sinon 'app'
 *   $activePage (string)  identifiant du lien actif dans le menu latéral
 */
$pageTitle  = $pageTitle ?? APP_NAME;
$layout     = $layout ?? 'app';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="layout-<?= e($layout) ?>">

<?php if ($layout === 'auth'): ?>
<main class="auth-main">
    <?php foreach (flash_messages() as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
<div class="app">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="app-content">
        <header class="topbar">
            <button class="sidebar-toggle" type="button" aria-label="Ouvrir le menu" data-sidebar-toggle>☰</button>
            <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
            <div class="topbar-user">
                <?php if ($u = current_admin()): ?>
                    <span class="avatar"><?= e(mb_substr($u['nom'], 0, 1)) ?></span>
                    <span class="topbar-name"><?= e($u['nom']) ?><small>Administrateur</small></span>
                <?php elseif ($u = current_etudiant()): ?>
                    <span class="avatar"><?= e(mb_substr($u['prenom'], 0, 1)) ?></span>
                    <span class="topbar-name"><?= e($u['prenom'] . ' ' . $u['nom']) ?><small>Étudiant · <?= e($u['apogee']) ?></small></span>
                <?php endif; ?>
            </div>
        </header>

        <main class="page">
            <?php foreach (flash_messages() as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible><?= e($flash['message']) ?></div>
            <?php endforeach; ?>
<?php endif; ?>
