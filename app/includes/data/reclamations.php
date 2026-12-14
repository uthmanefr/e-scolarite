<?php
/**
 * Stockage et lecture des réclamations.
 */

const OBJETS_RECLAMATION = [
    'retard' => 'Retard de traitement',
    'refus'  => 'Contestation d\'un refus',
    'autre'  => 'Autre',
];

const STATUTS_RECLAMATION = [
    'ouverte' => 'En cours',
    'traitee' => 'Traitée',
];

function reclamation_statut_badge(string $statut): string
{
    return '<span class="badge badge-' . e($statut) . '">' . e(STATUTS_RECLAMATION[$statut] ?? $statut) . '</span>';
}

function reclamation_create(int $etudiantId, ?int $demandeId, string $objet, string $message): int
{
    if (!isset(OBJETS_RECLAMATION[$objet])) {
        throw new InvalidArgumentException('Objet de réclamation inconnu : ' . $objet);
    }

    $stmt = db()->prepare('INSERT INTO reclamations (etudiant_id, demande_id, objet, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$etudiantId, $demandeId, $objet, $message]);
    return (int) db()->lastInsertId();
}

function reclamation_find(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT r.*, e.nom, e.prenom, e.email, e.apogee,
                d.reference, d.type_document, d.statut AS demande_statut
           FROM reclamations r
           JOIN etudiants e ON e.id = r.etudiant_id
           LEFT JOIN demandes d ON d.id = r.demande_id
          WHERE r.id = ?'
    );
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function reclamations_by_etudiant(int $etudiantId): array
{
    $stmt = db()->prepare(
        'SELECT r.*, d.reference, d.type_document
           FROM reclamations r
           LEFT JOIN demandes d ON d.id = r.demande_id
          WHERE r.etudiant_id = ?
          ORDER BY r.created_at DESC'
    );
    $stmt->execute([$etudiantId]);
    return $stmt->fetchAll();
}

/** Liste des réclamations pour l'administration ($statut : 'ouverte', 'traitee' ou null). */
function reclamations_list(?string $statut = null): array
{
    $sql = 'SELECT r.*, e.nom, e.prenom, e.email, e.apogee,
                   d.reference, d.type_document, d.statut AS demande_statut
              FROM reclamations r
              JOIN etudiants e ON e.id = r.etudiant_id
              LEFT JOIN demandes d ON d.id = r.demande_id';
    $params = [];
    if ($statut !== null) {
        $sql .= ' WHERE r.statut = ?';
        $params[] = $statut;
    }
    $sql .= " ORDER BY (r.statut = 'ouverte') DESC, r.created_at DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function reclamation_repondre(int $id, string $reponse, int $adminId): bool
{
    $stmt = db()->prepare(
        "UPDATE reclamations
            SET reponse = ?, statut = 'traitee', repondue_at = NOW(), repondue_par = ?
          WHERE id = ?"
    );
    $stmt->execute([$reponse, $adminId, $id]);
    return $stmt->rowCount() === 1;
}

function reclamations_count_ouvertes(): int
{
    return (int) db()->query("SELECT COUNT(*) FROM reclamations WHERE statut = 'ouverte'")->fetchColumn();
}
