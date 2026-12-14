<?php
/**
 * Lanceur des tests automatisés d'E-Scolarité.
 *
 * Avec Docker :   docker compose exec web php /var/www/tests/run.php
 *
 * Les tests qui écrivent en base sont exécutés dans une transaction annulée à la fin :
 * la base de démonstration n'est jamais modifiée.
 */

$appDir = is_dir(__DIR__ . '/../html') ? __DIR__ . '/../html' : __DIR__ . '/../app';
define('APP_DIR', realpath($appDir));

putenv('MAIL_TRANSPORT=log');
require APP_DIR . '/includes/bootstrap.php';

/* ---------- Mini-framework de test ---------- */

$GLOBALS['results'] = ['ok' => 0, 'ko' => 0, 'failures' => []];

function test(string $name, callable $fn): void
{
    try {
        $fn();
        $GLOBALS['results']['ok']++;
        echo "  \033[32m✔\033[0m $name\n";
    } catch (Throwable $e) {
        $GLOBALS['results']['ko']++;
        $GLOBALS['results']['failures'][] = "$name : " . $e->getMessage();
        echo "  \033[31m✘ $name\033[0m\n      → " . $e->getMessage() . "\n";
    }
}

function assert_true($value, string $message = 'La condition devrait être vraie'): void
{
    if ($value !== true) {
        throw new RuntimeException($message);
    }
}

function assert_false($value, string $message = 'La condition devrait être fausse'): void
{
    if ($value !== false) {
        throw new RuntimeException($message);
    }
}

function assert_equals($expected, $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(($message ? "$message — " : '') . 'attendu ' . var_export($expected, true) . ', obtenu ' . var_export($actual, true));
    }
}

function assert_contains(string $needle, string $haystack, string $message = ''): void
{
    if (!str_contains($haystack, $needle)) {
        throw new RuntimeException($message ?: "« $needle » est absent du texte");
    }
}

function section(string $title): void
{
    echo "\n\033[1m$title\033[0m\n";
}

/* ---------- Exécution des fichiers de test ---------- */

echo "Tests E-Scolarité\n=================\n";

foreach (glob(__DIR__ . '/*Test.php') as $file) {
    require $file;
}

$r = $GLOBALS['results'];
echo "\n-----------------\n";
echo sprintf("%d test(s) réussi(s), %d échec(s)\n", $r['ok'], $r['ko']);
exit($r['ko'] > 0 ? 1 : 0);
