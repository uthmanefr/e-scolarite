<?php
/**
 * Authentification : étudiants (email + N° Apogée + CIN) et administrateurs (login + mot de passe).
 */

/* ---------- Étudiants ---------- */

function login_etudiant(array $etudiant): void
{
    session_regenerate_id(true);
    $_SESSION['etudiant_id'] = (int) $etudiant['id'];
    unset($_SESSION['admin_id']);
}

function current_etudiant(): ?array
{
    static $cache = null;
    if (empty($_SESSION['etudiant_id'])) {
        return null;
    }
    if ($cache === null) {
        $cache = etudiant_find((int) $_SESSION['etudiant_id']);
    }
    return $cache;
}

function require_etudiant(): array
{
    $etudiant = current_etudiant();
    if (!$etudiant) {
        flash('warning', 'Veuillez vous identifier pour accéder à votre espace.');
        redirect('/login.php');
    }
    return $etudiant;
}

/* ---------- Administrateurs ---------- */

function admin_find_by_username(string $username): ?array
{
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch() ?: null;
}

function admin_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, username, nom FROM admins WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function attempt_admin_login(string $username, string $password): ?array
{
    $admin = admin_find_by_username($username);
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        unset($_SESSION['etudiant_id']);
        return $admin;
    }
    return null;
}

function current_admin(): ?array
{
    static $cache = null;
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    if ($cache === null) {
        $cache = admin_find((int) $_SESSION['admin_id']);
    }
    return $cache;
}

function require_admin(): array
{
    $admin = current_admin();
    if (!$admin) {
        flash('warning', 'Veuillez vous connecter à l\'espace administration.');
        redirect('/admin/login.php');
    }
    return $admin;
}

/* ---------- Déconnexion ---------- */

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
