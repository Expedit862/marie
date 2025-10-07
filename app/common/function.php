<?php
// Fonction pour sécuriser les entrées
function cleanInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Fonction pour rediriger avec message
function redirectWithMessage($url, $type, $message) {
    $_SESSION[$type] = $message;
    header("Location: $url");
    exit;
}

// Fonction pour vérifier rôle
function isAdmin() {
    return isset($_SESSION['id_role']) && $_SESSION['id_role'] == 1;
}

function isSuperviseur() {
    return isset($_SESSION['id_role']) && $_SESSION['id_role'] == 2;
}

function isAnalyste() {
    return isset($_SESSION['id_role']) && $_SESSION['id_role'] == 3;
}
