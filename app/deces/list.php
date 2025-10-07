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
        $stmt = $pdo->query("SELECT * FROM deces ORDER BY date_creation DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM deces WHERE id_arrond = :id_arrond ORDER BY date_creation DESC");
        $stmt->execute([':id_arrond' => $id_arrond]);
    }
    $deces = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-danger text-center mb-4">📋 Liste des Décès</h2>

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
                <th>Nom Défunt</th>
                <th>Prénoms</th>
                <th>Âge</th>
                <th>Date Décès</th>
                <th>Cause</th>
                <th>Date Création</th>
                <th>Télécharger</th>
                <th>Modifier</th>
                <?php if ($id_role == 1): ?><th>Supprimer</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($deces)): ?>
                <?php foreach ($deces as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['id_deces']) ?></td>
                        <td><?= htmlspecialchars($d['nom_defunt']) ?></td>
                        <td><?= htmlspecialchars($d['prenoms_defunt']) ?></td>
                        <td><?= htmlspecialchars($d['age_defunt']) ?></td>
                        <td><?= htmlspecialchars($d['date_deces']) ?></td>
                        <td><?= htmlspecialchars($d['cause_deces']) ?></td>
                        <td><?= htmlspecialchars($d['date_creation']) ?></td>
                        <td><a href="../print/print_acte.php?type=deces&id=<?= $d['id_deces']; ?>" class="btn btn-sm btn-primary">📄 PDF</a></td>
                        <td><a href="edit.php?id=<?= $d['id_deces']; ?>" class="btn btn-sm btn-warning">✏️ Modifier</a></td>
                        <?php if ($id_role == 1): ?>
                        <td><a href="treatment.php?action=delete&id=<?= $d['id_deces']; ?>" onclick="return confirm('Supprimer cet acte ?');" class="btn btn-sm btn-danger">🗑️supprimer</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="<?= $id_role == 1 ? '10' : '9' ?>" class="text-center text-muted">Aucun décès enregistré.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
