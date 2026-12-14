<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (current_admin()) {
    redirect('/admin/dashboard.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Veuillez saisir votre identifiant et votre mot de passe.';
    } elseif (attempt_admin_login($username, $password)) {
        redirect('/admin/dashboard.php');
    } else {
        $error = 'Identifiant ou mot de passe incorrect.';
    }
}

$pageTitle = 'Connexion administration';
$layout = 'auth';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-card">
    <a href="/" class="auth-back">← Accueil</a>
    <h1>Espace administration</h1>
    <p class="muted">Accès réservé au service de scolarité.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="username">Identifiant</label>
            <input type="text" id="username" name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
