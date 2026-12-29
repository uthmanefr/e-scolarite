<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_etudiant()) {
    redirect('/etudiant/espace.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $email  = trim($_POST['email'] ?? '');
    $apogee = trim($_POST['apogee'] ?? '');
    $cin    = strtoupper(trim($_POST['cin'] ?? ''));

    if ($email === '' || $apogee === '' || $cin === '') {
        $error = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else {
        // Les trois informations sont vérifiées en même temps
        $etudiant = etudiant_find_by_credentials($email, $apogee, $cin);
        if ($etudiant) {
            login_etudiant($etudiant);
            flash('success', 'Bienvenue ' . $etudiant['prenom'] . ' !');
            redirect('/etudiant/espace.php');
        }
        $error = 'Les informations saisies (email, N° Apogée, CIN) ne correspondent à aucun étudiant.';
    }
}

$pageTitle = 'Connexion étudiant';
$layout = 'auth';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <a href="/" class="auth-back">← Accueil</a>
    <h1>Espace étudiant</h1>
    <p class="muted">Identifiez-vous avec les informations de votre dossier.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="prenom.nom@etu.escolarite.ma">
        </div>
        <div class="form-group">
            <label for="apogee">N° Apogée</label>
            <input type="text" id="apogee" name="apogee" required pattern="\d{8}" data-pattern-message="Le N° Apogée contient 8 chiffres." value="<?= e($_POST['apogee'] ?? '') ?>" placeholder="8 chiffres">
        </div>
        <div class="form-group">
            <label for="cin">CIN</label>
            <input type="text" id="cin" name="cin" required value="<?= e($_POST['cin'] ?? '') ?>" placeholder="Ex : BK123456">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
