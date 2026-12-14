<?php
/**
 * Téléchargement / aperçu du document demandé (vérification avant acceptation).
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/documents.php';

require_admin();

$demande = demande_find((int) ($_GET['id'] ?? 0));
if (!$demande) {
    http_response_code(404);
    exit('Demande introuvable.');
}

$pdf = document_generer_pdf($demande);
$disposition = isset($_GET['download']) ? 'attachment' : 'inline';

header('Content-Type: application/pdf');
header('Content-Disposition: ' . $disposition . '; filename="' . document_nom_fichier($demande) . '"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
