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
        // Admin voir tout
        $stmt = $pdo->query("SELECT * FROM naissance ORDER BY date_creation DESC");
    } else {
        // Superviseur voir uniquement son arrondissement
        $stmt = $pdo->prepare("SELECT * FROM naissance WHERE id_arrond = :id_arrond ORDER BY date_creation DESC");
        $stmt->execute([':id_arrond' => $id_arrond]);
    } 

    
    $naissances = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-success text-center mb-4">📋 Liste des Naissances</h2>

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
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Sexe</th>
                <th>Date Naissance</th>
                <th>Lieu</th>
                <th>Père</th>
                <th>Mère</th>
                <th>Date Création</th>
                <th>Télécharger</th>
                <th>Modifier</th>
                <?php if ($id_role == 1): ?> 
                    <th>Supprimer</th>
                <?php endif; ?>
                
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($naissances)): ?>
                <?php foreach ($naissances as $n): ?>
                    <tr>
                        <td><?= htmlspecialchars($n['id_naissance']) ?></td>
                        <td><?= htmlspecialchars($n['nom_enfant']) ?></td>
                        <td><?= htmlspecialchars($n['prenoms_enfant']) ?></td>
                        <td><?= htmlspecialchars($n['sexe_enfant']) ?></td>
                        <td><?= htmlspecialchars($n['date_naissance']) ?></td>
                        <td><?= htmlspecialchars($n['lieu_naissance']) ?></td>
                        <td><?= htmlspecialchars($n['nom_pere']) ?></td>
                        <td><?= htmlspecialchars($n['nom_mere']) ?></td>
                        <td><?= htmlspecialchars($n['date_creation']) ?></td>
                        <td>
                            <a href="../print/print_acte.php?type=naissance&id=<?= $n['id_naissance']; ?>" class="btn btn-sm btn-primary">📄 PDF</a>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $n['id_naissance']; ?>" class="btn btn-sm btn-warning">✏️ Modifier</a>
                        </td>
                        <?php if ($id_role == 1): ?>
                            <td>
                                <a href="treatment.php?action=delete&id=<?= $n['id_naissance']; ?>" 
                                   onclick="return confirm('Voulez-vous vraiment supprimer cet acte ?');" 
                                   class="btn btn-sm btn-danger">🗑️supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="<?= $id_role == 1 ? '12' : '11' ?>" class="text-center text-muted">Aucune naissance enregistrée.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
