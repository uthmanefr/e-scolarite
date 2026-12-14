<?php
/**
 * Bloc "Activité récente" du tableau de bord.
 */
$activites = activite_recente(8);
?>
<div class="card-header"><h2>Activité récente</h2></div>

<?php if (!$activites): ?>
    <div class="empty">Aucune activité pour le moment.</div>
<?php else: ?>
    <ul class="timeline">
        <?php foreach ($activites as $a): ?>
            <?php
            $nom = $a['prenom'] . ' ' . $a['nom'];
            if ($a['genre'] === 'demande') {
                $dot = 'en_attente';
                $texte = '<strong>' . e($nom) . '</strong> a demandé : ' . e(type_label($a['type_document']));
            } elseif ($a['genre'] === 'traitement') {
                $dot = $a['statut'];
                $texte = 'Demande ' . e($a['reference']) . ' <strong>' . e(mb_strtolower(statut_label($a['statut']))) . '</strong> (' . e($nom) . ')';
            } else {
                $dot = 'reclamation';
                $texte = '<strong>' . e($nom) . '</strong> a déposé une réclamation (' . e(OBJETS_RECLAMATION[$a['type_document']] ?? '') . ')';
            }
            ?>
            <li>
                <span class="timeline-dot <?= e($dot) ?>"></span>
                <div>
                    <?= $texte ?>
                    <time><?= e(date_fr($a['date_evt'], true)) ?></time>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
