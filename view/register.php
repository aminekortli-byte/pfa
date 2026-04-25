<?php
// view/register.php
session_start();
include_once __DIR__ . "/../controller/traitement.php";

if (isset($_SESSION['role'])) {
    header("Location: patient_dashboard.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = AddPatient($cnx, $_POST);
    if ($result === true) {
        header("Location: login.php?registered=1");
        exit();
    } elseif ($result === 'email_exists') {
        $error = "Cet email est déjà utilisé.";
    } else {
        $error = "Erreur lors de l'inscription. Veuillez réessayer.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        body { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:40px 0; }
        .login-card { width:100%; max-width:520px; padding:3rem; }
    </style>
</head>
<body>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="glass-card login-card text-center animate-slide-up">
        <div class="mx-auto mb-4 shadow-sm" style="width:80px;height:80px;border-radius:25px;background:white;color:var(--fresh-mint);display:flex;align-items:center;justify-content:center;font-size:2.5rem;border:2px solid rgba(45,212,191,0.2);">
            <i class="bi bi-person-plus-fill"></i>
        </div>

        <h3 class="fw-bold brand-text mb-2">Inscription Patient</h3>
        <p class="text-muted mb-3">Rejoignez Sahtek en tant que nouveau patient.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger text-start rounded-3 py-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-floating mb-3 text-start">
                <input type="text" class="form-control bg-light border-0 py-3" id="nomInput"
                       name="nom" placeholder="Nom complet" style="border-radius:18px;" required
                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                <label for="nomInput" class="text-muted px-4">Nom complet</label>
            </div>
            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control bg-light border-0 py-3" id="emailInput"
                       name="email" placeholder="email@exemple.com" style="border-radius:18px;" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <label for="emailInput" class="text-muted px-4">Adresse email</label>
            </div>
            <div class="form-floating mb-3 text-start">
                <input type="text" class="form-control bg-light border-0 py-3" id="telInput"
                       name="telephone" placeholder="+216..." style="border-radius:18px;"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                <label for="telInput" class="text-muted px-4">Téléphone (optionnel)</label>
            </div>
            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control bg-light border-0 py-3" id="passwordInput"
                       name="password" placeholder="Mot de passe" style="border-radius:18px;"
                       required minlength="6">
                <label for="passwordInput" class="text-muted px-4">Mot de passe (min. 6 caractères)</label>
            </div>

            <button class="btn btn-primary w-100 py-3 mb-4 rounded-pill shadow-sm" type="submit" style="font-size:1.1rem;">
                <i class="bi bi-person-check me-2"></i>Créer mon compte
            </button>

            <p class="text-muted mb-0">Déjà un compte ?
                <a href="login.php" class="text-primary fw-bold text-decoration-none">Se connecter</a>
            </p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
