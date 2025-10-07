<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Récupérer les arrondissements
$stmt = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement");
$arrondissements = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-warning text-center mb-4">💍 Déclaration de Mariage</h2>

    <?php if (!empty($_SESSION['global_error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['global_error']; unset($_SESSION['global_error']); ?></div>
    <?php endif; ?>

    <form action="treatment.php" method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nom de l'Époux</label>
            <input type="text" name="nom_epoux" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Prénoms de l'Époux</label>
            <input type="text" name="prenoms_epoux" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Âge de l'Époux</label>
            <input type="number" name="age_epoux" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Profession de l'Époux</label>
            <input type="text" name="profession_epoux" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nom de l'Épouse</label>
            <input type="text" name="nom_epouse" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Prénoms de l'Épouse</label>
            <input type="text" name="prenoms_epouse" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Âge de l'Épouse</label>
            <input type="number" name="age_epouse" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Profession de l'Épouse</label>
            <input type="text" name="profession_epouse" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date du Mariage</label>
            <input type="date" name="date_mariage" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Lieu du Mariage</label>
            <input type="text" name="lieu_mariage" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Témoin de l'Époux</label>
            <input type="text" name="temoin_epoux" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Témoin de l'Épouse</label>
            <input type="text" name="temoin_epouse" class="form-control" required>
        </div>

        <!-- Choix de l’arrondissement -->
        <div class="col-md-12">
            <label class="form-label">Arrondissement</label>
            <select name="id_arrond" class="form-control" required>
                <option value="">-- Sélectionnez un arrondissement --</option>
                <?php foreach ($arrondissements as $a): ?>
                    <option value="<?= $a['id_arrond'] ?>"><?= htmlspecialchars($a['nom_arrond']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12 text-center">
            <button type="submit" class="btn btn-warning">Enregistrer</button>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
