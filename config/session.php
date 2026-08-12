<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /gestion-courrier/pages/login.php');
        exit;
    }
}

function requireRole(string|array $roles): void
{
    requireLogin();
    $allowed = is_array($roles) ? $roles : [$roles];
    if (!in_array($_SESSION['role_nom'] ?? '', $allowed, true)) {
        http_response_code(403);
        header('Location: /gestion-courrier/pages/dashboard.php?error=access_denied');
        exit;
    }
}

function sessionLogin(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role_nom'] = $user['role_nom'];
    $_SESSION['role_code'] = $user['role_code'] ?? null;
    $_SESSION['service_id'] = $user['service_id'] ? (int) $user['service_id'] : null;
    $_SESSION['last_activity'] = time();
}
