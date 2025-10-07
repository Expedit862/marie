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
    $stmt = $pdo->prepare("SELECT * FROM mariage WHERE id_mariage = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM mariage WHERE id_mariage = ? AND id_arrond = ?");
    $stmt->execute([$id, $session_arrond]);
}
$mariage = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mariage) {
    $_SESSION['global_error'] = "Acte introuvable ou vous n'avez pas accès.";
    header("Location: list.php");
    exit;
}

// si admin, récupérer arrondissements
$arrondissements = [];
if ($role == 1) {
    $rs = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond");
    $arrondissements = $rs->fetchAll(PDO::FETCH_ASSOC);
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center text-warning">✏️ Modifier l'acte de mariage</h2>

    <form action="treatment.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_mariage" value="<?= htmlspecialchars($mariage['id_mariage']); ?>">

        <h5>Informations sur l'époux</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom époux</label>
                <input type="text" name="nom_epoux" class="form-control" value="<?= htmlspecialchars($mariage['nom_epoux']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Prénoms époux</label>
                <input type="text" name="prenoms_epoux" class="form-control" value="<?= htmlspecialchars($mariage['prenoms_epoux']); ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Âge époux</label>
                <input type="number" name="age_epoux" class="form-control" value="<?= htmlspecialchars($mariage['age_epoux']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Profession époux</label>
                <input type="text" name="profession_epoux" class="form-control" value="<?= htmlspecialchars($mariage['profession_epoux']); ?>">
            </div>
        </div>

        <h5>Informations sur l'épouse</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom épouse</label>
                <input type="text" name="nom_epouse" class="form-control" value="<?= htmlspecialchars($mariage['nom_epouse']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Prénoms épouse</label>
                <input type="text" name="prenoms_epouse" class="form-control" value="<?= htmlspecialchars($mariage['prenoms_epouse']); ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Âge épouse</label>
                <input type="number" name="age_epouse" class="form-control" value="<?= htmlspecialchars($mariage['age_epouse']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Profession épouse</label>
                <input type="text" name="profession_epouse" class="form-control" value="<?= htmlspecialchars($mariage['profession_epouse']); ?>">
            </div>
        </div>

        <h5>Détails du mariage</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Date mariage</label>
                <input type="date" name="date_mariage" class="form-control" value="<?= htmlspecialchars($mariage['date_mariage']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Lieu mariage</label>
                <input type="text" name="lieu_mariage" class="form-control" value="<?= htmlspecialchars($mariage['lieu_mariage']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Témoin époux</label>
            <input type="text" name="temoin_epoux" class="form-control" value="<?= htmlspecialchars($mariage['temoin_epoux']); ?>">
        </div>
        <div class="mb-3">
            <label>Témoin épouse</label>
            <input type="text" name="temoin_epouse" class="form-control" value="<?= htmlspecialchars($mariage['temoin_epouse']); ?>">
        </div>

        <?php if ($role == 1): ?>
            <div class="mb-3">
                <label>Arrondissement</label>
                <select name="id_arrond" class="form-select">
                    <?php foreach ($arrondissements as $a): ?>
                        <option value="<?= $a['id_arrond'] ?>" <?= $a['id_arrond'] == $mariage['id_arrond'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nom_arrond']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <button type="submit" class="btn btn-warning">💾 Enregistrer</button>
            <a href="list.php" class="btn btn-secondary">↩ Retour</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
