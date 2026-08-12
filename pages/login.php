<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

if (isLoggedIn()) redirect('pages/dashboard.php');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Veuillez saisir une adresse électronique et un mot de passe valides.';
    } elseif (!login($email, $password)) {
        $error = 'Identifiants incorrects ou compte désactivé.';
    } else {
        redirect('pages/dashboard.php');
    }
}
$params = getAppParams();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion – <?php echo e($params['nom_direction'] ?? 'Gestion Courrier'); ?></title>
    <link rel="stylesheet" href="/gestion-courrier/assets/css/style.css"><link rel="stylesheet" href="/gestion-courrier/assets/css/responsive.css">
</head>
<body>
<div class="login-page">
    <section class="login-visual">
        <div class="login-brand"><img src="/gestion-courrier/assets/images/logo/logo.png" alt="Emblème officiel de la RDC"><div><strong>G-Courrier</strong><small>Plateforme intranet de suivi administratif</small></div></div>
        <h1>La circulation du courrier, avec méthode et traçabilité.</h1>
        <p>Un espace de travail sécurisé pour enregistrer, orienter, traiter et archiver les correspondances administratives.</p>
        <div class="login-points"><div><span class="point">✓</span> Numérotation et recherche rapides</div><div><span class="point">✓</span> Affectation suivie de bout en bout</div><div><span class="point">✓</span> Fonctionnement local sans Internet</div></div>
    </section>
    <section class="login-panel">
        <div class="login-card">
            <span class="eyebrow">ACCÈS AU SERVICE</span><h2>Se connecter</h2><p class="intro">Utilisez votre compte administratif pour accéder à votre espace.</p>
            <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo e($error); ?></div><?php endif; ?>
            <form method="post" novalidate>
                <?php echo csrfField(); ?>
                <div class="form-group"><label for="email">Adresse e-mail <span class="required">*</span></label><input class="form-control" type="email" id="email" name="email" autocomplete="username" required value="<?php echo e($_POST['email'] ?? ''); ?>"></div>
                <div class="form-group"><label for="password">Mot de passe <span class="required">*</span></label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div>
                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px">Ouvrir ma session</button>
            </form>
            <div class="login-footer"><strong><?php echo e($params['nom_direction'] ?? 'Administration'); ?></strong><br>Application locale · Version 1.0</div>
        </div>
    </section>
</div>
</body>
</html>
