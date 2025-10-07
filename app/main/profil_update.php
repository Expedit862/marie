<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = trim($_POST['new_password']);

    if (empty($new_password)) {
        $_SESSION['global_error'] = "Le nouveau mot de passe est obligatoire.";
        header("Location: profil.php");
        exit;
    }

    // Mise à jour du mot de passe
    $stmt = $pdo->prepare("UPDATE utilisateur SET password = ? WHERE id_utilisateur = ?");
    if ($stmt->execute([$new_password, $_SESSION['id_utilisateur']])) {
        $_SESSION['global_success'] = "Mot de passe mis à jour avec succès.";
    } else {
        $_SESSION['global_error'] = "Erreur lors de la mise à jour.";
    }

    header("Location: profil.php");
    exit;
}