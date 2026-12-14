<?php
/**
 * Stockage et lecture des demandes de documents.
 */

const TYPES_DOCUMENTS = [
    'scolarite'  => 'Attestation de scolarité',
    'reussite'   => 'Attestation de réussite',
    'releve'     => 'Relevé de notes',
    'convention' => 'Convention de stage',
];

const STATUTS_DEMANDE = [
    'en_attente' => 'En attente',
    'acceptee'   => 'Acceptée',
    'refusee'    => 'Refusée',
];

function type_label(string $type): string
{
    return TYPES_DOCUMENTS[$type] ?? $type;
}

function statut_label(string $statut): string
{
    return STATUTS_DEMANDE[$statut] ?? $statut;
}

/** Badge HTML coloré pour un statut. */
function statut_badge(string $statut): string
{
    return '<span class="badge badge-' . e($statut) . '">' . e(statut_label($statut)) . '</span>';
}

/**
 * Enregistre une nouvelle demande et lui attribue une référence unique (ex : DEM-2026-00042).
 * Retourne la demande créée.
 */
function demande_create(int $etudiantId, string $type, array $details): array
{
    if (!isset(TYPES_DOCUMENTS[$type])) {
        throw new InvalidArgumentException('Type de document inconnu : ' . $type);
    }

    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO demandes (etudiant_id, type_document, details) VALUES (?, ?, ?)');
    $stmt->execute([$etudiantId, $type, json_encode($details, JSON_UNESCAPED_UNICODE)]);

    $id = (int) $pdo->lastInsertId();
    $reference = sprintf('DEM-%s-%05d', date('Y'), $id);
    $pdo->prepare('UPDATE demandes SET reference = ? WHERE id = ?')->execute([$reference, $id]);

    return demande_find($id);
}

/** Une demande avec les informations de l'étudiant. */
function demande_find(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT d.*, e.nom, e.prenom, e.email, e.apogee, e.cin, e.filiere, e.niveau,
                e.date_naissance, e.annee_universitaire AS annee_etudiant
           FROM demandes d
           JOIN etudiants e ON e.id = d.etudiant_id
          WHERE d.id = ?'
    );
    $stmt->execute([$id]);
    $demande = $stmt->fetch();
    return $demande ? demande_hydrate($demande) : null;
}

/** Toutes les demandes d'un étudiant, de la plus récente à la plus ancienne. */
function demandes_by_etudiant(int $etudiantId): array
{
    $stmt = db()->prepare('SELECT * FROM demandes WHERE etudiant_id = ? ORDER BY created_at DESC, id DESC');
    $stmt->execute([$etudiantId]);
    return array_map('demande_hydrate', $stmt->fetchAll());
}

/** Nombre de demandes d'un étudiant par statut. */
function demandes_count_by_etudiant(int $etudiantId): array
{
    $counts = array_fill_keys(array_keys(STATUTS_DEMANDE), 0);
    $stmt = db()->prepare('SELECT statut, COUNT(*) AS n FROM demandes WHERE etudiant_id = ? GROUP BY statut');
    $stmt->execute([$etudiantId]);
    foreach ($stmt->fetchAll() as $row) {
        $counts[$row['statut']] = (int) $row['n'];
    }
    return $counts;
}

/**
 * Demandes regroupées par type de document (pour l'espace administration).
 * $statut : 'en_attente', 'acceptee', 'refusee' ou null pour toutes.
 */
function demandes_grouped_by_type(?string $statut = 'en_attente'): array
{
    $sql = 'SELECT d.*, e.nom, e.prenom, e.email, e.apogee, e.cin, e.filiere, e.niveau
              FROM demandes d
              JOIN etudiants e ON e.id = d.etudiant_id';
    $params = [];
    if ($statut !== null) {
        $sql .= ' WHERE d.statut = ?';
        $params[] = $statut;
    }
    $sql .= ' ORDER BY d.created_at ASC';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    $groups = array_fill_keys(array_keys(TYPES_DOCUMENTS), []);
    foreach ($stmt->fetchAll() as $row) {
        $groups[$row['type_document']][] = demande_hydrate($row);
    }
    return $groups;
}

function demandes_count_en_attente(): int
{
    return (int) db()->query("SELECT COUNT(*) FROM demandes WHERE statut = 'en_attente'")->fetchColumn();
}

/** Accepte ou refuse une demande. */
function demande_update_statut(int $id, string $statut, ?string $motif, int $adminId): bool
{
    if (!in_array($statut, ['acceptee', 'refusee'], true)) {
        throw new InvalidArgumentException('Statut invalide : ' . $statut);
    }

    $stmt = db()->prepare(
        "UPDATE demandes
            SET statut = ?, motif_refus = ?, traitee_at = NOW(), traitee_par = ?
          WHERE id = ? AND statut = 'en_attente'"
    );
    $stmt->execute([$statut, $statut === 'refusee' ? $motif : null, $adminId, $id]);
    return $stmt->rowCount() === 1;
}

/** Décode le champ JSON "details". */
function demande_hydrate(array $demande): array
{
    $demande['details'] = json_decode($demande['details'] ?? '', true) ?: [];
    return $demande;
}
