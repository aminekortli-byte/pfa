<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'medecin') {
    header('Location: login.php');
    exit();
}

include("../config/database.php");
include("../model/Disponibilite.php");
include("../model/Medecin.php");

$medecin_id = $_SESSION['user_id'];
$info = Medecin::getInfos($cnx, $medecin_id);
$message = '';

// Ajout d'un horaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_horaire'])) {
    $jour = $_POST['jour'];
    $deb = $_POST['heure_debut'];
    $fin = $_POST['heure_fin'];
    if ($deb < $fin) {
        if (!Disponibilite::existe($cnx, $medecin_id, $jour, $deb, $fin)) {
            $dispo = new Disponibilite($medecin_id, $jour, $deb, $fin);
            if ($dispo->save($cnx)) {
                $message = "✅ Horaire ajouté avec succès.";
            } else {
                $message = "❌ Erreur lors de l'ajout.";
            }
        } else {
            $message = "⚠️ Cet horaire existe déjà.";
        }
    } else {
        $message = "⏰ L'heure de début doit être avant l'heure de fin.";
    }
}

// Suppression d'un horaire
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if (Disponibilite::delete($cnx, $delete_id, $medecin_id)) {
        $message = "🗑️ Horaire supprimé.";
        header("Location: doctor_dashboard.php");
        exit();
    } else {
        $message = "❌ Erreur lors de la suppression.";
    }
}

// Acceptation d'un rendez-vous
if (isset($_GET['accept_rdv'])) {
    $rdv_id = $_GET['accept_rdv'];
    if (Medecin::accepterRendezVous($cnx, $rdv_id, $medecin_id)) {
        $message = "✅ Rendez-vous accepté.";
    } else {
        $message = "❌ Erreur lors de l'acceptation.";
    }
    header("Location: doctor_dashboard.php");
    exit();
}

// Refus d'un rendez-vous
if (isset($_GET['reject_rdv'])) {
    $rdv_id = $_GET['reject_rdv'];
    if (Medecin::refuserRendezVous($cnx, $rdv_id, $medecin_id)) {
        $message = "❌ Rendez-vous refusé.";
    } else {
        $message = "❌ Erreur lors du refus.";
    }
    header("Location: doctor_dashboard.php");
    exit();
}

$horaires = Disponibilite::getByMedecin($cnx, $medecin_id);
$prochains_rdv = Medecin::getProchainsRendezVous($cnx, $medecin_id);
$stats = Medecin::getStats($cnx, $medecin_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <link rel="stylesheet" href="doctor_dashboard.css">
</head>
<body>
    <!-- Background Blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Sidebar -->
    <nav class="sidebar glass-panel">
        <a href="index.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>
        
        <div class="sidebar-profile">
            <div class="profile-circle" style="background: linear-gradient(135deg, var(--deep-medical), #2a5a82); color:white;">
                <?= strtoupper(substr($info['prenom'] ?? 'D', 0, 1) . substr($info['nom'] ?? 'R', 0, 1)) ?>
            </div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;">Dr. <?= htmlspecialchars($info['prenom'] . ' ' . $info['nom']) ?></h6>
                <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($info['specialite_nom'] ?? 'Médecin') ?></small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="doctor_dashboard.php"><i class="bi bi-grid-1x2"></i> Overview</a>
            <a class="nav-link" href="#"><i class="bi bi-people"></i> My Patients</a>
            <a class="nav-link" href="#"><i class="bi bi-calendar-check"></i> Consultation Schedule</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="logout.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </nav>

    <!-- Sticky Header -->
    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Doctor Overview</h4>
        <div class="d-flex align-items-center gap-4">
            <div class="dropdown">
                <button class="btn btn-outline-primary rounded-pill dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-width:2px; font-weight:600; padding:8px 20px;">
                    <i class="bi bi-circle-fill text-success" style="font-size: 0.5rem;" id="statusIcon"></i>
                    <span id="availabilityStatus">Available Today</span>
                </button>
                <ul class="dropdown-menu glass-panel border-0 shadow-sm mt-2 rounded-4">
                    <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="document.getElementById('availabilityStatus').innerText='Available Today'; document.getElementById('statusIcon').className='bi bi-circle-fill text-success'"><i class="bi bi-circle-fill text-success me-2" style="font-size: 0.5rem;"></i> Available</a></li>
                    <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="document.getElementById('availabilityStatus').innerText='Busy'; document.getElementById('statusIcon').className='bi bi-circle-fill text-warning'"><i class="bi bi-circle-fill text-warning me-2" style="font-size: 0.5rem;"></i> Busy</a></li>
                    <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="document.getElementById('availabilityStatus').innerText='Unavailable'; document.getElementById('statusIcon').className='bi bi-circle-fill text-danger'"><i class="bi bi-circle-fill text-danger me-2" style="font-size: 0.5rem;"></i> Unavailable</a></li>
                </ul>
            </div>
            
            <a class="btn btn-light rounded-circle position-relative shadow-sm" href="notifications.php" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.8);">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: var(--warm-accent); border: 2px solid white;"></span>
            </a>
        </div>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Welcome back, Dr. <?= htmlspecialchars($info['prenom']) ?></h2>
            <p class="text-muted fs-5">Here is what's happening at your clinic today.</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="icon-circle" style="width: 80px; height: 80px; border-radius: 24px; background: rgba(45,212,191,0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;"><?= $stats['total_patients'] ?? 0 ?></h2>
                        <p class="text-muted mb-0 fw-medium fs-5">Total Patients</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="icon-circle" style="width: 80px; height: 80px; border-radius: 24px; background: rgba(255, 179, 71, 0.15); color: var(--warm-accent); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;"><?= $stats['aujourdhui'] ?? 0 ?></h2>
                        <p class="text-muted mb-0 fw-medium fs-5">Appointments Today</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 animate-slide-up" style="animation-delay: 0.3s;">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold brand-text mb-0">Consultation Schedule</h5>
                    </div>
                    <div class="table-responsive">
                        <?php if (count($prochains_rdv) > 0): ?>
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    <?php foreach ($prochains_rdv as $rdv): ?>
                                        <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                            <td class="pb-3 text-muted fw-bold" style="width: 100px;"><?= date('H:i', strtotime($rdv['heure_rendezvous'])) ?> </td>
                                            <td class="pb-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; background: rgba(11, 59, 95, 0.1) !important;">
                                                        <?= strtoupper(substr($rdv['patient_prenom'], 0, 1) . substr($rdv['patient_nom'], 0, 1)) ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 fw-bold brand-text"><?= htmlspecialchars($rdv['patient_prenom'] . ' ' . $rdv['patient_nom']) ?></h6>
                                                        <?php if ($rdv['statut'] == 'en_attente'): ?>
                                                            <span class="badge" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">Pending</span>
                                                        <?php elseif ($rdv['statut'] == 'confirme'): ?>
                                                            <span class="badge" style="background: rgba(45, 212, 191, 0.15); color: var(--fresh-mint);">Confirmed</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary"><?= $rdv['statut'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="pb-3 text-end">
                                                <?php if ($rdv['statut'] == 'en_attente'): ?>
                                                    <div class="d-flex gap-2 justify-content-end">
                                                        <a href="?accept_rdv=<?= $rdv['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3" onclick="return confirm('Accepter ce rendez-vous ?')">Accept</a>
                                                        <a href="?reject_rdv=<?= $rdv['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Refuser ce rendez-vous ?')">Reject</a>
                                                    </div>
                                                <?php elseif ($rdv['statut'] == 'confirme'): ?>
                                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>Accepted</button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted text-center py-4">Aucun rendez-vous prévu pour le moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 animate-slide-up" style="animation-delay: 0.4s;">
                <div class="glass-card p-4 h-100 text-center d-flex flex-column justify-content-center">
                    <div class="icon-circle mb-4 mx-auto" style="width: 70px; height: 70px; border-radius: 20px; background: rgba(11, 59, 95, 0.05); color: var(--deep-medical); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5 class="fw-bold brand-text mb-3">Time Settings</h5>
                    <!-- Formulaire d'ajout d'horaire -->
                    <form method="post" class="small-form mb-3">
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <select name="jour" class="form-select form-select-sm" required>
                                    <option>Lundi</option><option>Mardi</option><option>Mercredi</option>
                                    <option>Jeudi</option><option>Vendredi</option><option>Samedi</option><option>Dimanche</option>
                                </select>
                            </div>
                            <div class="col-3"><input type="time" name="heure_debut" class="form-control form-control-sm" required></div>
                            <div class="col-3"><input type="time" name="heure_fin" class="form-control form-control-sm" required></div>
                            <div class="col-1"><button type="submit" name="add_horaire" class="btn btn-primary btn-sm w-100">+</button></div>
                        </div>
                    </form>
                    <!-- Liste des horaires existants -->
                    <div class="hours-list text-start">
                        <?php if (count($horaires) > 0): ?>
                            <?php foreach ($horaires as $h): ?>
                                <div class="hour-item">
                                    <div><strong><?= $h['jour_semaine'] ?></strong><br><small><?= substr($h['heure_debut'],0,5) ?> – <?= substr($h['heure_fin'],0,5) ?></small></div>
                                    <a href="?delete_id=<?= $h['id'] ?>" class="delete-hour" onclick="return confirm('Supprimer cet horaire ?')"><i class="bi bi-trash3"></i></a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center small">Aucun horaire défini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Custom Success Modal (conservé pour compatibilité) -->
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon"><i class="bi bi-check-lg"></i></div>
            <h4 class="fw-bold brand-text mb-3">Action Completed!</h4>
            <p class="text-muted mb-4">Patient record has been updated successfully.</p>
            <button class="btn btn-primary px-5 rounded-pill" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showModal() {
            document.getElementById('successModal').classList.add('show');
        }
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
        // Auto-hide alert after 4 seconds
        setTimeout(() => {
            let a = document.querySelector('.alert-custom');
            if (a) a.style.display = 'none';
        }, 4000);
    </script>
</body>
</html>