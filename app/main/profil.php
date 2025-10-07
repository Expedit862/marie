<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Récupérer infos utilisateur
$id_utilisateur = $_SESSION['id_utilisateur'];
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = ?");
$stmt->execute([$id_utilisateur]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Utilisateur introuvable !");
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
    <!-- Bouton retour tableau de bord -->
    <div class="mb-3">
        <a href="<?php 
            if ($_SESSION['id_role'] == 1) echo 'home.php';
            elseif ($_SESSION['id_role'] == 2) echo 'superviseur.php';
            elseif ($_SESSION['id_role'] == 3) echo 'analytics.php';
        ?>" class="btn btn-outline-secondary">
            ⬅ Retour au Tableau de Bord
        </a>
    </div>

    <div class="card shadow-lg p-4">
        <h3 class="text-center text-primary mb-4">👤 Mon Profil</h3>

        <!-- Informations utilisateur -->
        <p><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Rôle :</strong> <?= ($_SESSION['id_role'] == 1) ? 'Administrateur' : (($_SESSION['id_role'] == 2) ? 'Superviseur' : 'Analyste'); ?></p>

        <hr>

        <!-- Message si succès/erreur -->
        <?php if (isset($_SESSION['global_success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['global_success']; unset($_SESSION['global_success']); ?></div>
        <?php elseif (isset($_SESSION['global_error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['global_error']; unset($_SESSION['global_error']); ?></div>
        <?php endif; ?>

        <!-- Formulaire pour nouveau mot de passe -->
        <h5 class="text-primary">🔑 Changer mon mot de passe</h5>
        <form action="profil_update.php" method="POST">
            <div class="mb-3">
                <label for="new_password" class="form-label">Nouveau mot de passe</label>
                <input type="password" name="new_password" id="new_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </form>

        <hr>

        <!-- Bouton de déconnexion -->
        <div class="text-center">
            <a href="../auth/logout.php" class="btn btn-danger">🚪 Déconnexion</a>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
