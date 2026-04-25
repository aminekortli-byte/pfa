<?php
session_start();
require_once '../config/database.php';

// Guard: Only allow PATIENTS to see this page
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'PATIENT') {
    header('Location: login.php');
    exit();
}

$patient_id = $_SESSION['id'];
$patientNom = $_SESSION['nom'] ?? 'Patient';

// Calculate Initials for the Avatar
$name_parts = explode(' ', $patientNom);
$initials = '';
if (count($name_parts) >= 2) {
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[1], 0, 1));
} else {
    $initials = strtoupper(substr($patientNom, 0, 2));
}

// Check for unread notifications to display the red dot
$stmt_notif = $db->prepare("SELECT COUNT(*) FROM notifications WHERE utilisateur_id = :uid AND lu = 0");
$stmt_notif->execute([':uid' => $patient_id]);
$unread_count = $stmt_notif->fetchColumn();

// Fetch Upcoming Appointments (Limit to 5)
$stmt_rdv = $db->prepare("
    SELECT r.date, r.heure_debut, r.statut, u.nom as medecin_nom, u.specialite 
    FROM rendez_vous r 
    JOIN utilisateurs u ON r.medecin_id = u.id 
    WHERE r.patient_id = :pid AND r.date >= CURDATE()
    ORDER BY r.date ASC, r.heure_debut ASC 
    LIMIT 5
");
$stmt_rdv->execute([':pid' => $patient_id]);
$upcoming_rdvs = $stmt_rdv->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | Sahtek</title>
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

    <nav class="sidebar glass-panel">
        <a href="patient_dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>
        
        <div class="sidebar-profile">
            <div class="profile-circle" style="background: linear-gradient(135deg, var(--fresh-mint), var(--primary-blue)); color: white;">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;"><?= htmlspecialchars($patientNom) ?></h6>
                <small class="text-muted" style="font-size: 0.75rem;">Patient</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="patient_dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link" href="search_doctors.php"><i class="bi bi-search"></i> Find Doctor</a>
            <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event"></i> Appointments</a>
            <a class="nav-link" href="user_profile.php"><i class="bi bi-person"></i> My Profile</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="logout.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </nav>

    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Patient Dashboard</h4>
        <div class="d-flex align-items-center gap-3">
            <a class="btn btn-light rounded-circle position-relative shadow-sm" href="notifications.php" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.8);">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                <?php if ($unread_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: var(--warm-accent); border: 2px solid white;"></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Hello, <?= htmlspecialchars(explode(' ', $patientNom)[0]) ?>! 👋</h2>
            <p class="text-muted fs-5">How are you feeling today? Let's take care of your health.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(45,212,191,0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Search Doctors</h5>
                    <p class="text-muted small mb-4">Find the best specialist near you and book an appointment instantly.</p>
                    <a href="search_doctors.php" class="btn btn-outline-primary mt-auto rounded-pill w-100">Find a Doctor</a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(11, 59, 95, 0.1); color: var(--deep-medical); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold brand-text">My Appointments</h5>
                    <p class="text-muted small mb-4">View your upcoming visits, manage schedules, and check medical history.</p>
                    <a href="rendezvous.php" class="btn btn-primary mt-auto rounded-pill w-100">Manage Appointments</a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(255, 179, 71, 0.15); color: var(--warm-accent); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="fw-bold brand-text">My Profile</h5>
                    <p class="text-muted small mb-4">Update your personal information and securely manage your account details.</p>
                    <a href="user_profile.php" class="btn btn-outline-primary w-100 rounded-pill">Update Profile</a>
                </div>
            </div>
        </div>
        
        <div class="mt-5 glass-card p-4 animate-slide-up" style="animation-delay: 0.4s;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold brand-text mb-0">Upcoming Consultations</h5>
                <a href="rendezvous.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <?php if (empty($upcoming_rdvs)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">You have no upcoming consultations scheduled.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($upcoming_rdvs as $rdv): ?>
                                <?php
                                    // Calculate status colors
                                    $statut = strtoupper($rdv['statut']);
                                    if ($statut === 'EN_ATTENTE') {
                                        $badgeClass = 'bg-warning text-dark';
                                        $badgeText = 'Pending';
                                    } elseif ($statut === 'VALIDE' || $statut === 'CONFIRME') {
                                        $badgeClass = 'bg-success text-white';
                                        $badgeText = 'Confirmed';
                                    } elseif ($statut === 'REFUSE' || $statut === 'ANNULE') {
                                        $badgeClass = 'bg-danger text-white';
                                        $badgeText = 'Cancelled';
                                    } else {
                                        $badgeClass = 'bg-secondary text-white';
                                        $badgeText = $statut;
                                    }
                                    
                                    // Generate initials for doctor avatar
                                    $doc_initials = strtoupper(substr($rdv['medecin_nom'], 0, 2));
                                ?>
                                <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                    <td class="pt-3 pb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; color: var(--deep-medical); background: rgba(11, 59, 95, 0.08) !important;">
                                                <?= htmlspecialchars($doc_initials) ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Dr. <?= htmlspecialchars($rdv['medecin_nom']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($rdv['specialite'] ?? 'Médecin') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pt-3 pb-3">
                                        <span class="badge" style="background: rgba(11, 59, 95, 0.08); color: var(--deep-medical); padding: 8px 12px; border-radius: 10px;">
                                            <i class="bi bi-calendar3 me-1"></i> <?= date('M d, Y', strtotime($rdv['date'])) ?>, <?= date('H:i', strtotime($rdv['heure_debut'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pt-3 pb-3">
                                        <span class="badge rounded-pill px-3 py-2 fw-normal <?= $badgeClass ?>"><?= $badgeText ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>