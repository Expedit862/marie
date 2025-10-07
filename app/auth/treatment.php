<?php
session_start();


// Réinitialiser les messages
$_SESSION['global_error'] = "";
$_SESSION['global_success'] = "";

// Vérifier si les champs sont bien envoyés
if (empty($_POST['email']) || empty($_POST['password'])) {
    $_SESSION['global_error'] = "Veuillez remplir tous les champs.";
    header("Location: login.php");
    exit;
}

// Récupérer les données envoyées
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Connexion à la BDD
try {
    $pdo = new PDO("mysql:host=localhost;dbname=mairie;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la BDD : " . $e->getMessage());
}

// Vérifier si l'utilisateur existe
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);



// Vérifier le mot de passe sans hash
if ($user && $password === $user['password']) {
    // Authentification réussie
    $_SESSION['id_utilisateur']  = $user['id_utilisateur'];
    $_SESSION['email']           = $user['email'];
    $_SESSION['nom_utilisateur'] = trim(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? ''));
    $_SESSION['id_role']         = $user['id_role'];
    $_SESSION['id_arrond']       = $user['id_arrond'];

    $_SESSION['global_success'] = "Connexion réussie !";

    // Redirection selon le rôle
    if ($user['id_role'] == 1) {
        header("Location: /mairie/app/main/home.php"); // Admin
    } elseif ($user['id_role'] == 2) {
        header("Location: /mairie/app/main/superviseur.php"); // Superviseur
    } elseif ($user['id_role'] == 3) {
        header("Location: /mairie/app/main/analytics.php"); // Analyste
    } else {
        header("Location: /mairie/app/main/home.php");
    }
    exit;
} else {
    // Mauvais mot de passe ou email
    $_SESSION['global_error'] = "Adresse email ou mot de passe incorrect.";
    header("Location: login.php");
    exit;
}
