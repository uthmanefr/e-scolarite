<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Si déjà connecté, on renvoie directement vers le bon espace
if (current_etudiant()) {
    redirect('/etudiant/espace.php');
}
if (current_admin()) {
    redirect('/admin/dashboard.php');
}

$pageTitle = 'Accueil';
$layout = 'auth';
require __DIR__ . '/includes/header.php';
?>
<div class="landing">
    <div class="landing-intro">
        <span class="badge badge-soft">Plateforme des services étudiants</span>
        <h1><?= e(APP_NAME) ?></h1>
        <p>Demandez vos documents officiels en ligne (attestations, relevés de notes, conventions de stage),
            suivez leur traitement et contactez le service de scolarité en cas de problème.</p>
    </div>

    <div class="landing-cards">
        <a class="landing-card" href="/login.php">
            <span class="landing-icon">É</span>
            <h2>Espace étudiant</h2>
            <p>Connexion avec votre email, N° Apogée et CIN.</p>
            <span class="btn btn-primary">Accéder</span>
        </a>
        <a class="landing-card" href="/admin/login.php">
            <span class="landing-icon">🗂️</span>
            <h2>Espace administration</h2>
            <p>Réservé au personnel du service de scolarité.</p>
            <span class="btn btn-outline">Se connecter</span>
        </a>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
