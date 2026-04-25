<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['role'])) {
    header("Location: patient_dashboard.php");
    exit();
}

require_once '../config/database.php'; // Using our standard database connection

$errors  = [];
$success = false;
$old     = [];

// ── PROCESS FORM ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    // Raw inputs
    $nom         = trim($_POST['nom']            ?? '');
    $prenom      = trim($_POST['prenom']         ?? '');
    $email       = trim($_POST['email']          ?? '');
    $telephone   = trim($_POST['telephone']      ?? '');
    $password    = $_POST['password']            ?? '';
    $confirm_pwd = $_POST['confirm_password']    ?? '';

    // ── Validation ──────────────────────────────────────────────────────────
    if (empty($nom) || empty($prenom)) {
        $errors['nom'] = "Le nom et le prénom sont obligatoires.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "L'adresse e-mail n'est pas valide.";
    } else {
        $stmt = $db->prepare("SELECT id FROM utilisateurs WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Cette adresse e-mail est déjà utilisée.";
        }
    }

    if (empty($password) || strlen($password) < 8) {
        $errors['password'] = "Minimum 8 caractères.";
    } elseif ($password !== $confirm_pwd) {
        $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
    }

    // ── INSERT si aucune erreur ──────────────────────────────────────────────
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        
        // Merge Mansour's Nom/Prenom into our single 'nom' column
        $nom_complet = $prenom . ' ' . $nom;

        // Insert into our exact 'utilisateurs' schema, forcing 'PATIENT' role
        $stmt = $db->prepare("
            INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role)
            VALUES (:nom, :email, :tel, :mdp, 'PATIENT')
        ");
        $stmt->execute([
            ':nom' => $nom_complet,
            ':email' => $email,
            ':tel' => $telephone,
            ':mdp' => $hashed
        ]);
        
        $new_id = (int)$db->lastInsertId();

        // ── Setup Sessions for Developer 4's Booking Engine ──────────────────
        $_SESSION['id']     = $new_id;
        $_SESSION['nom']    = $nom_complet;
        $_SESSION['role']   = 'PATIENT';

        $success = true;
    }
}

// ── Helpers ─────────────────────────────────────────────────────────────────
function old(string $key): string {
    global $old;
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
function hasErr(string $key): string {
    global $errors;
    return isset($errors[$key]) ? 'is-invalid' : '';
}
function showErr(string $key): string {
    global $errors;
    return isset($errors[$key])
        ? '<div class="invalid-feedback text-start ps-2">' . htmlspecialchars($errors[$key], ENT_QUOTES, 'UTF-8') . '</div>'
        : '';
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
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
        .login-card { width: 100%; max-width: 600px; padding: 3rem; }
        .strength-bar { height: 5px; border-radius: 3px; transition: width .3s, background .3s; }
        .invalid-feedback { font-size: 0.82rem; }
        .custom-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.35); display: none; align-items: center; justify-content: center; z-index: 9999; backdrop-filter: blur(4px); }
        .custom-modal-overlay.show { display: flex; }
        .custom-modal { max-width: 400px; width: 90%; text-align: center; padding: 2.5rem; }
        .modal-icon { width: 70px; height: 70px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.25rem; }
        .pwd-rules { font-size: .8rem; color: #6c757d; text-align: left; margin-top: .35rem; line-height: 1.7; }
        .pwd-rules span { margin-right: .5rem; }
        .pwd-rule { opacity: .5; transition: opacity .2s; }
        .pwd-rule.ok { opacity: 1; color: #1bb3a0; }
    </style>
</head>
<body>

<div class="bg-blobs">
    <div class="blob blob-1"></div><div class="blob blob-2"></div><div class="blob blob-3"></div>
</div>

<?php if (!empty($errors)): ?>
<div class="position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index:9000; min-width:320px;">
    <div class="alert alert-danger alert-dismissible shadow-sm rounded-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Corrigez les erreurs</strong> dans le formulaire ci-dessous.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="glass-card login-card animate-slide-up">
    <div class="text-center mb-4">
        <div class="mx-auto mb-4 shadow-sm" style="width:80px;height:80px;border-radius:25px;background:white;color:var(--fresh-mint);display:flex;align-items:center;justify-content:center;font-size:2.5rem;border:2px solid rgba(45,212,191,0.2);">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h3 class="fw-bold brand-text mb-2">Inscription Patient</h3>
        <p class="text-muted mb-0">Créez votre compte Sahtek gratuitement.</p>
    </div>

    <form method="POST" action="register.php" novalidate>
        <div class="row g-3 mb-2">
            <div class="col-md-6">
                <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control bg-light border-0 py-3 <?= hasErr('nom') ?>" placeholder="Votre nom" style="border-radius:18px;" value="<?= old('nom') ?>">
                <?= showErr('nom') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Prénom <span class="text-danger">*</span></label>
                <input type="text" name="prenom" class="form-control bg-light border-0 py-3 <?= hasErr('prenom') ?>" placeholder="Votre prénom" style="border-radius:18px;" value="<?= old('prenom') ?>">
                <?= showErr('prenom') ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Adresse e-mail <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control bg-light border-0 py-3 <?= hasErr('email') ?>" placeholder="exemple@email.com" style="border-radius:18px;" value="<?= old('email') ?>">
            <?= showErr('email') ?>
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Téléphone <span class="text-danger">*</span></label>
            <input type="tel" name="telephone" class="form-control bg-light border-0 py-3 <?= hasErr('telephone') ?>" placeholder="+216 XX XXX XXX" style="border-radius:18px;" value="<?= old('telephone') ?>">
            <?= showErr('telephone') ?>
        </div>

        <div class="mb-3">
            <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Date de naissance <span class="text-danger">*</span></label>
            <input type="date" name="date_naissance" class="form-control bg-light border-0 py-3" style="border-radius:18px;">
        </div>

        <div class="mb-2">
            <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Mot de passe <span class="text-danger">*</span></label>
            <div class="position-relative">
                <input type="password" name="password" id="passwordInput" class="form-control bg-light border-0 py-3 <?= hasErr('password') ?>" placeholder="Mot de passe" style="border-radius:18px; padding-right:3rem;">
                <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3 text-muted" id="togglePwd" tabindex="-1"><i class="bi bi-eye" id="eyeIcon"></i></button>
            </div>
            <?= showErr('password') ?>
        </div>

        <div class="mb-4">
            <label class="form-label fw-medium text-start d-block" style="font-size:.85rem;">Confirmer le mot de passe <span class="text-danger">*</span></label>
            <input type="password" name="confirm_password" id="confirmInput" class="form-control bg-light border-0 py-3 <?= hasErr('confirm_password') ?>" placeholder="Répétez le mot de passe" style="border-radius:18px;">
            <?= showErr('confirm_password') ?>
        </div>

        <button class="btn btn-primary w-100 py-3 mb-4 rounded-pill shadow-sm" type="submit" style="font-size:1.1rem;">
            <i class="bi bi-person-check me-2"></i>Créer mon compte
        </button>
        <p class="text-muted mb-0 text-center">Déjà inscrit ? <a href="login.php" class="text-primary fw-bold text-decoration-none">Se connecter</a></p>
    </form>
</div>

<div class="custom-modal-overlay <?= $success ? 'show' : '' ?>" id="successModal">
    <div class="glass-card custom-modal">
        <div class="modal-icon" style="background:rgba(45,212,191,0.2);color:var(--fresh-mint);"><i class="bi bi-shield-check"></i></div>
        <h4 class="fw-bold brand-text mb-3">Inscription réussie !</h4>
        <p class="text-muted mb-0">Votre compte a été créé. Redirection vers votre tableau de bord…</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if ($success): ?>
setTimeout(() => { window.location.href = 'patient_dashboard.php'; }, 2000);
<?php endif; ?>
document.getElementById('togglePwd').addEventListener('click', () => {
    const inp = document.getElementById('passwordInput');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; } 
    else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
});
</script>
</body>
</html>