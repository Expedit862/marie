<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /mairie/app/auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$id_role = $_SESSION['id_role'] ?? null;
$id_arrond = $_SESSION['id_arrond'] ?? null;

try {
    if ($id_role == 1) {
        $stmt = $pdo->query("SELECT * FROM mariage ORDER BY date_creation DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM mariage WHERE id_arrond = :id_arrond ORDER BY date_creation DESC");
        $stmt->execute([':id_arrond' => $id_arrond]);
    }
    $mariages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-warning text-center mb-4">📋 Liste des Mariages</h2>

    <?php if (!empty($_SESSION['global_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['global_success']; ?></div>
        <?php unset($_SESSION['global_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['global_error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['global_error']; ?></div>
        <?php unset($_SESSION['global_error']); ?>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom Époux</th>
                <th>Nom Épouse</th>
                <th>Date Mariage</th>
                <th>Lieu</th>
                <th>Date Création</th>
                <th>Télécharger</th>
                <th>Modifier</th>
                <?php if ($id_role == 1): ?><th>Supprimer</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($mariages)): ?>
                <?php foreach ($mariages as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['id_mariage']) ?></td>
                        <td><?= htmlspecialchars($m['nom_epoux']) ?></td>
                        <td><?= htmlspecialchars($m['nom_epouse']) ?></td>
                        <td><?= htmlspecialchars($m['date_mariage']) ?></td>
                        <td><?= htmlspecialchars($m['lieu_mariage']) ?></td>
                        <td><?= htmlspecialchars($m['date_creation']) ?></td>
                        <td><a href="../print/print_acte.php?type=mariage&id=<?= $m['id_mariage']; ?>" class="btn btn-sm btn-primary">📄 PDF</a></td>
                        <td><a href="edit.php?id=<?= $m['id_mariage']; ?>" class="btn btn-sm btn-warning">✏️ Modifier</a></td>
                        <?php if ($id_role == 1): ?>
                        <td><a href="treatment.php?action=delete&id=<?= $m['id_mariage']; ?>" onclick="return confirm('Supprimer cet acte ?');" class="btn btn-sm btn-danger">🗑️supprimer</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="<?= $id_role == 1 ? '9' : '8' ?>" class="text-center text-muted">Aucun mariage enregistré.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
