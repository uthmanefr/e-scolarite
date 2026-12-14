<?php
/**
 * API JSON utilisée par le graphique du tableau de bord (assets/js/dashboard.js).
 */
require_once __DIR__ . '/../../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (!current_admin()) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

echo json_encode([
    'statuts' => stats_par_statut(),
    'types'   => array_values(stats_par_type()),
], JSON_UNESCAPED_UNICODE);
