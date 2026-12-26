<?php
/**
 * Fichier d'authentification pour l'administration
 */

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

/**
 * Vérifie si l'utilisateur est authentifié
 */
function is_authenticated(){
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

/**
 * Vérifie si l'utilisateur est administrateur
 */
function is_admin(){
    if(!is_authenticated()){
        return false;
    }
    return ($_SESSION['user']['role'] ?? 'user') === 'admin';
}

/**
 * Vérifie si l'utilisateur est super administrateur
 */
function is_super_admin(){
    if(!is_admin()){
        return false;
    }
    return isset($_SESSION['user']['is_super_admin']) && $_SESSION['user']['is_super_admin'] == 1;
}

/**
 * Force la redirection vers login si pas authentifié
 */
function require_authentication(){
    if(!is_authenticated()){
        header('Location: ../login.php');
        exit;
    }
}

/**
 * Force la redirection vers accueil si pas admin
 */
function require_admin(){
    if(!is_admin()){
        header('Location: ../index.php');
        exit;
    }
}

/**
 * Force la redirection si pas super admin
 */
function require_super_admin(){
    if(!is_super_admin()){
        header('Location: index.php');
        exit;
    }
}

/**
 * Récupère le rôle de l'utilisateur connecté
 */
function get_user_role(){
    return $_SESSION['user']['role'] ?? 'user';
}

/**
 * Récupère l'ID de l'utilisateur connecté
 */
function get_user_id(){
    return $_SESSION['user']['id'] ?? null;
}

/**
 * Récupère le nom complet de l'utilisateur connecté
 */
function get_user_name(){
    if(!is_authenticated()){
        return 'Invité';
    }
    return ($_SESSION['user']['prenom'] ?? '') . ' ' . ($_SESSION['user']['nom'] ?? '');
}
?>