<?php
/**
 * Statistiques pour le tableau de bord administrateur.
 */

/** Nombre de demandes par statut + total. */
function stats_par_statut(): array
{
    $stats = ['total' => 0, 'en_attente' => 0, 'acceptee' => 0, 'refusee' => 0];
    foreach (db()->query('SELECT statut, COUNT(*) AS n FROM demandes GROUP BY statut') as $row) {
        $stats[$row['statut']] = (int) $row['n'];
        $stats['total'] += (int) $row['n'];
    }
    return $stats;
}

/** Nombre de demandes par type de document, détaillé par statut. */
function stats_par_type(): array
{
    $stats = [];
    foreach (TYPES_DOCUMENTS as $type => $label) {
        $stats[$type] = ['label' => $label, 'en_attente' => 0, 'acceptee' => 0, 'refusee' => 0];
    }
    $sql = 'SELECT type_document, statut, COUNT(*) AS n FROM demandes GROUP BY type_document, statut';
    foreach (db()->query($sql) as $row) {
        $stats[$row['type_document']][$row['statut']] = (int) $row['n'];
    }
    return $stats;
}

/**
 * Activité récente : nouvelles demandes, demandes traitées et réclamations, triées par date.
 */
function activite_recente(int $limite = 8): array
{
    $sql = "
        SELECT 'demande' AS genre, d.id, d.reference, d.type_document, d.statut, d.created_at AS date_evt, e.prenom, e.nom
          FROM demandes d JOIN etudiants e ON e.id = d.etudiant_id
        UNION ALL
        SELECT 'traitement', d.id, d.reference, d.type_document, d.statut, d.traitee_at, e.prenom, e.nom
          FROM demandes d JOIN etudiants e ON e.id = d.etudiant_id
         WHERE d.traitee_at IS NOT NULL
        UNION ALL
        SELECT 'reclamation', r.id, NULL, r.objet, r.statut, r.created_at, e.prenom, e.nom
          FROM reclamations r JOIN etudiants e ON e.id = r.etudiant_id
        ORDER BY date_evt DESC
        LIMIT " . (int) $limite;

    return db()->query($sql)->fetchAll();
}
