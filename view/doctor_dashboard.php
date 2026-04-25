<?php
// view/doctor_dashboard.php
session_start();
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../controller/traitement.php";

// Guard : MEDECIN seulement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MEDECIN') {
    header('Location: login.php');
    exit();
}

$medecinNom = $_SESSION['nom'] ?? 'Médecin';
$specialite = $_SESSION['specialite'] ?? 'Spécialiste';
$initials   = strtoupper(substr($medecinNom, 0, 2));

// Rendez-vous du médecin
$rdvList = getRdvMedecin($cnx, $_SESSION['user_id']);

// Compter rdv du jour
$aujourd_hui = date('Y-m-d');
$rdvAujourdhui = array_filter($rdvList, fn($r) => $r['date'] === $aujourd_hui);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Médecin | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
</head>
<body>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- SIDEBAR -->
    <nav class="sidebar glass-panel">
        <a href="doctor_dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>

        <div class="sidebar-profile">
            <div class="profile-circle" style="background:linear-gradient(135deg,var(--deep-medical),#2a5a82);color:white;">
                <?= $initials ?>
            </div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size:.9rem;"><?= htmlspecialchars($medecinNom) ?></h6>
                <small class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($specialite) ?></small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="doctor_dashboard.php"><i class="bi bi-grid-1x2"></i> Vue d'ensemble</a>
            <a class="nav-link" href="notifications.php"><i class="bi bi-bell"></i> Notifications</a>
        </div>

        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link" href="Logout.php" style="color:#ff6b6b !important;">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Dashboard Médecin</h4>
        <a href="notifications.php" class="btn btn-light rounded-circle position-relative shadow-sm"
           style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.8);">
            <i class="bi bi-bell fs-5 text-secondary"></i>
        </a>
    </header>

    <div class="main-content">

        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Bonjour, <?= htmlspecialchars($medecinNom) ?> 👋</h2>
            <p class="text-muted fs-5">Voici vos rendez-vous et l'activité de votre cabinet.</p>
        </div>

        <!-- STATS -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay:.1s;">
                    <div style="width:80px;height:80px;border-radius:24px;background:rgba(45,212,191,0.15);color:var(--fresh-mint);display:flex;align-items:center;justify-content:center;font-size:2rem;flex-shrink:0;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size:2.5rem;"><?= count($rdvList) ?></h2>
                        <p class="text-muted mb-0 fw-medium fs-5">Total Rendez-vous</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay:.2s;">
                    <div style="width:80px;height:80px;border-radius:24px;background:rgba(255,179,71,0.15);color:var(--warm-accent);display:flex;align-items:center;justify-content:center;font-size:2rem;flex-shrink:0;">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size:2.5rem;"><?= count($rdvAujourdhui) ?></h2>
                        <p class="text-muted mb-0 fw-medium fs-5">Aujourd'hui</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- LISTE RDV -->
        <div class="glass-card p-4 animate-slide-up" style="animation-delay:.3s;">
            <h5 class="fw-bold brand-text mb-4">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Mes Rendez-vous
            </h5>

            <?php if (empty($rdvList)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                    Aucun rendez-vous pour le moment.
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead style="border-bottom:2px solid rgba(11,59,95,0.05);">
                        <tr>
                            <th class="text-muted fw-bold pb-3">Patient</th>
                            <th class="text-muted fw-bold pb-3">Date</th>
                            <th class="text-muted fw-bold pb-3">Heure</th>
                            <th class="text-muted fw-bold pb-3">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rdvList as $rdv): ?>
                        <?php
                            $badgeClass = match($rdv['statut']) {
                                'VALIDE'    => 'bg-success',
                                'ANNULE'    => 'bg-danger',
                                'TERMINE'   => 'bg-secondary',
                                default     => 'bg-warning text-dark'
                            };
                        ?>
                        <tr style="border-bottom:1px solid rgba(11,59,95,0.05);">
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:38px;height:38px;min-width:38px;background:#6c757d;">
                                        <?= strtoupper(substr($rdv['nom_patient'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <span class="fw-bold brand-text"><?= htmlspecialchars($rdv['nom_patient']) ?></span>
                                        <?php if ($rdv['telephone']): ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($rdv['telephone']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted py-3"><?= date('d/m/Y', strtotime($rdv['date'])) ?></td>
                            <td class="text-muted py-3"><?= substr($rdv['heure_debut'], 0, 5) ?> – <?= substr($rdv['heure_fin'], 0, 5) ?></td>
                            <td class="py-3">
                                <span class="badge rounded-pill px-3 py-2 <?= $badgeClass ?>">
                                    <?= $rdv['statut'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
