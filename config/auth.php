<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';

function login(string $email, string $password): bool
{
    $db = getDBConnection();
    $stmt = $db->prepare(
        "SELECT u.*, r.nom AS role_nom, r.code AS role_code
         FROM utilisateurs u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE u.email = :email AND u.statut = 'actif'
         LIMIT 1"
    );
    $stmt->execute(['email' => strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['mot_de_passe'])) {
        return false;
    }

    sessionLogin($user);
    logAction((int) $user['id'], 'Connexion', 'Authentification', 'Connexion réussie');
    return true;
}

function logout(): void
{
    if (isLoggedIn()) {
        logAction((int) $_SESSION['user_id'], 'Déconnexion', 'Authentification', 'Déconnexion volontaire');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
    header('Location: /gestion-courrier/pages/login.php');
    exit;
}

function logAction(int $userId, string $action, string $module, string $description = ''): void
{
    try {
        $db = getDBConnection();
        $stmt = $db->prepare(
            'INSERT INTO journal_actions (utilisateur_id, action, module, description, adresse_ip, user_agent)
             VALUES (:user_id, :action, :module, :description, :ip, :user_agent)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'Intranet', 0, 255),
        ]);
    } catch (Throwable $exception) {
        error_log('[Gestion Courrier] Journalisation impossible : ' . $exception->getMessage());
    }
}
