<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$etudiant = require_etudiant();
$demandes = demandes_by_etudiant((int) $etudiant['id']);

$errors  = $_SESSION['reclamation_errors'] ?? [];
$oldData = $_SESSION['reclamation_old'] ?? [];
unset($_SESSION['reclamation_errors'], $_SESSION['reclamation_old']);

$selectedDemande = (string) ($oldData['demande_id'] ?? ($_GET['demande'] ?? ''));
$selectedObjet   = (string) ($oldData['objet'] ?? '');


$pageTitle  = 'Réclamation';
$activePage = 'reclamation';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h2 class="mt-0">Déposer une réclamation</h2>
        <p class="muted">Un document tarde à arriver ou votre demande a été refusée ? Expliquez-nous la situation.</p>
    </div>
    <a href="/etudiant/mes_reclamations.php" class="btn btn-ghost">Mes réclamations</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <strong>La réclamation n'a pas été envoyée :</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" action="/etudiant/reclamation_enregistrer.php" class="card form" data-validate novalidate>
    <?= csrf_field() ?>

    <div class="form-row">
        <div class="form-group">
            <label for="demande_id">Demande concernée</label>
            <select id="demande_id" name="demande_id">
                <option value="">— Aucune demande en particulier —</option>
                <?php foreach ($demandes as $d): ?>
                    <option value="<?= (int) $d['id'] ?>" <?= $selectedDemande === (string) $d['id'] ? 'selected' : '' ?>>
                        <?= e($d['reference'] . ' · ' . type_label($d['type_document']) . ' · ' . statut_label($d['statut'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="hint">Choisissez la demande en retard ou refusée.</div>
        </div>
        <div class="form-group">
            <label for="objet">Objet <span class="req">*</span></label>
            <select id="objet" name="objet" required>
                <option value="">— Choisir —</option>
                <?php foreach (OBJETS_RECLAMATION as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $selectedObjet === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="message">Message <span class="req">*</span></label>
        <textarea id="message" name="message" required minlength="10" maxlength="2000"
                  placeholder="Décrivez votre problème (date de la demande, urgence, explication du refus contesté...)"><?= e($oldData['message'] ?? '') ?></textarea>
    </div>

    <div class="form-actions">
        <a href="/etudiant/espace.php" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">Envoyer la réclamation</button>
    </div>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
