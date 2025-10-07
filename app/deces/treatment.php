<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /mairie/app/auth/login.php");
    exit;
}

$role = $_SESSION['id_role'] ?? null;
$session_arrond = $_SESSION['id_arrond'] ?? null;
$action = $_REQUEST['action'] ?? null;

try {
    // CREATE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'create' || $action === null)) {
        $id_arrond = ($role == 1 && !empty($_POST['id_arrond'])) ? (int)$_POST['id_arrond'] : $session_arrond;
        if ($id_arrond === null) {
            $_SESSION['global_error'] = "Arrondissement requis.";
            header("Location: create.php");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO deces
            (nom_defunt, prenoms_defunt, age_defunt, sexe_defunt, cause_deces, date_deces, heure_deces, nom_declarant,
             id_utilisateur, id_arrond)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nom_defunt'] ?? null,
            $_POST['prenoms_defunt'] ?? null,
            $_POST['age_defunt'] ?? null,
            $_POST['sexe_defunt'] ?? null,
            $_POST['cause_deces'] ?? null,
            $_POST['date_deces'] ?? null,
            $_POST['heure_deces'] ?? null,
            $_POST['nom_declarant'] ?? null,
            $_SESSION['id_utilisateur'],
            $id_arrond
        ]);

        $_SESSION['global_success'] = "Acte de décès enregistré avec succès !";
        header("Location: list.php");
        exit;
    }

    // UPDATE
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
        if (empty($_POST['id_deces'])) {
            $_SESSION['global_error'] = "Identifiant manquant.";
            header("Location: list.php");
            exit;
        }
        $id_deces = (int)$_POST['id_deces'];
        $id_arrond = ($role == 1 && !empty($_POST['id_arrond'])) ? (int)$_POST['id_arrond'] : $session_arrond;

        if ($role == 1) {
            $stmt = $pdo->prepare("UPDATE deces SET
                nom_defunt=?, prenoms_defunt=?, age_defunt=?, sexe_defunt=?, cause_deces=?, date_deces=?, heure_deces=?, nom_declarant=?,
                id_utilisateur=?, id_arrond=?
                WHERE id_deces=?");
            $stmt->execute([
                $_POST['nom_defunt'] ?? null,
                $_POST['prenoms_defunt'] ?? null,
                $_POST['age_defunt'] ?? null,
                $_POST['sexe_defunt'] ?? null,
                $_POST['cause_deces'] ?? null,
                $_POST['date_deces'] ?? null,
                $_POST['heure_deces'] ?? null,
                $_POST['nom_declarant'] ?? null,
                $_SESSION['id_utilisateur'],
                $id_arrond,
                $id_deces
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE deces SET
                nom_defunt=?, prenoms_defunt=?, age_defunt=?, sexe_defunt=?, cause_deces=?, date_deces=?, heure_deces=?, nom_declarant=?,
                id_utilisateur=?, id_arrond=?
                WHERE id_deces=? AND id_arrond=?");
            $stmt->execute([
                $_POST['nom_defunt'] ?? null,
                $_POST['prenoms_defunt'] ?? null,
                $_POST['age_defunt'] ?? null,
                $_POST['sexe_defunt'] ?? null,
                $_POST['cause_deces'] ?? null,
                $_POST['date_deces'] ?? null,
                $_POST['heure_deces'] ?? null,
                $_POST['nom_declarant'] ?? null,
                $_SESSION['id_utilisateur'],
                $id_arrond,
                $id_deces,
                $session_arrond
            ]);
            if ($stmt->rowCount() === 0) {
                $_SESSION['global_error'] = "Mise à jour refusée : acte introuvable ou accès non autorisé.";
                header("Location: list.php");
                exit;
            }
        }

        $_SESSION['global_success'] = "Acte de décès mis à jour avec succès !";
        header("Location: list.php");
        exit;
    }

    // DELETE
    if (($action === 'delete') || isset($_REQUEST['delete']) || (isset($_GET['id']) && $action === 'delete')) {
        $id_to_delete = $_REQUEST['id'] ?? $_REQUEST['delete'] ?? null;
        if (!$id_to_delete) {
            $_SESSION['global_error'] = "Aucun identifiant fourni pour suppression.";
            header("Location: list.php");
            exit;
        }
        $id_to_delete = (int)$id_to_delete;
        if ($role == 1) {
            $stmt = $pdo->prepare("DELETE FROM deces WHERE id_deces=?");
            $stmt->execute([$id_to_delete]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM deces WHERE id_deces=? AND id_arrond=?");
            $stmt->execute([$id_to_delete, $session_arrond]);
            if ($stmt->rowCount() === 0) {
                $_SESSION['global_error'] = "Suppression refusée : acte introuvable ou accès non autorisé.";
                header("Location: list.php");
                exit;
            }
        }
        $_SESSION['global_success'] = "Acte de décès supprimé avec succès.";
        header("Location: list.php");
        exit;
    }

    $_SESSION['global_error'] = "Action inconnue ou méthode non autorisée.";
    header("Location: list.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['global_error'] = "Erreur BDD : " . $e->getMessage();
    header("Location: list.php");
    exit;
}
