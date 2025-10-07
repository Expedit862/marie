<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? null;

        if ($action === 'create') {
            // Création d'un nouvel utilisateur
            $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, password, id_role, id_arrond)
                                   VALUES (:nom, :prenom, :email, :password, :id_role, :id_arrond)");
            $stmt->execute([
                ':nom'      => $_POST['nom'],
                ':prenom'   => $_POST['prenom'],
                ':email'    => $_POST['email'],
                ':password' => $_POST['password'], // PAS DE HASH si tu ne veux pas de hash
                ':id_role'  => $_POST['id_role'],
                ':id_arrond'=> $_POST['id_arrond'] ?: null
            ]);
            $_SESSION['global_success'] = "Utilisateur créé avec succès.";
            header("Location: list_user.php");
            exit;
        }

        if ($action === 'update') {
            // Mise à jour d'un utilisateur
            $stmt = $pdo->prepare("UPDATE utilisateur SET nom=:nom, prenom=:prenom, email=:email, id_role=:id_role, id_arrond=:id_arrond
                                   WHERE id_utilisateur=:id");
            $stmt->execute([
                ':nom'      => $_POST['nom'],
                ':prenom'   => $_POST['prenom'],
                ':email'    => $_POST['email'],
                ':id_role'  => $_POST['id_role'],
                ':id_arrond'=> $_POST['id_arrond'] ?: null,
                ':id'       => $_POST['id_utilisateur']
            ]);
            $_SESSION['global_success'] = "Utilisateur mis à jour avec succès.";
            header("Location: list_user.php");
            exit;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete') {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = :id");
            $stmt->execute([':id' => $id]);
            $_SESSION['global_success'] = "Utilisateur supprimé avec succès.";
        } else {
            $_SESSION['global_error'] = "ID utilisateur manquant pour la suppression.";
        }

        header("Location: list_user.php");
        exit;
    }

    // Si aucune action reconnue
    $_SESSION['global_error'] = "Action inconnue ou méthode non autorisée.";
    header("Location: list_user.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['global_error'] = "Erreur BDD : " . $e->getMessage();
    header("Location: list_user.php");
    exit;
}
