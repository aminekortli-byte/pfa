<?php
session_start();

// Display errors for debugging (Temporary)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

// 1. Fetch Platform Statistics (Users, Doctors, Patients)
$stats = ['total' => 0, 'medecins' => 0, 'patients' => 0];
try {
    $stmt_stats = $db->query("SELECT role, COUNT(*) as count FROM utilisateurs GROUP BY role");
    if ($stmt_stats) {
        while ($row = $stmt_stats->fetch(PDO::FETCH_ASSOC)) {
            $stats['total'] += $row['count'];
            if (strtoupper($row['role']) === 'MEDECIN') $stats['medecins'] = $row['count'];
            if (strtoupper($row['role']) === 'PATIENT') $stats['patients'] = $row['count'];
        }
    }
} catch (Exception $e) {
    // Silently ignore if table doesn't exist yet
}

// 2. Fetch all news/alerts
$alertes = [];
try {
    $tableExists = $db->query("SHOW TABLES LIKE 'alertes'")->rowCount() > 0;
    if ($tableExists) {
        $stmt = $db->query("SELECT * FROM alertes ORDER BY date_creation DESC");
        if ($stmt) {
            $alertes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) {
    // Silently ignore if table doesn't exist yet
}

// 3. SMART ROUTING FOR LOGGED-IN USERS
$my_space_link = 'login.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'ADMIN') $my_space_link = 'admin_dashboard.php';
    elseif ($_SESSION['role'] === 'MEDECIN') $my_space_link = 'doctor_dashboard.php';
    elseif ($_SESSION['role'] === 'SECRETAIRE') $my_space_link = 'secretaire_dashboard.php';
    else $my_space_link = 'patient_dashboard.php';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        /* NOUVEAU FOND : Image d'hôpital avec filtre de verre teinté en vert */
        .hospital-bg {
            position: fixed;
            top: 0; 
            left: 0; 
            width: 100vw; 
            height: 100vh;
            /* Tu peux remplacer cette URL par une image locale, ex: url('../assets/img/hopital.jpg') */
            background: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop') center/cover no-repeat;
            z-index: -2;
        }

        .hospital-glass-overlay {
            position: fixed;
            top: 0; 
            left: 0; 
            width: 100vw; 
            height: 100vh;
            /* Dégradé de blanc translucide vers le vert Sahtek (fresh-mint) */
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(45, 212, 191, 0.45) 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="hospital-bg"></div>
    <div class="hospital-glass-overlay"></div>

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
                <?php if (isset($_SESSION['id'])): ?>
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
    
    <div style="margin-top: 100px;"></div>

    <div class="container pb-5">
        
        <div class="mb-5 text-center animate-slide-up">
            <div class="mx-auto mb-4 shadow-sm" style="width:90px;height:90px;border-radius:25px;background:white;color:var(--primary-blue);display:flex;align-items:center;justify-content:center;font-size:3rem;border:2px solid rgba(11, 59, 95, 0.1);">
                <i class="bi bi-heart-pulse"></i>
            </div>
            <h1 class="fw-bold brand-text" style="font-size: 3rem;">Bienvenue sur Sahtek</h1>
            <p class="text-muted fs-5 mb-5">La plateforme de gestion médicale nouvelle génération.</p>

            <div class="row justify-content-center g-4">
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;"><?= $stats['total'] ?></h2>
                        <p class="text-muted mb-0 fw-medium">Utilisateurs Inscrits</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="fw-bold mb-0" style="color: var(--fresh-mint); font-size: 2.5rem;"><?= $stats['medecins'] ?></h2>
                        <p class="text-muted mb-0 fw-medium">Médecins Spécialistes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="fw-bold mb-0" style="color: var(--warm-accent); font-size: 2.5rem;"><?= $stats['patients'] ?></h2>
                        <p class="text-muted mb-0 fw-medium">Patients Suivis</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="text-muted opacity-25 my-5">

        <div class="mb-5 text-center animate-slide-up" style="animation-delay: 0.1s;">
            <h2 class="fw-bold brand-text" style="font-size: 2.2rem;">Actualités du Réseau Santé</h2>
            <p class="text-muted fs-5">Restez informé des alertes et de la disponibilité des équipements hospitaliers.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if (empty($alertes)): ?>
                    <div class="glass-card p-5 text-center animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="icon-circle mb-3 mx-auto" style="width: 80px; height: 80px; border-radius: 20px; background: rgba(11, 59, 95, 0.05); color: var(--deep-medical); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <h4 class="fw-bold brand-text">Aucune actualité récente</h4>
                        <p class="text-muted">Tout fonctionne normalement dans le réseau hospitalier.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($alertes as $index => $alerte): ?>
                        <?php 
                            $bg_color = "rgba(45, 212, 191, 0.1)";
                            $border_color = "var(--fresh-mint)";
                            $icon = "bi-info-circle-fill text-primary";
                            
                            if ($alerte['type_alerte'] === 'URGENCE' || $alerte['type_alerte'] === 'PANNE_EQUIPEMENT') {
                                $bg_color = "rgba(220, 53, 69, 0.08)";
                                $border_color = "#dc3545";
                                $icon = "bi-exclamation-triangle-fill text-danger";
                            } elseif ($alerte['type_alerte'] === 'INFO') {
                                $bg_color = "rgba(255, 179, 71, 0.1)";
                                $border_color = "var(--warm-accent)";
                                $icon = "bi-broadcast text-warning";
                            }
                            
                            $delay = 0.2 + ($index * 0.1); 
                        ?>
                        <div class="glass-card p-4 mb-4 animate-slide-up" style="border-left: 5px solid <?= $border_color ?>; animation-delay: <?= $delay ?>s;">
                            <div class="d-flex gap-3">
                                <div class="mt-1"><i class="bi <?= $icon ?> fs-3"></i></div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="fw-bold brand-text mb-0"><?= htmlspecialchars($alerte['titre'] ?? 'Alerte Hospitalière') ?></h5>
                                        <span class="badge bg-light text-muted border"><?= date('d/m/Y à H:i', strtotime($alerte['date_creation'])) ?></span>
                                    </div>
                                    <p class="text-muted mb-0" style="line-height: 1.6; font-size: 1.05rem;">
                                        <?= nl2br(htmlspecialchars($alerte['message'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="sahtek-transition.js"></script>
</body>
</html>