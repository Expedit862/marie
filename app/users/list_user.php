<?php
session_start();

if (!isset($_SESSION['id_utilisateur']) || $_SESSION['id_role'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

try {
    $stmt = $pdo->query("SELECT u.*, r.nom_role, a.nom_arrond 
                         FROM utilisateur u
                         LEFT JOIN role r ON u.id_role = r.id_role
                         LEFT JOIN arrondissement a ON u.id_arrond = a.id_arrond
                         ORDER BY u.id_utilisateur DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <h2 class="text-primary text-center mb-4">📋 Liste des Utilisateurs</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Arrondissement</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['id_utilisateur']) ?></td>
                        <td><?= htmlspecialchars($u['nom']) ?></td>
                        <td><?= htmlspecialchars($u['prenom']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['nom_role']) ?></td>
                        <td><?= htmlspecialchars($u['nom_arrond'] ?? '—') ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= $u['id_utilisateur'] ?>" class="btn btn-sm btn-warning">✏️ Modifier</a>
                        </td>
                        <td>
                            <a href="treatment_user.php?action=delete&id=<?= $u['id_utilisateur'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">Aucun utilisateur trouvé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
