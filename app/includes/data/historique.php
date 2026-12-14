<?php
/**
 * Historique des demandes traitées (acceptées et refusées) avec filtres.
 */

/** Lit et nettoie les filtres envoyés dans l'URL. */
function historique_filtres(array $query): array
{
    $statut = $query['statut'] ?? '';
    $type   = $query['type'] ?? '';

    return [
        'q'      => trim((string) ($query['q'] ?? '')),
        'statut' => in_array($statut, ['acceptee', 'refusee'], true) ? $statut : '',
        'type'   => isset(TYPES_DOCUMENTS[$type]) ? $type : '',
    ];
}

/** Demandes acceptées ou refusées correspondant aux filtres, de la plus récente à la plus ancienne. */
function historique_search(array $f): array
{
    $where  = ["d.statut IN ('acceptee', 'refusee')"];
    $params = [];

    if ($f['q'] !== '') {
        $where[] = "(d.reference LIKE ? OR e.nom LIKE ? OR e.prenom LIKE ? OR e.apogee LIKE ? OR e.cin LIKE ? OR CONCAT(e.prenom, ' ', e.nom) LIKE ?)";
        $like = '%' . $f['q'] . '%';
        array_push($params, $like, $like, $like, $like, $like, $like);
    }
    if ($f['statut'] !== '') {
        $where[] = 'd.statut = ?';
        $params[] = $f['statut'];
    }
    if ($f['type'] !== '') {
        $where[] = 'd.type_document = ?';
        $params[] = $f['type'];
    }

    $sql = 'SELECT d.*, e.nom, e.prenom, e.apogee, e.cin, e.email, a.nom AS admin_nom
              FROM demandes d
              JOIN etudiants e ON e.id = d.etudiant_id
              LEFT JOIN admins a ON a.id = d.traitee_par
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY d.traitee_at DESC, d.id DESC';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
