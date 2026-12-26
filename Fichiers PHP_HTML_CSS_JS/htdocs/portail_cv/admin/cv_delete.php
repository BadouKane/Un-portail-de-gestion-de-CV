<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();
$cv_id = $_GET['id'] ?? null;

if(!$cv_id){
    header('Location: cvs.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM cvs WHERE id=?");
$stmt->execute([$cv_id]);
$cv = $stmt->fetch();

if(!$cv){
    header('Location: cvs.php');
    exit;
}

// Supprimer le CV
$db->prepare("DELETE FROM cvs WHERE id=?")->execute([$cv_id]);

header('Location: cvs.php?success=cv_deleted');
exit;
?>