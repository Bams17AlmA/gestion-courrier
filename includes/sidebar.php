<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="/gestion-courrier/assets/images/logo/logo.png" alt="Emblème du Gouvernement de la RDC" class="logo">
        <div><strong>G-Courrier</strong><small>Secrétariat général</small></div>
    </div>
    <div class="sidebar-context"><span class="flag-stripe"></span><span>MINEDU-NC · RDC</span></div>
    <nav class="sidebar-nav" aria-label="Navigation principale">
        <a class="nav-item" href="/gestion-courrier/pages/dashboard.php"><span class="nav-icon">⌂</span><span>Tableau de bord</span></a>
        <div class="nav-label">Gestion du courrier</div>
        <a class="nav-item" href="/gestion-courrier/pages/courriers/entrant/liste.php"><span class="nav-icon">↓</span><span>Courriers entrants</span></a>
        <a class="nav-item" href="/gestion-courrier/pages/courriers/sortant/liste.php"><span class="nav-icon">↑</span><span>Courriers sortants</span></a>
        <a class="nav-item" href="/gestion-courrier/pages/recherche/index.php"><span class="nav-icon">⌕</span><span>Recherche avancée</span></a>
        <a class="nav-item" href="/gestion-courrier/pages/notifications/index.php"><span class="nav-icon">!</span><span>Notifications</span></a>
        <a class="nav-item" href="/gestion-courrier/pages/archives/liste.php"><span class="nav-icon">▣</span><span>Archives</span></a>
        <div class="nav-label">Pilotage</div>
        <a class="nav-item" href="/gestion-courrier/pages/rapports/index.php"><span class="nav-icon">▥</span><span>Rapports & statistiques</span></a>
        <?php if (in_array($_SESSION['role_nom'] ?? '', ['Administrateur', 'Directeur'], true)): ?>
            <div class="nav-label">Administration</div>
            <a class="nav-item" href="/gestion-courrier/pages/utilisateurs/liste.php"><span class="nav-icon">◎</span><span>Utilisateurs</span></a>
            <a class="nav-item" href="/gestion-courrier/pages/services/liste.php"><span class="nav-icon">▦</span><span>Services</span></a>
        <?php endif; ?>
        <?php if (($_SESSION['role_nom'] ?? '') === 'Administrateur'): ?>
            <a class="nav-item" href="/gestion-courrier/pages/parametres/index.php"><span class="nav-icon">⚙</span><span>Paramètres</span></a>
            <a class="nav-item" href="/gestion-courrier/pages/logs/index.php"><span class="nav-icon">≡</span><span>Journal d’activité</span></a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer"><span class="status-dot"></span><span>Serveur local actif</span></div>
</aside>
