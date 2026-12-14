<?php
/**
 * Point d'entrée commun : chaque page commence par
 *   require_once __DIR__ . '/../includes/bootstrap.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

// Couche d'accès aux données (dossier includes/data)
foreach (glob(__DIR__ . '/data/*.php') as $dataFile) {
    require_once $dataFile;
}
