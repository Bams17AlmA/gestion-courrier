<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$db = getDBConnection();
$isAgent = ($_SESSION['role_nom'] ?? '') === 'Agent';
$serviceId = (int) ($_SESSION['service_id'] ?? 0);
$incomingScope = $isAgent ? " AND EXISTS (SELECT 1 FROM affectations ax WHERE ax.courrier_entrant_id = ce.id AND (ax.responsable_id = :uid OR ax.service_id = :sid))" : '';
$scopeParams = $isAgent ? ['uid' => currentUserId(), 'sid' => $serviceId] : [];

function dashboardCount(PDO $db, string $sql, array $params = []): int { $stmt = $db->prepare($sql); $stmt->execute($params); return (int) $stmt->fetchColumn(); }
$stats = [
    'entrants' => dashboardCount($db, 'SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.statut <> \'archive\'' . $incomingScope, $scopeParams),
    'sortants' => $isAgent ? 0 : dashboardCount($db, "SELECT COUNT(*) FROM courriers_sortants WHERE statut <> 'archive'"),
    'today' => dashboardCount($db, "SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.date_reception = CURRENT_DATE AND ce.statut <> 'archive'" . $incomingScope, $scopeParams),
    'urgents' => dashboardCount($db, "SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.urgence <> 'normale' AND ce.statut <> 'archive'" . $incomingScope, $scopeParams),
    'pending' => dashboardCount($db, "SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.statut IN ('en_attente','en_cours')" . $incomingScope, $scopeParams),
    'treated' => dashboardCount($db, "SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.statut = 'traite'" . $incomingScope, $scopeParams),
];
$recentSql = "SELECT ce.*, s.nom AS service_nom FROM courriers_entrants ce LEFT JOIN services s ON s.id = ce.service_concerne_id WHERE ce.statut <> 'archive'" . $incomingScope . ' ORDER BY ce.created_at DESC LIMIT 7';
$stmt = $db->prepare($recentSql); $stmt->execute($scopeParams); $recent = $stmt->fetchAll();
$distribution = [];
foreach (['en_attente','en_cours','traite','archive'] as $status) {
    $distribution[$status] = dashboardCount($db, 'SELECT COUNT(*) FROM courriers_entrants ce WHERE ce.statut = :status' . $incomingScope, array_merge(['status' => $status], $scopeParams));
}
$maxDistribution = max(1, ...array_values($distribution));
$title = 'Tableau de bord';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">VUE D’ENSEMBLE</span><h1>Bonjour, <?php echo e($_SESSION['user_prenom'] ?? ''); ?></h1><p>Voici l’état actuel du circuit du courrier administratif.</p></div><div class="heading-actions"><a class="btn btn-secondary" href="<?php echo url('pages/recherche/index.php'); ?>">⌕ Rechercher</a><?php if (canManageCourriers()): ?><a class="btn btn-primary" href="<?php echo url('pages/courriers/entrant/ajouter.php'); ?>">＋ Nouveau courrier</a><?php endif; ?></div></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon">↓</div><h4>Courriers entrants</h4><p><?php echo $stats['entrants']; ?></p></div>
    <div class="stat-card"><div class="stat-icon">↑</div><h4>Courriers sortants</h4><p><?php echo $stats['sortants']; ?></p></div>
    <div class="stat-card warning"><div class="stat-icon">◷</div><h4>Reçus aujourd’hui</h4><p><?php echo $stats['today']; ?></p></div>
    <div class="stat-card urgent"><div class="stat-icon">!</div><h4>Priorités urgentes</h4><p><?php echo $stats['urgents']; ?></p></div>
    <div class="stat-card"><div class="stat-icon">✓</div><h4>Courriers traités</h4><p><?php echo $stats['treated']; ?></p></div>
</div>
<div class="dashboard-grid">
    <section class="card"><div class="card-header"><div><h2>Courriers entrants récents</h2><p>Les dernières correspondances enregistrées dans votre périmètre.</p></div><a class="btn btn-secondary btn-sm" href="<?php echo url('pages/courriers/entrant/liste.php'); ?>">Voir la liste</a></div>
        <div class="table-wrap"><table class="table"><thead><tr><th>Numéro</th><th>Expéditeur</th><th>Objet</th><th>Service</th><th>Priorité</th><th>Statut</th></tr></thead><tbody>
        <?php foreach ($recent as $row): ?><tr><td><a class="mail-number" href="<?php echo url('pages/courriers/entrant/voir.php?id=' . $row['id']); ?>"><?php echo e($row['numero']); ?></a></td><td><?php echo e($row['expediteur']); ?></td><td class="mail-subject"><?php echo e($row['objet']); ?></td><td class="muted"><?php echo e($row['service_nom'] ?? 'Non affecté'); ?></td><td><span class="priority <?php echo $row['urgence'] === 'normale' ? '' : ($row['urgence'] === 'tres_urgente' ? 'priority-danger' : 'priority-warning'); ?>"><?php echo e(urgencyLabel($row['urgence'])); ?></span></td><td><span class="badge badge-<?php echo statusClass($row['statut']); ?>"><?php echo e(statusLabel($row['statut'])); ?></span></td></tr><?php endforeach; ?>
        <?php if (!$recent): ?><tr><td colspan="6"><div class="empty-state"><strong>Aucun courrier récent</strong><p>Les nouvelles correspondances apparaîtront ici.</p></div></td></tr><?php endif; ?></tbody></table></div>
    </section>
    <aside>
        <section class="card"><div class="card-header"><div><h2>Actions rapides</h2><p>Accès aux tâches courantes.</p></div></div><div class="quick-actions">
            <?php if (canManageCourriers()): ?><a class="quick-action" href="<?php echo url('pages/courriers/entrant/ajouter.php'); ?>"><span class="quick-icon">↓</span><span><strong>Enregistrer un entrant</strong><small>Créer une fiche et numériser</small></span></a><a class="quick-action" href="<?php echo url('pages/courriers/sortant/ajouter.php'); ?>"><span class="quick-icon">↑</span><span><strong>Créer un sortant</strong><small>Préparer une correspondance</small></span></a><?php endif; ?><a class="quick-action" href="<?php echo url('pages/recherche/index.php'); ?>"><span class="quick-icon">⌕</span><span><strong>Recherche multicritère</strong><small>Retrouver une correspondance</small></span></a><a class="quick-action" href="<?php echo url('pages/archives/liste.php'); ?>"><span class="quick-icon">▣</span><span><strong>Consulter les archives</strong><small>Historique et restauration</small></span></a>
        </div></section>
        <section class="card"><div class="card-header"><div><h2>État des entrants</h2><p><?php echo $stats['pending']; ?> en attente ou en cours</p></div></div><div class="chart-bars"><?php foreach ($distribution as $status => $count): ?><div class="bar-row"><span><?php echo e(statusLabel($status)); ?></span><div class="bar-track"><div class="bar-fill" style="width:<?php echo (int) round(($count / $maxDistribution) * 100); ?>%"></div></div><strong><?php echo $count; ?></strong></div><?php endforeach; ?></div></section>
    </aside>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
