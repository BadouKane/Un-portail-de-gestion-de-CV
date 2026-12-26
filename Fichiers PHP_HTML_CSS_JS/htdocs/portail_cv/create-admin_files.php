<?php
/**
 * Script de création des fichiers admin
 * Accédez à: http://alioune.byethost11.com/public/create_admin_files.php
 */

$base_path = __DIR__;
$admin_path = $base_path . '/admin';
$includes_path = $admin_path . '/includes';

// Créer les dossiers s'ils n'existent pas
if(!is_dir($admin_path)){
    mkdir($admin_path, 0755, true);
    echo "✓ Dossier /admin créé<br>";
} else {
    echo "✓ Dossier /admin existe<br>";
}

if(!is_dir($includes_path)){
    mkdir($includes_path, 0755, true);
    echo "✓ Dossier /admin/includes créé<br>";
} else {
    echo "✓ Dossier /admin/includes existe<br>";
}

// Définir les fichiers à créer
$files = [
    'admin/includes/auth.php' => '<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

function is_authenticated(){
    return isset($_SESSION["user"]) && !empty($_SESSION["user"]);
}

function is_admin(){
    if(!is_authenticated()){
        return false;
    }
    return ($_SESSION["user"]["role"] ?? "user") === "admin";
}

function is_super_admin(){
    if(!is_admin()){
        return false;
    }
    return isset($_SESSION["user"]["is_super_admin"]) && $_SESSION["user"]["is_super_admin"] == 1;
}

function require_authentication(){
    if(!is_authenticated()){
        header("Location: ../login.php");
        exit;
    }
}

function require_admin(){
    if(!is_admin()){
        header("Location: ../index.php");
        exit;
    }
}

function get_user_role(){
    return $_SESSION["user"]["role"] ?? "user";
}

function get_user_id(){
    return $_SESSION["user"]["id"] ?? null;
}

function get_user_name(){
    if(!is_authenticated()){
        return "Invité";
    }
    return ($_SESSION["user"]["prenom"] ?? "") . " " . ($_SESSION["user"]["nom"] ?? "");
}
?>',

    'admin/includes/header.php' => '<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once __DIR__."/auth.php";
require_admin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : "Administration" ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="admin-logo">🛡️ Admin</a>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-link <?= basename($_SERVER["PHP_SELF"]) === "index.php" ? "active" : "" ?>">📊 Dashboard</a>
                <a href="users.php" class="nav-link <?= basename($_SERVER["PHP_SELF"]) === "users.php" ? "active" : "" ?>">👥 Utilisateurs</a>
                <a href="cvs.php" class="nav-link <?= basename($_SERVER["PHP_SELF"]) === "cvs.php" ? "active" : "" ?>">📄 CVs</a>
                <a href="statistics.php" class="nav-link <?= basename($_SERVER["PHP_SELF"]) === "statistics.php" ? "active" : "" ?>">📈 Statistiques</a>
                <a href="settings.php" class="nav-link <?= basename($_SERVER["PHP_SELF"]) === "settings.php" ? "active" : "" ?>">⚙️ Paramètres</a>
            </nav>
            <div class="sidebar-footer">
                <a href="../index.php" class="nav-link">← Retour au site</a>
                <a href="../logout.php" class="nav-link logout">🚪 Déconnexion</a>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <div class="admin-header-content">
                    <h1><?= isset($page_title) ? htmlspecialchars($page_title) : "Administration" ?></h1>
                    <div class="admin-user-info">
                        <span>👤 <?= htmlspecialchars(get_user_name()) ?></span>
                    </div>
                </div>
            </header>
            <div class="admin-content">',

    'admin/includes/footer.php' => '            </div>
        </main>
    </div>
</body>
</html>',

    'admin/index.php' => '<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION["user"])){
    header("Location: ../login.php");
    exit;
}

if($_SESSION["user"]["role"] !== "admin"){
    header("Location: ../index.php");
    exit;
}

require "../../config/db.php";

try {
    $db = DB::connect();
    $stats = [
        "total_users" => $db->query("SELECT COUNT(*) as count FROM users")->fetch()["count"],
        "total_admins" => $db->query("SELECT COUNT(*) as count FROM users WHERE role=\"admin\"")->fetch()["count"],
        "total_cvs" => $db->query("SELECT COUNT(*) as count FROM cvs")->fetch()["count"],
        "public_cvs" => $db->query("SELECT COUNT(*) as count FROM cvs WHERE visible=1")->fetch()["count"],
        "draft_cvs" => $db->query("SELECT COUNT(*) as count FROM cvs WHERE statut=\"brouillon\"")->fetch()["count"],
    ];
    $latest_users = $db->query("SELECT * FROM users ORDER BY date_creation DESC LIMIT 5")->fetchAll();
    $latest_cvs = $db->query("SELECT cvs.*, users.nom, users.prenom FROM cvs LEFT JOIN users ON cvs.user_id=users.id ORDER BY cvs.date_creation DESC LIMIT 5")->fetchAll();
} catch(Exception $e){
    echo "Erreur: " . $e->getMessage();
    exit;
}

$page_title = "Dashboard - Administration";
include "includes/header.php";
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">👥 Utilisateurs</div>
        <div class="stat-value"><?= $stats["total_users"] ?></div>
        <div class="stat-change"><?= $stats["total_admins"] ?> admin(s)</div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">📄 CVs</div>
        <div class="stat-value"><?= $stats["total_cvs"] ?></div>
        <div class="stat-change"><?= $stats["public_cvs"] ?> publics</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">✏️ Brouillons</div>
        <div class="stat-value"><?= $stats["draft_cvs"] ?></div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">⚡ Actif</div>
        <div class="stat-value">100%</div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Derniers utilisateurs</h3></div>
    <div class="card-body">
        <table class="admin-table">
            <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($latest_users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user["prenom"] . " " . $user["nom"]) ?></td>
                    <td><?= htmlspecialchars($user["email"]) ?></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($user["role"]) ?></span></td>
                    <td><?= date("d/m/Y H:i", strtotime($user["date_creation"])) ?></td>
                    <td><a href="user_edit.php?id=<?= $user["id"] ?>" class="btn-sm btn-sm-primary">Éditer</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/users.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

require "../../config/db.php";
$db = DB::connect();

$search = $_GET["search"] ?? "";
$role_filter = $_GET["role"] ?? "";
$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if($search){
    $query .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}
if($role_filter){
    $query .= " AND role = ?";
    $params[] = $role_filter;
}

$query .= " ORDER BY date_creation DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

$page_title = "Utilisateurs - Administration";
include "includes/header.php";
?>

<div class="card">
    <div class="card-header"><h2>Gestion des utilisateurs</h2></div>
    <div class="card-body">
        <div class="filter-bar">
            <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div class="filter-input" style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-input" style="min-width: 150px;">
                    <select name="role"><option value="">Tous</option><option value="user">User</option><option value="admin">Admin</option></select>
                </div>
                <button type="submit" class="btn-primary">Rechercher</button>
                <a href="users.php" class="btn-secondary">Réinitialiser</a>
            </form>
        </div>
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>CVs</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($users as $user):
                    $cv_count = $db->prepare("SELECT COUNT(*) as c FROM cvs WHERE user_id=?")->execute([$user["id"]]) || 0;
                ?>
                <tr>
                    <td><?= $user["id"] ?></td>
                    <td><?= htmlspecialchars($user["prenom"] . " " . $user["nom"]) ?></td>
                    <td><?= htmlspecialchars($user["email"]) ?></td>
                    <td><span class="badge badge-info"><?= $user["role"] ?></span></td>
                    <td>0</td>
                    <td><?= date("d/m/Y", strtotime($user["date_creation"])) ?></td>
                    <td><a href="user_edit.php?id=<?= $user["id"] ?>" class="btn-sm btn-sm-primary">Éditer</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/cvs.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

require "../../config/db.php";
$db = DB::connect();

$cvs = $db->query("SELECT cvs.*, users.nom, users.prenom FROM cvs LEFT JOIN users ON cvs.user_id=users.id ORDER BY cvs.date_creation DESC")->fetchAll();

$page_title = "CVs - Administration";
include "includes/header.php";
?>

<div class="card">
    <div class="card-header"><h2>Gestion des CVs</h2></div>
    <div class="card-body">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Titre</th><th>Propriétaire</th><th>Statut</th><th>Visibilité</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($cvs as $cv): ?>
                <tr>
                    <td>#<?= $cv["id"] ?></td>
                    <td><?= htmlspecialchars($cv["titre"]) ?></td>
                    <td><?= htmlspecialchars(($cv["prenom"] ?? "-") . " " . ($cv["nom"] ?? "-")) ?></td>
                    <td><span class="badge badge-warning"><?= $cv["statut"] ?></span></td>
                    <td><span class="badge <?= $cv["visible"] ? "badge-success" : "badge-danger" ?>"><?= $cv["visible"] ? "Public" : "Privé" ?></span></td>
                    <td><?= date("d/m/Y", strtotime($cv["date_creation"])) ?></td>
                    <td><a href="cv_edit.php?id=<?= $cv["id"] ?>" class="btn-sm btn-sm-primary">Éditer</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/statistics.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

require "../../config/db.php";
$db = DB::connect();

$stats = [
    "users" => $db->query("SELECT COUNT(*) as c FROM users")->fetch()["c"],
    "cvs" => $db->query("SELECT COUNT(*) as c FROM cvs")->fetch()["c"],
    "public_cvs" => $db->query("SELECT COUNT(*) as c FROM cvs WHERE visible=1")->fetch()["c"],
];

$page_title = "Statistiques - Administration";
include "includes/header.php";
?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-label">👥 Utilisateurs</div><div class="stat-value"><?= $stats["users"] ?></div></div>
    <div class="stat-card success"><div class="stat-label">📄 CVs</div><div class="stat-value"><?= $stats["cvs"] ?></div></div>
    <div class="stat-card warning"><div class="stat-label">🌐 Publics</div><div class="stat-value"><?= $stats["public_cvs"] ?></div></div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/settings.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

$page_title = "Paramètres - Administration";
include "includes/header.php";
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><h2>⚙️ Paramètres</h2></div>
    <div class="card-body">
        <p>Page en construction...</p>
    </div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/user_edit.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

require "../../config/db.php";
$db = DB::connect();

$user_id = $_GET["id"] ?? null;
if(!$user_id){
    header("Location: users.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user){
    header("Location: users.php");
    exit;
}

$error = "";
if($_POST){
    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";
    $email = $_POST["email"] ?? "";
    $role = $_POST["role"] ?? "user";

    if(empty($nom) || empty($prenom) || empty($email)){
        $error = "Tous les champs sont obligatoires";
    } else {
        $stmt = $db->prepare("UPDATE users SET nom=?, prenom=?, email=?, role=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $email, $role, $user_id]);
        $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        $error = "✓ Utilisateur modifié!";
    }
}

$page_title = "Éditer utilisateur - Administration";
include "includes/header.php";
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><h2>Éditer l\'utilisateur</h2></div>
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert <?= strpos($error, "✓") === 0 ? "alert-success" : "alert-error" ?>"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($user["nom"]) ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($user["prenom"]) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required>
            </div>
            <div class="form-group">
                <label>Rôle</label>
                <select name="role">
                    <option value="user" <?= $user["role"] === "user" ? "selected" : "" ?>>User</option>
                    <option value="admin" <?= $user["role"] === "admin" ? "selected" : "" ?>>Admin</option>
                </select>
            </div>
            <div class="card-footer">
                <a href="users.php" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>',

    'admin/cv_edit.php' => '<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") header("Location: ../login.php");

require "../../config/db.php";
$db = DB::connect();

$cv_id = $_GET["id"] ?? null;
if(!$cv_id){
    header("Location: cvs.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM cvs WHERE id=?");
$stmt->execute([$cv_id]);
$cv = $stmt->fetch();

if(!$cv){
    header("Location: cvs.php");
    exit;
}

$error = "";
if($_POST){
    $titre = $_POST["titre"] ?? "";
    $description = $_POST["description"] ?? "";
    $visible = isset($_POST["visible"]) ? 1 : 0;

    if(empty($titre) || empty($description)){
        $error = "Tous les champs sont obligatoires";
    } else {
        $stmt = $db->prepare("UPDATE cvs SET titre=?, description=?, visible=? WHERE id=?");
        $stmt->execute([$titre, $description, $visible, $cv_id]);
        $stmt = $db->prepare("SELECT * FROM cvs WHERE id=?");
        $stmt->execute([$cv_id]);
        $cv = $stmt->fetch();
        $error = "✓ CV modifié!";
    }
}

$page_title = "Éditer CV - Administration";
include "includes/header.php";
?>

<div class="card">
    <div class="card-header"><h2>Éditer le CV</h2></div>
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert <?= strpos($error, "✓") === 0 ? "alert-success" : "alert-error" ?>"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($cv["titre"]) ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?= htmlspecialchars($cv["description"]) ?></textarea>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="visible" <?= $cv["visible"] ? "checked" : "" ?>> Public</label>
            </div>
            <div class="card-footer">
                <a href="cvs.php" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>',
];

// Créer tous les fichiers
$created = 0;
$failed = 0;

foreach($files as $path => $content){
    $full_path = $base_path . '/' . $path;
    $dir = dirname($full_path);
    
    // Créer le répertoire s'il n'existe pas
    if(!is_dir($dir)){
        mkdir($dir, 0755, true);
    }
    
    // Créer le fichier
    if(file_put_contents($full_path, $content) !== false){
        echo "✓ " . $path . " créé<br>";
        $created++;
    } else {
        echo "✗ " . $path . " ERREUR<br>";
        $failed++;
    }
}

echo "<hr>";
echo "<h2>Résumé</h2>";
echo "<p>✓ Fichiers créés: <strong>$created</strong></p>";
echo "<p>✗ Erreurs: <strong>$failed</strong></p>";

if($failed == 0){
    echo "<p style='color: green; font-size: 1.2em;'><strong>✅ TOUS LES FICHIERS ONT ÉTÉ CRÉÉS AVEC SUCCÈS!</strong></p>";
    echo "<p><a href='admin/index.php'>→ Aller à l'administration</a></p>";
    echo "<p><a href='login.php'>→ Se connecter</a></p>";
} else {
    echo "<p style='color: red;'><strong>⚠️ Certains fichiers n'ont pas pu être créés.</strong></p>";
    echo "<p>Vérifiez les permissions du répertoire /public/admin/</p>";
}
?>