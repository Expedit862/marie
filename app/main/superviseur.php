<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /mairie/app/auth/login.php");
    exit;
}
include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5 fade-in">
    <!-- Messages de succès/erreur -->
    <?php if (!empty($_SESSION['global_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['global_success']); ?></div>
        <?php unset($_SESSION['global_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['global_error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['global_error']); ?></div>
        <?php unset($_SESSION['global_error']); ?>
    <?php endif; ?>

    <div class="text-center mb-4">
        <h2 class="text-primary fw-bold">Tableau de Bord - Superviseur</h2>
        <p class="text-muted">
            Bienvenue, <?= htmlspecialchars($_SESSION['nom_utilisateur'] ?? 'Superviseur') ?> 👋
        </p>
    </div>

    <div class="row g-4">
        <!-- Naissance -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">👶 Déclaration de Naissance</h5>
                    <p class="card-text">Enregistrez et consultez les naissances.</p>
                    <a href="../naissance/create.php" class="btn btn-success">Ajouter</a>
                    <a href="../naissance/list.php" class="btn btn-outline-success mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Mariage -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">💍 Déclaration de Mariage</h5>
                    <p class="card-text">Enregistrez et consultez les mariages.</p>
                    <a href="../mariage/create.php" class="btn btn-warning">Ajouter</a>
                    <a href="../mariage/list.php" class="btn btn-outline-warning mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Décès -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-danger">⚰️ Déclaration de Décès</h5>
                    <p class="card-text">Enregistrez et consultez les décès.</p>
                    <a href="../deces/create.php" class="btn btn-danger">Ajouter</a>
                    <a href="../deces/list.php" class="btn btn-outline-danger mt-2">Voir la liste</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Carte Profil -->
<div class="col-md-4">
    <div class="card shadow-sm h-100">
        <div class="card-body text-center">
            <h5 class="card-title text-primary">👤 Mon Profil</h5>
            <p class="card-text">Consultez vos informations et modifiez votre mot de passe.</p>
            <a href="profil.php" class="btn btn-outline-primary">Voir le profil</a>
        </div>
    </div>
</div>

</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
