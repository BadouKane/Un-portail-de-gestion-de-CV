<?php
require_once __DIR__.'/../includes/auth.php';
require_admin();

if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'Administration' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="admin-logo"> Admin</a>
            </div>
            
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                    Dashboard
                </a>
                <a href="users.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>">
                    👥 Utilisateurs
                </a>
                <a href="cvs.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'cvs.php' ? 'active' : '' ?>">
                    CVs
                </a>
                <a href="statistics.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'statistics.php' ? 'active' : '' ?>">
                    Statistiques
                </a>
                <a href="settings.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>">
                    Paramètres
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="../index.php" class="nav-link">← Retour au site</a>
                <a href="../logout.php" class="nav-link logout">🚪 Déconnexion</a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <div class="admin-header-content">
                    <h1><?= isset($page_title) ? htmlspecialchars($page_title) : 'Administration' ?></h1>
                    <div class="admin-user-info">
                        <span><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></span>
                    </div>
                </div>
            </header>

            <div class="admin-content">