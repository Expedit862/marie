<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mairie - Gestion des Actes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        header.navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
    </style>
</head>
<body>

<header class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="/mairie/index.php">
            <i class="fa-solid fa-city"></i> Mairie
        </a>

        <!-- Menu responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <!-- Liens principaux -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/mairie/index.php">🏠 Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="/mairie/app/naissance/list.php">👶 Naissances</a></li>
                <li class="nav-item"><a class="nav-link" href="/mairie/app/mariage/list.php">💍 Mariages</a></li>
                <li class="nav-item"><a class="nav-link" href="/mairie/app/deces/list.php">⚰️ Décès</a></li>
                
            </ul>

            <!-- Profil -->
            <?php if (!empty($_SESSION['nom_utilisateur'])): ?>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['nom_utilisateur']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/mairie/app/main/profil.php"><i class="fa-solid fa-id-card"></i> Mon profil</a></li>
                        
                        <li><a class="dropdown-item text-danger" href="/mairie/app/auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="container fade-in">
