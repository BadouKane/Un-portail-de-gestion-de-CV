<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();

// Filtrage et recherche
$search = $_GET['search'] ?? '';
$role_filter = $_GET['role'] ?? '';

$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if($search){
    $query .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

if($role_filter){
    $query .= " AND role = ?";
    $params[] = $role_filter;
}

$query .= " ORDER BY date_creation DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

$page_title = "Gestion des utilisateurs - Administration";
?>

<div class="card">
    <div class="card-header">
        <h2>Gestion des utilisateurs</h2>
    </div>
    
    <div class="card-body">
        <div class="filter-bar">
            <form method="GET" style="display: flex; gap: 1rem; width: 100%; flex-wrap: wrap;">
                <div class="filter-input" style="flex: 2;">
                    <input type="text" name="search" placeholder="Rechercher par nom, prénom ou email..." 
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-input">
                    <select name="role">
                        <option value="">Tous les rôles</option>
                        <option value="user" <?= $role_filter === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                        <option value="admin" <?= $role_filter === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Rechercher</button>
                <a href="users.php" class="btn-secondary">Réinitialiser</a>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>CVs créés</th>
                    <th>Date inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($users) > 0): ?>
                    <?php foreach($users as $user): 
                        $user_cvs = $db->prepare("SELECT COUNT(*) as count FROM cvs WHERE user_id=?");
                        $user_cvs->execute([$user['id']]);
                        $cv_count = $user_cvs->fetch()['count'];
                    ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <span class="badge <?= $user['role'] === 'admin' ? 'badge-danger' : 'badge-info' ?>">
                                <?= htmlspecialchars($user['role']) ?>
                            </span>
                        </td>
                        <td><?= $cv_count ?></td>
                        <td><?= date('d/m/Y', strtotime($user['date_creation'])) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn-sm btn-sm-secondary">Éditer</a>
                                <?php if($user['id'] !== $_SESSION['user']['id'] && $user['role'] !== 'admin'): ?>
                                    <a href="user_delete.php?id=<?= $user['id'] ?>" class="btn-sm btn-sm-danger" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">Supprimer</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem;">
                            Aucun utilisateur trouvé
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>