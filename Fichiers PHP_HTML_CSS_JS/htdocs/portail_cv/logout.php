
// <?php
// session_start();
// require_once __DIR__ . '/../config/DB.php'; // chemin vers ta classe DB
// require '../controllers/AuthController.php';
// AuthController::logout();
// header('Location: index.php');
// exit;
// ?>


<?php
// ---------------------------------------------------
// logout.php - Version Ultra-Safe
// ---------------------------------------------------

// DEV MODE : Affiche les erreurs (désactive en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ---------------------------------------------------
// Démarrage sécurisé de la session
// ---------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------
// Inclusion de la classe DB (connexion base de données)
// ---------------------------------------------------
$dbPath = __DIR__ . '/../config/DB.php';
if (file_exists($dbPath)) {
    require_once $dbPath;
} else {
    // DB non trouvée, on continue mais on prévient
    error_log('DB.php introuvable. AuthController::logout() devra gérer l’absence de DB.');
}

// ---------------------------------------------------
// Inclusion du contrôleur AuthController
// ---------------------------------------------------
$authPath = __DIR__ . '/../controllers/AuthController.php';
if (!file_exists($authPath)) {
    http_response_code(500);
    die('Erreur : AuthController introuvable !');
}
require_once $authPath;

// Vérifie que la classe et la méthode existent
if (!class_exists('AuthController') || !method_exists('AuthController', 'logout')) {
    http_response_code(500);
    die('Erreur : AuthController ou logout() introuvable !');
}

// ---------------------------------------------------
// Appel de la déconnexion logique (audit, logs…)
// ---------------------------------------------------
try {
    AuthController::logout();
} catch (Throwable $e) {
    // Capture toute erreur dans le contrôleur
    error_log('Erreur AuthController::logout() : ' . $e->getMessage());
    // On continue quand même la déconnexion locale
}

// ---------------------------------------------------
// Nettoyage complet de la session
// ---------------------------------------------------
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Détruire la session
session_destroy();

// Démarrer nouvelle session et régénérer l’ID
session_start();
session_regenerate_id(true);

// ---------------------------------------------------
// Redirection vers login
// ---------------------------------------------------
header("Location: login.php");
exit;
