<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 🚫 Bloquer superviseurs
if ($_SESSION['id_role'] == 2) {
    $_SESSION['global_error'] = "Accès interdit aux statistiques.";
    header("Location: superviseur.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

try {
    // Si Admin → stats globales
    if ($_SESSION['id_role'] == 1) {
        $stmt_naiss = $pdo->query("SELECT COUNT(*) AS total FROM naissance");
        $stmt_mariage = $pdo->query("SELECT COUNT(*) AS total FROM mariage");
        $stmt_deces = $pdo->query("SELECT COUNT(*) AS total FROM deces");
    }
    // Si Analyste → stats limitées à son arrondissement
    elseif ($_SESSION['id_role'] == 3) {
        $stmt_naiss = $pdo->prepare("SELECT COUNT(*) AS total FROM naissance WHERE id_arrond = ?");
        $stmt_naiss->execute([$_SESSION['id_arrond']]);

        $stmt_mariage = $pdo->prepare("SELECT COUNT(*) AS total FROM mariage WHERE id_arrond = ?");
        $stmt_mariage->execute([$_SESSION['id_arrond']]);

        $stmt_deces = $pdo->prepare("SELECT COUNT(*) AS total FROM deces WHERE id_arrond = ?");
        $stmt_deces->execute([$_SESSION['id_arrond']]);
    }

    $nb_naiss = $stmt_naiss->fetch()['total'] ?? 0;
    $nb_mariage = $stmt_mariage->fetch()['total'] ?? 0;
    $nb_deces = $stmt_deces->fetch()['total'] ?? 0;
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">📊 Tableau de bord Statistiques</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-5 bg-body rounded">
                <h4 class="text-success">Naissances</h4>
                <p class="display-6"><?= $nb_naiss ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-5 bg-body rounded">
                <h4 class="text-warning">Mariages</h4>
                <p class="display-6"><?= $nb_mariage ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-5 bg-body rounded">
                <h4 class="text-danger">Décès</h4>
                <p class="display-6"><?= $nb_deces ?></p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
