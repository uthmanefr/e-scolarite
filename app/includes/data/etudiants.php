<?php
/**
 * Accès aux données des étudiants (table pré-remplie).
 */

/**
 * Vérifie en même temps l'email, le N° Apogée et le CIN.
 * Retourne l'étudiant si les trois informations correspondent, sinon null.
 */
function etudiant_find_by_credentials(string $email, string $apogee, string $cin): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM etudiants
          WHERE LOWER(email) = LOWER(?) AND apogee = ? AND UPPER(cin) = UPPER(?)
          LIMIT 1'
    );
    $stmt->execute([trim($email), trim($apogee), trim($cin)]);
    return $stmt->fetch() ?: null;
}

function etudiant_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM etudiants WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** Notes d'un étudiant pour un semestre (utilisées pour le relevé de notes). */
function etudiant_notes(int $etudiantId, string $semestre): array
{
    $stmt = db()->prepare('SELECT module, note FROM notes WHERE etudiant_id = ? AND semestre = ? ORDER BY id');
    $stmt->execute([$etudiantId, $semestre]);
    return $stmt->fetchAll();
}
