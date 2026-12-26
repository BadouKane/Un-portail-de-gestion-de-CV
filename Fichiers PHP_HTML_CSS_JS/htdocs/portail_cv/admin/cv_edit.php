<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();
$error = '';
$success = '';

$cv_id = $_GET['id'] ?? null;
if(!$cv_id){
    header('Location: cvs.php');
    exit;
}

$stmt = $db->prepare("SELECT cvs.*, users.nom, users.prenom FROM cvs LEFT JOIN users ON cvs.user_id=users.id WHERE cvs.id=?");
$stmt->execute([$cv_id]);
$cv = $stmt->fetch();

if(!$cv){
    header('Location: cvs.php');
    exit;
}

if($_POST){
    try {
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $statut = $_POST['statut'] ?? 'brouillon';
        $visible = isset($_POST['visible']) ? 1 : 0;

        if(empty($titre) || empty($description)){
            $error = 'Tous les champs sont obligatoires';
        } else {
            $stmt = $db->prepare("UPDATE cvs SET titre=?, description=?, statut=?, visible=? WHERE id=?");
            $stmt->execute([$titre, $description, $statut, $visible, $cv_id]);
            $success = 'CV modifié avec succès!';
            
            // Recharger
            $stmt = $db->prepare("SELECT cvs.*, users.nom, users.prenom FROM cvs LEFT JOIN users ON cvs.user_id=users.id WHERE cvs.id=?");
            $stmt->execute([$cv_id]);
            $cv = $stmt->fetch();
        }
    } catch(Exception $e){
        $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
}

$page_title = "Éditer CV - Administration";
?>

<div class="card">
    <div class="card-header">
        <h2>Éditer le CV</h2>
        <p style="color: #6b7280; margin-top: 0.5rem;">
            Propriétaire: <strong><?= htmlspecialchars($cv['prenom'] . ' ' . $cv['nom']) ?></strong>
        </p>
    </div>
    
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($cv['titre']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description/Contenu</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($cv['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="statut">Statut</label>
                <select id="statut" name="statut">
                    <option value="brouillon" <?= $cv['statut'] === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                    <option value="publié" <?= $cv['statut'] === 'publié' ? 'selected' : '' ?>>Publié</option>
                </select>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="visible" <?= $cv['visible'] ? 'checked' : '' ?>>
                    Rendre public
                </label>
            </div>

            <div class="form-group">
                <p style="color: #6b7280; font-size: 0.875rem;">
                    <strong>Créé le:</strong> <?= date('d/m/Y H:i', strtotime($cv['date_creation'])) ?>
                </p>
            </div>

            <div class="card-footer">
                <a href="cvs.php" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>