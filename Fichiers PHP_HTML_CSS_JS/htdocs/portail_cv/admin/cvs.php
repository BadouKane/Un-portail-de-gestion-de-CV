<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();

$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$visibility_filter = $_GET['visibility'] ?? '';

$query = "SELECT cvs.*, users.nom, users.prenom FROM cvs 
          LEFT JOIN users ON cvs.user_id=users.id WHERE 1=1";
$params = [];

if($search){
    $query .= " AND cvs.titre LIKE ?";
    $params[] = "%$search%";
}

if($status_filter){
    $query .= " AND cvs.statut = ?";
    $params[] = $status_filter;
}

if($visibility_filter !== ''){
    $query .= " AND cvs.visible = ?";
    $params[] = (int)$visibility_filter;
}

$query .= " ORDER BY cvs.date_creation DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$cvs = $stmt->fetchAll();

$page_title = "Gestion des CVs - Administration";
?>

<div class="card">
    <div class="card-header">
        <h2>Gestion de tous les CVs</h2>
    </div>
    
    <div class="card-body">
        <div class="filter-bar">
            <form method="GET" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 1rem; align-items: end;">
                <div class="filter-input">
                    <input type="text" name="search" placeholder="Rechercher par titre..." 
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-input">
                    <select name="status">
                        <option value="">Tous les statuts</option>
                        <option value="brouillon" <?= $status_filter === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="publié" <?= $status_filter === 'publié' ? 'selected' : '' ?>>Publié</option>
                    </select>
                </div>
                <div class="filter-input">
                    <select name="visibility">
                        <option value="">Tous</option>
                        <option value="1" <?= $visibility_filter === '1' ? 'selected' : '' ?>>Publics</option>
                        <option value="0" <?= $visibility_filter === '0' ? 'selected' : '' ?>>Privés</option>
                    </select>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn-primary">Filtrer</button>
                    <a href="cvs.php" class="btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Propriétaire</th>
                    <th>Statut</th>
                    <th>Visibilité</th>
                    <th>Date création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($cvs) > 0): ?>
                    <?php foreach($cvs as $cv): ?>
                    <tr>
                        <td>#<?= $cv['id'] ?></td>
                        <td><?= htmlspecialchars($cv['titre']) ?></td>
                        <td><?= htmlspecialchars($cv['prenom'] . ' ' . $cv['nom']) ?></td>
                        <td><span class="badge badge-warning"><?= htmlspecialchars($cv['statut']) ?></span></td>
                        <td>
                            <?php if($cv['visible']): ?>
                                <span class="badge badge-success"> Public</span>
                            <?php else: ?>
                                <span class="badge badge-danger"> Privé</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($cv['date_creation'])) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="../view_cv.php?id=<?= $cv['id'] ?>" class="btn-sm btn-sm-secondary">Voir</a>
                                <a href="cv_edit.php?id=<?= $cv['id'] ?>" class="btn-sm btn-sm-primary">Éditer</a>
                                <a href="cv_delete.php?id=<?= $cv['id'] ?>" class="btn-sm btn-sm-danger" 
                                   onclick="return confirm('Supprimer ce CV?')">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem;">
                            Aucun CV trouvé
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>