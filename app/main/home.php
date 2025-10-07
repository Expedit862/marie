<?php
session_start();

// accès réservé aux admins
if (!isset($_SESSION['id_utilisateur']) || $_SESSION['id_role'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5 fade-in">
    <div class="text-center mb-4">
        <h2 class="text-primary fw-bold">Tableau de Bord - Administrateur</h2>
        <p class="text-muted">Bienvenue, <?= htmlspecialchars($_SESSION['nom_utilisateur'] ?? 'Administrateur') ?> 👋</p>
    </div>

    <div class="row g-4">
        <!-- Utilisateurs -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">👤 Gestion des Utilisateurs</h5>
                    <p class="card-text">Créer / gérer les comptes.</p>
                    <a href="../users/create_user.php" class="btn btn-primary">Créer</a>
                    <a href="../users/list_user.php" class="btn btn-outline-primary mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Naissance -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">👶 Naissance</h5>
                    <p class="card-text">Enregistrer une nouvelle naissance.</p>
                    <a href="../naissance/create.php" class="btn btn-success">Ajouter</a>
                    <a href="../naissance/list.php" class="btn btn-outline-success mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Mariage -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">💍 Mariage</h5>
                    <p class="card-text">Enregistrer un mariage.</p>
                   <a href="../mariage/create.php" class="btn btn-success">Ajouter</a>
                    <a href="../mariage/list.php" class="btn btn-outline-warning mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Décès -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-danger">⚰️ Décès</h5>
                    <p class="card-text">Enregistrer un décès.</p>
                    <a href="../deces/create.php" class="btn btn-danger">Ajouter</a>
                    <a href="../deces/list.php" class="btn btn-outline-danger mt-2">Voir la liste</a>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-info">📊 Statistiques</h5>
                    <p class="card-text">Consulter les statistiques globales.</p>
                    <a href="analytics.php" class="btn btn-info">Voir</a>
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
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
