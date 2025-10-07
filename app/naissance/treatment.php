<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /mairie/app/auth/login.php");
    exit;
}

$role = $_SESSION['id_role'] ?? null;
$session_arrond = $_SESSION['id_arrond'] ?? null;

// action peut venir en POST ou GET
$action = $_REQUEST['action'] ?? null;

try {
    // CREATE (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'create' || $action === null)) {
        // déterminer l'arrondissement à utiliser : si admin et fourniture dans le form -> prendre, sinon session
        $id_arrond = null;
        if ($role == 1 && !empty($_POST['id_arrond'])) {
            $id_arrond = (int)$_POST['id_arrond'];
        } else {
            $id_arrond = $session_arrond;
        }

        if ($id_arrond === null) {
            $_SESSION['global_error'] = "Impossible d'enregistrer : arrondissement manquant.";
            header("Location: create.php");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO naissance
            (nom_enfant, prenoms_enfant, sexe_enfant, date_naissance, lieu_naissance, heure_naissance,
             nom_pere, age_pere, profession_pere, nom_mere, age_mere, profession_mere, sage_femme,
             id_utilisateur, id_arrond)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $_POST['nom_enfant'] ?? null,
            $_POST['prenoms_enfant'] ?? null,
            $_POST['sexe_enfant'] ?? null,
            $_POST['date_naissance'] ?? null,
            $_POST['lieu_naissance'] ?? null,
            $_POST['heure_naissance'] ?? null,
            $_POST['nom_pere'] ?? null,
            $_POST['age_pere'] ?? null,
            $_POST['profession_pere'] ?? null,
            $_POST['nom_mere'] ?? null,
            $_POST['age_mere'] ?? null,
            $_POST['profession_mere'] ?? null,
            $_POST['sage_femme'] ?? null,
            $_SESSION['id_utilisateur'],
            $id_arrond
        ]);

        $_SESSION['global_success'] = "Acte de naissance enregistré avec succès !";
        header("Location: list.php");
        exit;
    }

    // UPDATE (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
        if (empty($_POST['id_naissance'])) {
            $_SESSION['global_error'] = "Identifiant introuvable pour la mise à jour.";
            header("Location: list.php");
            exit;
        }

        $id_naissance = (int)$_POST['id_naissance'];

        // déterminer arrond à enregistrer (admin peut choisir)
        $id_arrond = ($role == 1 && !empty($_POST['id_arrond'])) ? (int)$_POST['id_arrond'] : $session_arrond;

        if ($role == 1) {
            // admin : mise à jour sans restriction d'arrondissement
            $stmt = $pdo->prepare("UPDATE naissance SET
                nom_enfant=?, prenoms_enfant=?, sexe_enfant=?, date_naissance=?, lieu_naissance=?, heure_naissance=?,
                nom_pere=?, age_pere=?, profession_pere=?, nom_mere=?, age_mere=?, profession_mere=?, sage_femme=?, 
                id_utilisateur=?, id_arrond=?
                WHERE id_naissance=?");
            $stmt->execute([
                $_POST['nom_enfant'] ?? null,
                $_POST['prenoms_enfant'] ?? null,
                $_POST['sexe_enfant'] ?? null,
                $_POST['date_naissance'] ?? null,
                $_POST['lieu_naissance'] ?? null,
                $_POST['heure_naissance'] ?? null,
                $_POST['nom_pere'] ?? null,
                $_POST['age_pere'] ?? null,
                $_POST['profession_pere'] ?? null,
                $_POST['nom_mere'] ?? null,
                $_POST['age_mere'] ?? null,
                $_POST['profession_mere'] ?? null,
                $_POST['sage_femme'] ?? null,
                $_SESSION['id_utilisateur'],
                $id_arrond,
                $id_naissance
            ]);
        } else {
            // superviseur : ne peut modifier que les actes de son arrondissement
            $stmt = $pdo->prepare("UPDATE naissance SET
                nom_enfant=?, prenoms_enfant=?, sexe_enfant=?, date_naissance=?, lieu_naissance=?, heure_naissance=?,
                nom_pere=?, age_pere=?, profession_pere=?, nom_mere=?, age_mere=?, profession_mere=?, sage_femme=?, 
                id_utilisateur=?, id_arrond=?
                WHERE id_naissance=? AND id_arrond=?");
            $stmt->execute([
                $_POST['nom_enfant'] ?? null,
                $_POST['prenoms_enfant'] ?? null,
                $_POST['sexe_enfant'] ?? null,
                $_POST['date_naissance'] ?? null,
                $_POST['lieu_naissance'] ?? null,
                $_POST['heure_naissance'] ?? null,
                $_POST['nom_pere'] ?? null,
                $_POST['age_pere'] ?? null,
                $_POST['profession_pere'] ?? null,
                $_POST['nom_mere'] ?? null,
                $_POST['age_mere'] ?? null,
                $_POST['profession_mere'] ?? null,
                $_POST['sage_femme'] ?? null,
                $_SESSION['id_utilisateur'],
                $id_arrond,
                $id_naissance,
                $session_arrond
            ]);
            if ($stmt->rowCount() === 0) {
                $_SESSION['global_error'] = "Mise à jour refusée : acte introuvable ou accès non autorisé.";
                header("Location: list.php");
                exit;
            }
        }

        $_SESSION['global_success'] = "Acte de naissance mis à jour avec succès !";
        header("Location: list.php");
        exit;
    }

    // DELETE (GET or POST) — accepte id ou delete
    if (($action === 'delete') || isset($_REQUEST['delete']) || (isset($_GET['id']) && $action === 'delete')) {
        $id_to_delete = $_REQUEST['id'] ?? $_REQUEST['delete'] ?? null;
        if (!$id_to_delete) {
            $_SESSION['global_error'] = "Aucun identifiant fourni pour suppression.";
            header("Location: list.php");
            exit;
        }
        $id_to_delete = (int)$id_to_delete;

        if ($role == 1) {
            $stmt = $pdo->prepare("DELETE FROM naissance WHERE id_naissance=?");
            $stmt->execute([$id_to_delete]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM naissance WHERE id_naissance=? AND id_arrond=?");
            $stmt->execute([$id_to_delete, $session_arrond]);
            if ($stmt->rowCount() === 0) {
                $_SESSION['global_error'] = "Suppression refusée : acte introuvable ou accès non autorisé.";
                header("Location: list.php");
                exit;
            }
        }

        $_SESSION['global_success'] = "Acte supprimé avec succès.";
        header("Location: list.php");
        exit;
    }

    // Si on arrive ici, action inconnue
    $_SESSION['global_error'] = "Action inconnue ou méthode non autorisée.";
    header("Location: list.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['global_error'] = "Erreur lors de l'enregistrement : " . $e->getMessage();
    header("Location: list.php");
    exit;
}
