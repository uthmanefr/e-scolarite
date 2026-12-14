<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/demande_champs.php';

$etudiant = require_etudiant();

// Valeurs à réafficher après une erreur de validation
$errors  = $_SESSION['demande_errors'] ?? [];
$oldData = $_SESSION['demande_old'] ?? [];
unset($_SESSION['demande_errors'], $_SESSION['demande_old']);

$selectedType = $oldData['type_document'] ?? ($_GET['type'] ?? '');

$pageTitle   = 'Nouvelle demande';
$activePage  = 'demande';
$pageScripts = ['/assets/js/demande.js'];
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Demander un document officiel</h2>
        <p class="muted">Vos informations sont vérifiées avec votre dossier avant l'enregistrement de la demande.</p>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <strong>La demande n'a pas été enregistrée :</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/etudiant/demande_enregistrer.php" class="card form" id="demande-form" novalidate data-validate>
    <?= csrf_field() ?>

    <div class="form-section">
        <div class="form-section-title">1. Identification</div>
        <div class="form-row">
            <div class="form-group">
                <label for="email">Adresse email <span class="req">*</span></label>
                <input type="email" id="email" name="email" required value="<?= e($oldData['email'] ?? $etudiant['email']) ?>">
            </div>
            <div class="form-group">
                <label for="apogee">N° Apogée <span class="req">*</span></label>
                <input type="text" id="apogee" name="apogee" required pattern="\d{8}" data-pattern-message="Le N° Apogée contient 8 chiffres."
                       value="<?= e($oldData['apogee'] ?? $etudiant['apogee']) ?>">
            </div>
            <div class="form-group">
                <label for="cin">CIN <span class="req">*</span></label>
                <input type="text" id="cin" name="cin" required value="<?= e($oldData['cin'] ?? $etudiant['cin']) ?>">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">2. Type de document</div>
        <div class="form-group">
            <label for="type_document">Document demandé <span class="req">*</span></label>
            <select id="type_document" name="type_document" required>
                <option value="">— Choisir un document —</option>
                <?php foreach (TYPES_DOCUMENTS as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $selectedType === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php foreach (champs_par_type() as $type => $champs): ?>
        <div class="form-section" data-details-for="<?= e($type) ?>" hidden>
            <div class="form-section-title">3. Informations supplémentaires — <?= e(type_label($type)) ?></div>
            <div class="form-row">
                <?php foreach ($champs as $champ): ?>
                    <?= render_champ($type, $champ, $oldData['details'][$type] ?? []) ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="form-actions">
        <a href="/etudiant/espace.php" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">Envoyer la demande</button>
    </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
