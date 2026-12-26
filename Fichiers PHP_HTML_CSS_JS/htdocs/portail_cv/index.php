<?php 
session_start(); 
require '../config/db.php'; 
require '../controllers/AuthController.php';

$error = '';
$success = '';
if($_POST){ 
    try {
        AuthController::register($_POST);
        $success = 'Inscription réussie! Vous pouvez maintenant vous connecter.';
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
    <title>Inscription</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">
                <img src="../image/cv.jpg" alt="Portail CV" width="20" height="20">
                <span> Portail CV</span>
            </h1>
            <ul class="nav-menu">
                <li><a href="index.php">Accueil</a></li>
                
                <!-- Afficher l'utilisateur connecté et options de déconnexion -->
                <?php if(isset($_SESSION['user'])): ?>
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span> <?= htmlspecialchars($_SESSION['user']['prenom']) ?></span>
                        <a href="logout.php" style="color: #ef4444; font-weight: bold;">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li><a href="login.php">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="auth-container">
        <div class="auth-form">
            <h2>Inscription</h2>
            <?php if($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <p class="auth-link"><a href="login.php">Retour à la connexion</a></p>
            <?php else: ?>
                <form method="POST" class="form">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" required placeholder="Votre nom" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="exemple@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required placeholder="Au moins 6 caractères">
                    </div>
                    <button type="submit" class="btn btn-primary">Créer un compte</button>
                </form>
                <p class="auth-link">Déjà inscrit? <a href="login.php">Se connecter</a></p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Portail CV. Tous droits réservés.</p>
    </footer>
</body>
</html>