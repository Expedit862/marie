<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Charger les arrondissements depuis la BDD
try {
    $stmt = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond ASC");
    $arrondissements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $arrondissements = [];
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5 fade-in">
    <!-- Affichage des messages globaux -->
    <?php if (!empty($_SESSION['global_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['global_success']); ?></div>
        <?php unset($_SESSION['global_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['global_error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['global_error']); ?></div>
        <?php unset($_SESSION['global_error']); ?>
    <?php endif; ?>

    <h2 class="text-center text-primary mb-4">👤 Créer un nouvel utilisateur</h2>

    <form action="treatment_user.php" method="POST">
        <input type="hidden" name="action" value="create">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="text" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="id_role" class="form-label">Rôle</label>
            <select name="id_role" id="id_role" class="form-select" required>
                <option value="1">Administrateur</option>
                <option value="2">Superviseur</option>
                <option value="3">Analyste</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="id_arrond" class="form-label">Arrondissement</label>
            <select name="id_arrond" id="id_arrond" class="form-select">
                <option value="">-- Aucun (Administrateur) --</option>
                <?php foreach ($arrondissements as $a): ?>
                    <option value="<?= htmlspecialchars($a['id_arrond']) ?>">
                        <?= htmlspecialchars($a['nom_arrond']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Créer l'utilisateur</button>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
