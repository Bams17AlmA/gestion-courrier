<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

// Redirection vers la page de connexion si l'utilisateur n'est pas authentifié
if (!isLoggedIn()) {
    header('Location: pages/login.php');
    exit();
}

// Redirection vers le tableau de bord si l'utilisateur est authentifié
header('Location: pages/dashboard.php');
exit();

?>
