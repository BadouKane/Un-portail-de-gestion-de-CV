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
$cvs = CV::getByUser($user['id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
             <h1 class="logo"><img src="../image/cv.jpg" alt="Portail CV" width="20" height="20"><span> Portail CV</span></h1>
            <ul class="nav-menu">
                 <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <li>
                        <a href="admin/index.php" style="color: #fb923c; font-weight: bold;"> Admin </a>
                    </li>
                <?php endif; ?>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="cv_public.php">CV Publics</a></li>
                <li><a href="logout.php" class="btn-logout">Déconnexion</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="dashboard-header">
            <div class="welcome">
                <h1>Bienvenue, <?= htmlspecialchars($user['prenom']) ?>! </h1>
                <p>Gérez vos CV et partagez-les avec le monde</p>
            </div>
            <a href="create_cv.php" class="btn btn-primary btn-large">➕ Créer un nouveau CV</a>
        </div>

        <section class="cvs-section">
            <h2>Mes CV (<?= count($cvs) ?>)</h2>
            <?php if(empty($cvs)): ?>
                <div class="empty-state">
                    <p>Vous n'avez pas encore créé de CV.</p>
                    <a href="create_cv.php" class="btn btn-primary">Créer votre premier CV</a>
                </div>
            <?php else: ?>
                <div class="cvs-grid">
                    <?php foreach($cvs as $cv): ?>
                        <div class="cv-card">
                            <div class="cv-header">
                                <h3><?= htmlspecialchars($cv['titre']) ?></h3>
                                <span class="status <?= $cv['visible'] ? 'publie' : 'brouillon' ?>">
                                    <?= $cv['visible'] ? '✓ Publié' : 'Brouillon' ?>
                                </span>
                            </div>
                            <p class="cv-description"><?= htmlspecialchars(substr($cv['description'], 0, 100)) ?>...</p>
                            <div class="cv-footer">
                                <small>Créé le: <?= date('d/m/Y', strtotime($cv['date_creation'])) ?></small>
                            </div>
                            <div class="cv-actions">
                                <a href="edit_cv.php?id=<?= $cv['id'] ?>" class="btn btn-sm btn-primary"> Modifier</a>
                                <a href="view_cv_prive.php?id=<?= $cv['id'] ?>" class="btn btn-sm btn-secondary"> Voir</a>
                                <?php if(!$cv['visible']): ?>
                                    <a href="publish_cv.php?id=<?= $cv['id'] ?>" class="btn btn-sm btn-success"> Publier</a>
                                <?php endif; ?>
                                <a href="delete_cv.php?id=<?= $cv['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')"> Supprimer</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Portail CV. Tous droits réservés.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>