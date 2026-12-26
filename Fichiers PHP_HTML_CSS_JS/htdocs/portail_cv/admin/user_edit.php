<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();
$error = '';
$success = '';

$user_id = $_GET['id'] ?? null;
if(!$user_id){
    header('Location: users.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user){
    header('Location: users.php');
    exit;
}

if($_POST){
    try {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if(empty($nom) || empty($prenom) || empty($email)){
            $error = 'Tous les champs sont obligatoires';
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = 'Email invalide';
        } else {
            $stmt = $db->prepare("UPDATE users SET nom=?, prenom=?, email=?, role=? WHERE id=?");
            $stmt->execute([$nom, $prenom, $email, $role, $user_id]);
            $success = 'Utilisateur modifié avec succès!';
            
            // Recharger les données
            $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        }
    } catch(Exception $e){
        $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
}

$page_title = "Éditer utilisateur - Administration";
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2>Éditer l'utilisateur</h2>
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
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>
                <select id="role" name="role" required>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date d'inscription</label>
                <input type="text" value="<?= date('d/m/Y H:i', strtotime($user['date_creation'])) ?>" disabled>
            </div>

            <div class="card-footer">
                <a href="users.php" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>