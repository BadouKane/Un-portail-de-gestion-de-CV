<?php 
session_start();
require '../config/db.php'; 
require '../models/CV.php';
require '../controllers/AuthController.php';

try {
    $cvs = CV::getPublic();
} catch (Exception $e) {
    $cvs = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Publics</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo"><img src="../image/cv.jpg" alt="Portail CV" width="20" height="20"><span> Portail CV</span></h1>
            <ul class="nav-menu">
                <li><a href="index.php">Accueil</a></li>
                <?php if(AuthController::isAuthenticated()): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="btn-logout">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-primary">Connexion</a></li>
                    <li><a href="register.php" class="btn-primary">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <h1>CV Publics</h1>
            <p>Découvrez les CV publiés par nos utilisateurs (<?= count($cvs) ?> CV)</p>
        </div>

        <?php if(empty($cvs)): ?>
            <div class="empty-state">
                <p>Aucun CV public pour le moment.</p>
                <?php if(!AuthController::isAuthenticated()): ?>
                    <a href="register.php" class="btn btn-primary">Créer le vôtre</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="cvs-grid-public">
                <?php foreach($cvs as $cv): ?>
                    <div class="cv-card-public">
                        <h3><?= htmlspecialchars($cv['titre']) ?></h3>
                        <p style="color: var(--secondary); font-size: 0.9rem; margin-bottom: 1rem;">
                            <strong><?= htmlspecialchars($cv['prenom'] . ' ' . $cv['nom']) ?></strong>
                        </p>
                        <div class="cv-content">
                            <?= nl2br(htmlspecialchars(substr($cv['description'], 0, 250))) ?>...
                        </div>
                        <div class="cv-meta">
                            <small>📅 <?= date('d/m/Y', strtotime($cv['date_creation'])) ?></small>
                        </div>
                        <a href="view_cv.php?id=<?= $cv['id'] ?>" class="btn btn-primary">Voir le CV</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Portail CV. Tous droits réservés.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>