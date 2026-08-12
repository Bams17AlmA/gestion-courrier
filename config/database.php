<?php
declare(strict_types=1);

/** Connexion PDO centralisée pour XAMPP. Un fichier config/local.php peut surcharger les constantes. */
if (is_file(__DIR__ . '/local.php')) {
    require_once __DIR__ . '/local.php';
}

define('DB_HOST', defined('DB_HOST') ? DB_HOST : '127.0.0.1');
define('DB_PORT', defined('DB_PORT') ? DB_PORT : '3306');
define('DB_NAME', defined('DB_NAME') ? DB_NAME : 'gestion_courrier');
define('DB_USER', defined('DB_USER') ? DB_USER : 'root');
define('DB_PASS', defined('DB_PASS') ? DB_PASS : '');

function getDBConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
        return $pdo;
    } catch (PDOException $exception) {
        error_log('[Gestion Courrier] Connexion DB impossible : ' . $exception->getMessage());
        http_response_code(503);
        exit('La base de données est momentanément indisponible. Vérifiez la configuration XAMPP.');
    }
}
