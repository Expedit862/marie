<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_GET['id'])) {
    $_SESSION['global_error'] = "Utilisateur introuvable.";
    header("Location: list_user.php");
    exit;
}

$id = (int) $_GET['id'];

try {
    // Récupérer l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION['global_error'] = "Utilisateur introuvable.";
        header("Location: list_user.php");
        exit;
    }

    // Récupérer les rôles
    $roles = $pdo->query("SELECT * FROM role ORDER BY nom_role")->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les arrondissements
    $arronds = $pdo->query("SELECT * FROM arrondissement ORDER BY nom_arrond")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $_SESSION['global_error'] = "Erreur : " . $e->getMessage();
    header("Location: list_user.php");
    exit;
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">✏️ Modifier l'utilisateur</h2>

    <form action="treatment_user.php" method="POST" class="p-4 border rounded bg-light">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($user['id_utilisateur']); ?>">

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="id_role" class="form-select" required>
                <option value="">-- Sélectionnez un rôle --</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id_role']; ?>" <?= ($role['id_role'] == $user['id_role']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($role['nom_role']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Arrondissement</label>
            <select name="id_arrond" class="form-select">
                <option value="">-- Aucun --</option>
                <?php foreach ($arronds as $arr): ?>
                    <option value="<?= $arr['id_arrond']; ?>" <?= ($arr['id_arrond'] == $user['id_arrond']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($arr['nom_arrond']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success">💾 Enregistrer</button>
            <a href="list_user.php" class="btn btn-secondary">⬅ Retour</a>
        </div>
    </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
