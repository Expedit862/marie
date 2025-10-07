<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /mairie/app/auth/login.php");
    exit;
}

$role = $_SESSION['id_role'] ?? null;
$session_arrond = $_SESSION['id_arrond'] ?? null;

if (!isset($_GET['id'])) {
    $_SESSION['global_error'] = "Aucun acte sélectionné.";
    header("Location: list.php");
    exit;
}

$id = (int)$_GET['id'];

if ($role == 1) {
    $stmt = $pdo->prepare("SELECT * FROM deces WHERE id_deces = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM deces WHERE id_deces = ? AND id_arrond = ?");
    $stmt->execute([$id, $session_arrond]);
}
$deces = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$deces) {
    $_SESSION['global_error'] = "Acte introuvable ou vous n'avez pas accès.";
    header("Location: list.php");
    exit;
}

$arrondissements = [];
if ($role == 1) {
    $rs = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond");
    $arrondissements = $rs->fetchAll(PDO::FETCH_ASSOC);
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center text-danger">✏️ Modifier l'acte de décès</h2>

    <form action="treatment.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_deces" value="<?= htmlspecialchars($deces['id_deces']); ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom défunt</label>
                <input type="text" name="nom_defunt" class="form-control" value="<?= htmlspecialchars($deces['nom_defunt']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Prénoms défunt</label>
                <input type="text" name="prenoms_defunt" class="form-control" value="<?= htmlspecialchars($deces['prenoms_defunt']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Âge</label>
                <input type="number" name="age_defunt" class="form-control" value="<?= htmlspecialchars($deces['age_defunt']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Sexe</label>
                <select name="sexe_defunt" class="form-select">
                    <option value="M" <?= $deces['sexe_defunt'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= $deces['sexe_defunt'] === 'F' ? 'selected' : '' ?>>Féminin</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Cause décès</label>
            <input type="text" name="cause_deces" class="form-control" value="<?= htmlspecialchars($deces['cause_deces']); ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Date décès</label>
                <input type="date" name="date_deces" class="form-control" value="<?= htmlspecialchars($deces['date_deces']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Heure décès</label>
                <input type="time" name="heure_deces" class="form-control" value="<?= htmlspecialchars($deces['heure_deces']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Nom déclarant</label>
            <input type="text" name="nom_declarant" class="form-control" value="<?= htmlspecialchars($deces['nom_declarant']); ?>">
        </div>

        <?php if ($role == 1): ?>
            <div class="mb-3">
                <label>Arrondissement</label>
                <select name="id_arrond" class="form-select">
                    <?php foreach ($arrondissements as $a): ?>
                        <option value="<?= $a['id_arrond'] ?>" <?= $a['id_arrond'] == $deces['id_arrond'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nom_arrond']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <button type="submit" class="btn btn-danger">💾 Enregistrer</button>
            <a href="list.php" class="btn btn-secondary">↩ Retour</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
