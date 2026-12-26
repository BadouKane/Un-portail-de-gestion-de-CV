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
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    CV::publish($id, $user['id']);
} catch (Exception $e) {
    // Erreur de publication
}

header('Location: dashboard.php');
exit;
?>