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

// si admin, pas de restriction ; sinon limiter à l'arrondissement de session
if ($role == 1) {
    $stmt = $pdo->prepare("SELECT * FROM naissance WHERE id_naissance = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM naissance WHERE id_naissance = ? AND id_arrond = ?");
    $stmt->execute([$id, $session_arrond]);
}
$naissance = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$naissance) {
    $_SESSION['global_error'] = "Acte introuvable ou vous n'avez pas accès.";
    header("Location: list.php");
    exit;
}

// si admin, récupérer la liste des arrondissements pour le select
$arrondissements = [];
if ($role == 1) {
    $rs = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond");
    $arrondissements = $rs->fetchAll(PDO::FETCH_ASSOC);
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center text-warning">✏️ Modifier l'acte de naissance</h2>

    <form action="treatment.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_naissance" value="<?= htmlspecialchars($naissance['id_naissance']); ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom_enfant" class="form-control" value="<?= htmlspecialchars($naissance['nom_enfant']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Prénoms</label>
                <input type="text" name="prenoms_enfant" class="form-control" value="<?= htmlspecialchars($naissance['prenoms_enfant']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Sexe</label>
            <select name="sexe_enfant" class="form-select">
                <option value="M" <?= $naissance['sexe_enfant'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                <option value="F" <?= $naissance['sexe_enfant'] === 'F' ? 'selected' : '' ?>>Féminin</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Date de naissance</label>
                <input type="date" name="date_naissance" class="form-control" value="<?= htmlspecialchars($naissance['date_naissance']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Lieu de naissance</label>
                <input type="text" name="lieu_naissance" class="form-control" value="<?= htmlspecialchars($naissance['lieu_naissance']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Heure de naissance</label>
            <input type="time" name="heure_naissance" class="form-control" value="<?= htmlspecialchars($naissance['heure_naissance']); ?>">
        </div>

        <h5 class="mt-4">Informations sur le père</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Nom du père</label>
                <input type="text" name="nom_pere" class="form-control" value="<?= htmlspecialchars($naissance['nom_pere']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Âge du père</label>
                <input type="number" name="age_pere" class="form-control" value="<?= htmlspecialchars($naissance['age_pere']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Profession du père</label>
                <input type="text" name="profession_pere" class="form-control" value="<?= htmlspecialchars($naissance['profession_pere']); ?>">
            </div>
        </div>

        <h5 class="mt-4">Informations sur la mère</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Nom de la mère</label>
                <input type="text" name="nom_mere" class="form-control" value="<?= htmlspecialchars($naissance['nom_mere']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Âge de la mère</label>
                <input type="number" name="age_mere" class="form-control" value="<?= htmlspecialchars($naissance['age_mere']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Profession de la mère</label>
                <input type="text" name="profession_mere" class="form-control" value="<?= htmlspecialchars($naissance['profession_mere']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Sage-femme</label>
            <input type="text" name="sage_femme" class="form-control" value="<?= htmlspecialchars($naissance['sage_femme']); ?>">
        </div>

        <?php if ($role == 1): ?>
            <div class="mb-3">
                <label>Arrondissement</label>
                <select name="id_arrond" class="form-select" required>
                    <?php foreach ($arrondissements as $a): ?>
                        <option value="<?= $a['id_arrond'] ?>" <?= $a['id_arrond'] == $naissance['id_arrond'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nom_arrond']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <button type="submit" class="btn btn-warning">💾 Enregistrer les modifications</button>
            <a href="list.php" class="btn btn-secondary">↩ Retour</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
