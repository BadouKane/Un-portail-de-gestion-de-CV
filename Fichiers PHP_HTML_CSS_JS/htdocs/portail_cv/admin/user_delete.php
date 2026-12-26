<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();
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

// Sécurité : ne pas supprimer l'admin connecté ou un autre admin
if($user['id'] === $_SESSION['user']['id'] || $user['role'] === 'admin'){
    header('Location: users.php?error=cannot_delete');
    exit;
}

// Supprimer les CVs de l'utilisateur
$db->prepare("DELETE FROM cvs WHERE user_id=?")->execute([$user_id]);

// Supprimer l'utilisateur
$db->prepare("DELETE FROM users WHERE id=?")->execute([$user_id]);

header('Location: users.php?success=user_deleted');
exit;
?>