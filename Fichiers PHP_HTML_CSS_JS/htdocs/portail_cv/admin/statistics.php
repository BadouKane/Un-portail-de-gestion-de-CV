<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();

// Statistiques globales
$total_users = $db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
$total_admins = $db->query("SELECT COUNT(*) as count FROM users WHERE role='admin'")->fetch()['count'];
$total_cvs = $db->query("SELECT COUNT(*) as count FROM cvs")->fetch()['count'];
$public_cvs = $db->query("SELECT COUNT(*) as count FROM cvs WHERE visible=1")->fetch()['count'];
$draft_cvs = $db->query("SELECT COUNT(*) as count FROM cvs WHERE statut='brouillon'")->fetch()['count'];

// CVs par utilisateur
$cvs_per_user = $db->query("
    SELECT users.nom, users.prenom, COUNT(cvs.id) as cv_count 
    FROM users 
    LEFT JOIN cvs ON users.id = cvs.user_id 
    GROUP BY users.id 
    ORDER BY cv_count DESC 
    LIMIT 10
")->fetchAll();

// Évolution des inscriptions
$registrations = $db->query("
    SELECT DATE(date_creation) as date, COUNT(*) as count 
    FROM users 
    GROUP BY DATE(date_creation) 
    ORDER BY date DESC 
    LIMIT 30
")->fetchAll();

$page_title = "Statistiques - Administration";
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label"> Utilisateurs</div>
        <div class="stat-value"><?= $total_users ?></div>
        <div class="stat-change"><?= $total_admins ?> administrateurs</div>
    </div>

    <div class="stat-card success">
        <div class="stat-label"> CVs créés</div>
        <div class="stat-value"><?= $total_cvs ?></div>
        <div class="stat-change"><?= $public_cvs ?> publics</div>
    </div>

    <div class="stat-card warning">
        <div class="stat-label"> Brouillons</div>
        <div class="stat-value"><?= $draft_cvs ?></div>
        <div class="stat-change"><?= $total_cvs - $draft_cvs ?> publiés</div>
    </div>

    <div class="stat-card danger">
        <div class="stat-label"> Taux publication</div>
        <div class="stat-value"><?= $total_cvs > 0 ? round(($public_cvs / $total_cvs) * 100) : 0 ?>%</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Top 10 des utilisateurs les plus actifs</h3>
    </div>
    <div class="card-body">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Nombre de CVs</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cvs_per_user as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></td>
                    <td>
                        <strong><?= $user['cv_count'] ?></strong>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3>Dernières inscriptions</h3>
    </div>
    <div class="card-body">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Nombre d'inscriptions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($registrations as $reg): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($reg['date'])) ?></td>
                    <td><?= $reg['count'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>