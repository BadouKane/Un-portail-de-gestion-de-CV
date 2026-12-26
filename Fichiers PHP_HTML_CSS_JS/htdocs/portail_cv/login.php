<?php 
session_start(); 
require '../config/db.php'; 
require '../controllers/AuthController.php';

$error = '';
if($_POST){ 
    try {
        if(AuthController::login($_POST['email'], $_POST['password'])){ 
            header('Location: dashboard.php'); 
            exit;
        }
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
    <title>Connexion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo"><img src="../image/cv.jpg" alt="Portail CV" width="20" height="20"><span> Portail CV</span></h1>
            <ul class="nav-menu">
                <li><a href="index.php">Accueil</a></li>
            </ul>
        </div>
    </nav>

    <main class="auth-container">
        <div class="auth-form">
            <h2>Connexion</h2>
            <?php if($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" class="form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="exemple@email.com">
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="Votre mot de passe">
                </div>
                <button type="submit" class="btn btn-primary">Connexion</button>
            </form>
            <p class="auth-link">Pas encore inscrit? <a href="register.php">S'inscrire</a></p>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Portail CV. Tous droits réservés.</p>
    </footer>
</body>
</html>