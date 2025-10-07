<?php



include_once __DIR__ . '/../common/header.php';

// Connexion à la base
require_once __DIR__ . '/../../config/database.php';

// Récupération du nombre total de naissances
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM naissance");
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<div class="container mt-5 text-center fade-in">
    <h2 class="text-primary mb-4">📊 Statistiques sur les Naissances</h2>
    <p class="fs-4">Nombre total de naissances enregistrées : 
        <span class="fw-bold text-success"><?= htmlspecialchars($total); ?></span>
    </p>
    <a href="analytics.php" class="btn btn-secondary mt-3">⬅ Retour</a>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
