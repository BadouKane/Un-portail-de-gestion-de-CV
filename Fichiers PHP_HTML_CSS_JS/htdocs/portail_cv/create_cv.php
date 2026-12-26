<?php 
session_start(); 
require '../config/db.php'; 
require '../controllers/AuthController.php';
require '../models/CV.php';

if(!AuthController::isAuthenticated()) {
    header('Location: login.php');
    exit;
}

$user = AuthController::getCurrentUser();
$success = '';
$error = '';

if($_POST){ 
    try {
        $cvId = CV::create($user['id'], $_POST['titre'], $_POST['description']);
        $success = 'CV créé avec succès!';
        $_POST = [];
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un CV</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo"><img src="../image/cv.jpg" alt="Portail CV" width="20" height="20"><span> Portail CV</span></h1>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php" class="btn-logout">Déconnexion</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="form-container">
            <h1>Créer un nouveau CV</h1>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                    <a href="dashboard.php" style="margin-left: 10px; color: #16a34a; text-decoration: underline;">Retour au dashboard</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="form">
                <div class="form-group">
                    <label for="titre">Titre du CV</label>
                    <input type="text" id="titre" name="titre" required placeholder="Ex: Développeur Full Stack" value="<?= isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : '' ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description/Contenu</label>
                    <textarea id="description" name="description" required placeholder="Décrivez votre CV..." rows="15"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
                    <small>Vous pouvez formater votre CV avec votre propre structure</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Enregistrer le CV</button>
                    <a href="dashboard.php" class="btn btn-secondary">❌ Annuler</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Portail CV. Tous droits réservés.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>