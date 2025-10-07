<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: app/auth/login.php");
    exit;
}

// Rediriger selon le rôle
switch ($_SESSION['id_role']) {
    case 1:
        header("Location: app/main/home.php");
        break;
    case 2:
        header("Location: app/main/superviseur.php");
        break;
    case 3:
        header("Location: app/main/analytics.php");
        break;
    default:
        header("Location: app/auth/login.php");
        break;
}
exit;
