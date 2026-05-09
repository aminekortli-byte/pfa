<?php
session_start();

// EMPÊCHER LA MISE EN CACHE (Correction BFCache)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../config/database.php';

// Sécurité : Vérifier si l'utilisateur est connecté (idéalement un PATIENT)
$is_logged_in = isset($_SESSION['id']);
$user_role = $_SESSION['role'] ?? null;

// Routage intelligent pour le bouton "Mon Espace"
$my_space_link = 'login.php';
if ($is_logged_in) {
    if ($user_role === 'ADMIN') $my_space_link = 'admin_dashboard.php';
    elseif ($user_role === 'MEDECIN') $my_space_link = 'doctor_dashboard.php';
    elseif ($user_role === 'SECRETAIRE') $my_space_link = 'secretaire_dashboard.php';
    else $my_space_link = 'patient_dashboard.php';
}

// Logique de recherche et de filtrage
$search_query = $_GET['q'] ?? '';
$specialite_filter = $_GET['specialite'] ?? '';

$sql = "SELECT id, nom, specialite, email FROM utilisateurs WHERE role = 'MEDECIN'";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND nom LIKE :q";
    $params[':q'] = '%' . $search_query . '%';
}

if (!empty($specialite_filter)) {
    $sql .= " AND specialite = :spec";
    $params[':spec'] = $specialite_filter;
}

$stmt = $db->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des spécialités uniques pour le menu déroulant
$stmt_specs = $db->query("SELECT DISTINCT specialite FROM utilisateurs WHERE role = 'MEDECIN' AND specialite IS NOT NULL AND specialite != ''");
$specialites = $stmt_specs->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trouver un Médecin | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        .doctor-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-bottom: 4px solid transparent;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(11, 59, 95, 0.1) !important;
            border-bottom: 4px solid var(--fresh-mint);
        }
    </style>
</head>
<body>
    <div class="sahtek-transition">
        <div class="glass-slash light-green"></div>
        <div class="glass-slash dark-green"></div>
    </div>
    
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <nav class="navbar navbar-expand-lg glass-panel fixed-top px-3">
        <div class="container">
            <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="dashboard.php">
                <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <?php if ($is_logged_in): ?>
                    <span class="fw-bold brand-text me-2 d-none d-md-block">
                        <i class="bi bi-person-circle text-primary me-1"></i> 
                        <?= htmlspecialchars($_SESSION['nom']) ?>
                    </span>
                    <a class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" href="<?= $my_space_link ?>">
                        <i class="bi bi-grid-1x2 me-1"></i> Mon Espace
                    </a>
                    <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="logout.php">Déconnexion</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm rounded-pill px-4" href="login.php">Connexion</a>
                    <a class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" href="register.php">S'inscrire</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <div style="margin-top: 120px;"></div>

    <div class="container pb-5">
        
        <div class="mb-5 text-center animate-slide-up">
            <h1 class="fw-bold brand-text" style="font-size: 2.5rem;">Trouvez votre spécialiste</h1>
            <p class="text-muted fs-5 mb-4">Recherchez parmi notre réseau d'experts médicaux et prenez rendez-vous.</p>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="glass-card p-4">
                        <form action="search_doctors.php" method="GET" class="row g-2">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" name="q" class="form-control bg-light border-0 py-3" placeholder="Nom du médecin..." value="<?= htmlspecialchars($search_query) ?>" style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <select name="specialite" class="form-select bg-light border-0 py-3" style="border-radius: 12px;">
                                    <option value="">Toutes les spécialités</option>
                                    <?php foreach ($specialites as $spec): ?>
                                        <option value="<?= htmlspecialchars($spec) ?>" <?= ($specialite_filter === $spec) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($spec) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 h-100 rounded-3 shadow-sm fw-bold">Rechercher</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($doctors)): ?>
                <div class="col-12 text-center animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="glass-card p-5">
                        <div class="icon-circle mb-3 mx-auto" style="width: 80px; height: 80px; border-radius: 20px; background: rgba(220, 53, 69, 0.08); color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4 class="fw-bold brand-text">Aucun médecin trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos critères de recherche.</p>
                        <a href="search_doctors.php" class="btn btn-outline-primary rounded-pill mt-2">Réinitialiser la recherche</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($doctors as $index => $doc): ?>
                    <?php 
                        $initials = strtoupper(substr($doc['nom'], 0, 2));
                        $delay = 0.1 + ($index * 0.05); // Effet cascade
                    ?>
                    <div class="col-md-6 col-lg-4 animate-slide-up" style="animation-delay: <?= $delay ?>s;">
                        <div class="glass-card doctor-card p-4 h-100 d-flex flex-column text-center">
                            <div class="mx-auto mb-3 shadow-sm d-flex align-items-center justify-content-center fw-bold" 
                                 style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, rgba(11, 59, 95, 0.1), rgba(45, 212, 191, 0.2)); color: var(--deep-medical); font-size: 1.5rem;">
                                <?= htmlspecialchars($initials) ?>
                            </div>
                            <h5 class="fw-bold brand-text mb-1"> <?= htmlspecialchars($doc['nom']) ?></h5>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-bookmark-star text-primary me-1"></i> <?= htmlspecialchars($doc['specialite'] ?? 'Spécialiste') ?>
                            </p>
                            
                            <hr class="text-muted opacity-25 w-100 my-2">
                            
                            <div class="mt-auto pt-3 d-flex flex-column gap-2">
                                <?php if ($is_logged_in && $user_role === 'PATIENT'): ?>
                                    <a href="rendezvous.php" class="btn btn-primary rounded-pill w-100 shadow-sm">
                                        <i class="bi bi-calendar-plus me-1"></i> Prendre Rendez-vous
                                    </a>
                                <?php elseif ($is_logged_in): ?>
                                    <button class="btn btn-outline-secondary rounded-pill w-100" disabled>Réservé aux patients</button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary rounded-pill w-100">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Connectez-vous
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="sahtek-transition.js"></script>
</body>
</html>