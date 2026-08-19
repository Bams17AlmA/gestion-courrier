<?php
$params = getAppParams();
$appName = $params['nom_direction'] ?? 'Gestion Courrier';
$pageTitle = $title ?? 'Accueil';
$flashMessage = flash('global');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application intranet de gestion du courrier administratif">
    <title><?php echo e($pageTitle); ?> – <?php echo e($appName); ?></title>
    <link rel="stylesheet" href="/gestion-courrier/assets/css/style.css">
    <link rel="stylesheet" href="/gestion-courrier/assets/css/responsive.css">
</head>
<body>
<div class="app-container">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="main-content">
        <header class="top-bar">
            <button class="toggle-sidebar" type="button" aria-label="Afficher ou masquer le menu">☰</button>
            <div class="topbar-title"><span class="eyebrow">GESTION DE COURRIER ADMINISTRATIF</span><strong><?php echo e($pageTitle); ?></strong></div>
            <div class="user-info">
                <div class="user-avatar"><?php echo e(strtoupper(substr($_SESSION['user_prenom'] ?? 'U', 0, 1))); ?></div>
                <div class="user-details"><strong><?php echo e(($_SESSION['user_prenom'] ?? '') . ' ' . ($_SESSION['user_nom'] ?? '')); ?></strong><small><?php echo e($_SESSION['role_nom'] ?? 'Utilisateur'); ?></small></div>
                <a href="/gestion-courrier/logout.php" class="logout-btn" title="Se déconnecter">Sortir</a>
            </div>
        </header>
        <div class="content-wrapper">
            <?php if ($flashMessage): ?><div class="alert alert-<?php echo e($flashMessage['type']); ?>" role="status"><?php echo e($flashMessage['message']); ?></div><?php endif; ?>
