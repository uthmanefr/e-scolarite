<?php
/**
 * Configuration générale de l'application E-Scolarité.
 * Les valeurs peuvent être surchargées par des variables d'environnement (voir docker-compose.yml).
 */

function env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

define('APP_NAME', 'E-Scolarité');
define('APP_ETABLISSEMENT', env('APP_ETABLISSEMENT', 'École Centrale Casablanca'));
define('APP_URL', rtrim(env('APP_URL', 'http://localhost:8080'), '/'));

define('DB_HOST', env('DB_HOST', 'db'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'escolarite'));
define('DB_USER', env('DB_USER', 'escolarite'));
define('DB_PASS', env('DB_PASS', 'escolarite'));

// Emails : "mail" = envoi réel via msmtp (Mailpit en local), "log" = enregistrement dans storage/mails
define('MAIL_TRANSPORT', env('MAIL_TRANSPORT', 'mail'));
define('MAIL_FROM', env('MAIL_FROM', 'no-reply@e-scolarite.local'));
define('MAIL_FROM_NAME', env('MAIL_FROM_NAME', 'Service de scolarité'));

define('STORAGE_PATH', __DIR__ . '/../storage');

date_default_timezone_set('Africa/Casablanca');
