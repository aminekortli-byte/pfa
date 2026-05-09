<?php
// view/login.php
session_start();
require_once '../config/database.php';
require_once '../controller/traitement.php';

$cnx = $db; // Fix undefined $cnx since our database.php uses $db

// Déjà connecté → rediriger vers le bon tableau de bord
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'ADMIN')          header("Location: admin_dashboard.php");
    elseif ($_SESSION['role'] === 'MEDECIN')    header("Location: doctor_dashboard.php");
    elseif ($_SESSION['role'] === 'SECRETAIRE') header("Location: secretaire_dashboard.php");
    else                                        header("Location: patient_dashboard.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = ConnectUser($cnx, $_POST);
    
    if ($user) {
        // FIXED: Using 'id' instead of 'user_id' to perfectly match the Booking Engine!
        $_SESSION['id']         = $user['id'];
        $_SESSION['nom']        = $user['nom'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['specialite'] = $user['specialite'] ?? '';

        // Routage après connexion réussie
        if ($user['role'] === 'ADMIN') {
            header("Location: admin_dashboard.php");
        } elseif ($user['role'] === 'MEDECIN') {
            header("Location: doctor_dashboard.php");
        } elseif ($user['role'] === 'SECRETAIRE') {
            header("Location: secretaire_dashboard.php");
        } else {
            header("Location: patient_dashboard.php"); // Fallback pour les patients
        }
        exit();
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        body { height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; }
        .login-card { width: 100%; max-width: 480px; padding: 3rem; }
    </style>
</head>
<body>
    <a href="dashboard.php" class="position-absolute top-0 start-0 m-4 btn btn-light rounded-pill shadow-sm fw-bold animate-slide-up" style="z-index: 10; color: var(--deep-medical);">
        <i class="bi bi-arrow-left me-2"></i> Accueil
    </a>

    <div class="sahtek-transition">
        <div class="glass-slash light-green"></div>
        <div class="glass-slash dark-green"></div>
    </div>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="glass-card login-card text-center animate-slide-up" style="animation-delay: 0.1s;">
        <div class="mx-auto mb-4 shadow-sm" style="width:80px;height:80px;border-radius:25px;background:white;color:var(--fresh-mint);display:flex;align-items:center;justify-content:center;font-size:2.5rem;border:2px solid rgba(45,212,191,0.2);">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>

        <h3 class="fw-bold brand-text mb-2">Bon retour !</h3>
        <p class="text-muted mb-3">Connectez-vous pour accéder à votre espace.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger text-start rounded-3 py-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success text-start rounded-3 py-2 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>Compte créé avec succès ! Connectez-vous.
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control bg-light border-0 py-3" id="emailInput"
                       name="email" placeholder="email@exemple.com" style="border-radius:18px;" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <label for="emailInput" class="text-muted px-4">Adresse email</label>
            </div>
            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control bg-light border-0 py-3" id="passwordInput"
                       name="password" placeholder="Mot de passe" style="border-radius:18px;" required>
                <label for="passwordInput" class="text-muted px-4">Mot de passe</label>
            </div>

            <button class="btn btn-primary w-100 py-3 mb-4 rounded-pill shadow-sm" type="submit" style="font-size:1.1rem;">
                <i class="bi bi-shield-lock me-2"></i>Se connecter
            </button>

            <p class="text-muted mb-0">Pas encore de compte ?
                <a href="register.php" class="text-primary fw-bold text-decoration-none">Créer un compte</a>
            </p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="sahtek-transition.js"></script>
</body>
</html>