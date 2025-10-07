<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

try {
    // Création d’un acte
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
        $stmt = $pdo->prepare("INSERT INTO mariage (
            nom_epoux, prenoms_epoux, age_epoux, profession_epoux,
            nom_epouse, prenoms_epouse, age_epouse, profession_epouse,
            date_mariage, lieu_mariage, temoin_epoux, temoin_epouse,
            id_utilisateur, id_arrond
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['nom_epoux'], $_POST['prenoms_epoux'], $_POST['age_epoux'], $_POST['profession_epoux'],
            $_POST['nom_epouse'], $_POST['prenoms_epouse'], $_POST['age_epouse'], $_POST['profession_epouse'],
            $_POST['date_mariage'], $_POST['lieu_mariage'], $_POST['temoin_epoux'], $_POST['temoin_epouse'],
            $_SESSION['id_utilisateur'], $_SESSION['id_arrond']
        ]);

        $_SESSION['global_success'] = "✅ Acte de mariage ajouté avec succès.";
        header("Location: list.php");
        exit;
    }

    // Modification d’un acte
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
        $stmt = $pdo->prepare("UPDATE mariage SET 
            nom_epoux=?, prenoms_epoux=?, age_epoux=?, profession_epoux=?,
            nom_epouse=?, prenoms_epouse=?, age_epouse=?, profession_epouse=?,
            date_mariage=?, lieu_mariage=?, temoin_epoux=?, temoin_epouse=?
            WHERE id_mariage=?");
        
        $stmt->execute([
            $_POST['nom_epoux'], $_POST['prenoms_epoux'], $_POST['age_epoux'], $_POST['profession_epoux'],
            $_POST['nom_epouse'], $_POST['prenoms_epouse'], $_POST['age_epouse'], $_POST['profession_epouse'],
            $_POST['date_mariage'], $_POST['lieu_mariage'], $_POST['temoin_epoux'], $_POST['temoin_epouse'],
            $_POST['id_mariage']
        ]);

        $_SESSION['global_success'] = "✏️ Acte de mariage mis à jour avec succès.";
        header("Location: list.php");
        exit;
    }

    // Suppression d’un acte
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'delete' && !empty($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM mariage WHERE id_mariage = ?");
        $stmt->execute([$_GET['id']]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['global_success'] = "🗑️ Acte de mariage supprimé avec succès.";
        } else {
            $_SESSION['global_error'] = "⚠️ Acte introuvable ou déjà supprimé.";
        }

        header("Location: list.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['global_error'] = "Erreur BDD : " . $e->getMessage();
    header("Location: list.php");
    exit;
}
