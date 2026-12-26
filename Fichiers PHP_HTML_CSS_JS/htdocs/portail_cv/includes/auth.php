<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

function is_authenticated(){
    return isset($_SESSION['user']);
}

function is_admin(){
    return isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? 'user') === 'admin';
}

function require_authentication(){
    if(!is_authenticated()){
        header('Location: ../login.php');
        exit;
    }
}

function require_admin(){
    if(!is_admin()){
        header('Location: ../index.php');
        exit;
    }
}

function is_super_admin(){
    return is_admin() && isset($_SESSION['user']['is_super_admin']) && $_SESSION['user']['is_super_admin'];
}
?>