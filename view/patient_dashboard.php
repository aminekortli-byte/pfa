<?php
// view/patient_dashboard.php
session_start();
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../controller/traitement.php";

// Guard : PATIENT seulement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'PATIENT') {
    header('Location: login.php');
    exit();
}

$patientNom = $_SESSION['nom'] ?? 'Patient';
$initials   = strtoupper(substr($patientNom, 0, 2));
$prenom     = explode(' ', $patientNom)[0];

// Rendez-vous du patient
$rdvList = getRdvPatient($cnx, $_SESSION['user_id']);
$rdvAVenir = array_filter($rdvList, fn($r) => in_array($r['statut'], ['EN_ATTENTE','VALIDE']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Patient | Sahtek</title>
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
        <a href="patient_dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>

        <div class="sidebar-profile">
            <div class="profile-circle"><?= $initials ?></div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size:.9rem;"><?= htmlspecialchars($patientNom) ?></h6>
                <small class="text-muted" style="font-size:.75rem;">Patient</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="patient_dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link" href="search_doctors.php"><i class="bi bi-search"></i> Trouver un Médecin</a>
            <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event"></i> Mes Rendez-vous</a>
            <a class="nav-link" href="chatbot.php"><i class="bi bi-robot"></i> Assistant IA</a>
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
        <h4 class="mb-0 fw-bold brand-text">Dashboard Patient</h4>
        <a href="notifications.php" class="btn btn-light rounded-circle position-relative shadow-sm"
           style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.8);">
            <i class="bi bi-bell fs-5 text-secondary"></i>
        </a>
    </header>

    <div class="main-content">

        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Bonjour, <?= htmlspecialchars($prenom) ?> ! 👋</h2>
            <p class="text-muted fs-5">Comment vous sentez-vous aujourd'hui ?</p>
        </div>

        <!-- CARDS ACTIONS -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay:.1s;">
                    <div class="mb-3 mx-auto" style="width:64px;height:64px;border-radius:20px;background:rgba(45,212,191,0.15);color:var(--fresh-mint);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Trouver un Médecin</h5>
                    <p class="text-muted small mb-4">Cherchez un spécialiste et prenez rendez-vous facilement.</p>
                    <a href="search_doctors.php" class="btn btn-outline-primary rounded-pill w-100">Chercher</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay:.2s;">
                    <div class="mb-3 mx-auto" style="width:64px;height:64px;border-radius:20px;background:rgba(11,59,95,0.1);color:var(--deep-medical);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Mes Rendez-vous</h5>
                    <p class="text-muted small mb-4">Consultez et gérez vos rendez-vous médicaux.</p>
                    <a href="rendezvous.php" class="btn btn-primary rounded-pill w-100">Voir</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay:.3s;">
                    <div class="mb-3 mx-auto" style="width:64px;height:64px;border-radius:20px;background:rgba(255,179,71,0.15);color:var(--warm-accent);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Assistant IA</h5>
                    <p class="text-muted small mb-4">Posez vos questions santé à notre assistant virtuel.</p>
                    <a href="chatbot.php" class="btn rounded-pill w-100"
                       style="background:var(--warm-accent);border-color:var(--warm-accent);color:white;">
                        Démarrer
                    </a>
                </div>
            </div>
        </div>

        <!-- PROCHAINS RDV -->
        <div class="glass-card p-4 animate-slide-up" style="animation-delay:.4s;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold brand-text mb-0">
                    <i class="bi bi-calendar3 me-2 text-primary"></i>Prochains Rendez-vous
                </h5>
                <a href="rendezvous.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">Voir tout</a>
            </div>

            <?php if (empty($rdvAVenir)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                    Aucun rendez-vous à venir.
                    <br>
                    <a href="search_doctors.php" class="btn btn-primary rounded-pill mt-3 px-4">
                        Prendre un rendez-vous
                    </a>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                    <?php foreach (array_slice($rdvAVenir, 0, 3) as $rdv): ?>
                        <?php
                            $badgeStyle = $rdv['statut'] === 'VALIDE'
                                ? 'background:rgba(45,212,191,0.15);color:#1bb3a0;'
                                : 'background:rgba(255,179,71,0.15);color:var(--warm-accent);';
                        ?>
                        <tr style="border-bottom:1px solid rgba(11,59,95,0.05);">
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width:42px;height:42px;min-width:42px;background:var(--deep-medical);">
                                        <?= strtoupper(substr($rdv['nom_medecin'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold brand-text"><?= htmlspecialchars($rdv['nom_medecin']) ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($rdv['specialite'] ?? '') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="badge px-3 py-2" style="border-radius:10px;<?= $badgeStyle ?>">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= date('d/m/Y', strtotime($rdv['date'])) ?> à <?= substr($rdv['heure_debut'], 0, 5) ?>
                                </span>
                            </td>
                            <td class="text-end py-3">
                                <span class="badge rounded-pill px-3 py-2 <?= $rdv['statut'] === 'VALIDE' ? 'bg-success' : 'bg-warning text-dark' ?>">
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
