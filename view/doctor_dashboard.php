<?php
session_start();

// EMPÊCHER LA MISE EN CACHE DU NAVIGATEUR
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MEDECIN') {
    header('Location: login.php');
    exit();
}

include("../config/database.php");
$cnx = $db; 
include("../model/Disponibilite.php");

$medecin_id = $_SESSION['id'];
$message = '';

$stmt_info = $cnx->prepare("SELECT nom, specialite FROM utilisateurs WHERE id = :id");
$stmt_info->execute([':id' => $medecin_id]);
$info = $stmt_info->fetch(PDO::FETCH_ASSOC);

// Ajout d'un horaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_horaire'])) {
    $date = $_POST['date']; 
    $deb = $_POST['heure_debut'];
    $fin = $_POST['heure_fin'];
    
    if ($deb < $fin) {
        if (!Disponibilite::existe($cnx, $medecin_id, $date, $deb, $fin)) {
            $max_rdv = (strtotime($fin) - strtotime($deb)) / 1800; 
            $dispo = new Disponibilite($medecin_id, $date, $deb, $fin, $max_rdv);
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

// Fetch Données
$horaires = Disponibilite::getByMedecin($cnx, $medecin_id);

// Fetch Rendez-vous (Affichage en LECTURE SEULE)
$stmt_rdv = $cnx->prepare("SELECT r.id, r.date, r.heure_debut, r.statut, u.nom as patient_nom 
                           FROM rendez_vous r 
                           JOIN utilisateurs u ON r.patient_id = u.id 
                           WHERE r.medecin_id = :mid 
                           ORDER BY r.date ASC, r.heure_debut ASC");
$stmt_rdv->execute([':mid' => $medecin_id]);
$prochains_rdv = $stmt_rdv->fetchAll(PDO::FETCH_ASSOC);

$stmt_tp = $cnx->prepare("SELECT COUNT(DISTINCT patient_id) FROM rendez_vous WHERE medecin_id = :mid");
$stmt_tp->execute([':mid' => $medecin_id]);
$stats['total_patients'] = $stmt_tp->fetchColumn();

$stmt_td = $cnx->prepare("SELECT COUNT(*) FROM rendez_vous WHERE medecin_id = :mid AND date = CURDATE() AND statut = 'VALIDE'");
$stmt_td->execute([':mid' => $medecin_id]);
$stats['aujourdhui'] = $stmt_td->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Médecin | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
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

    <?php if ($message): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show shadow-sm" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <nav class="sidebar glass-panel">
        <a href="doctor_dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>
        
        <div class="sidebar-profile">
            <div class="profile-circle" style="background: linear-gradient(135deg, var(--deep-medical), #2a5a82); color:white;">
                <?= strtoupper(substr($info['nom'] ?? 'DR', 0, 2)) ?>
            </div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;"> <?= htmlspecialchars($info['nom'] ?? 'Docteur') ?></h6>
                <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($info['specialite'] ?? 'Médecin') ?></small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="doctor_dashboard.php"><i class="bi bi-grid-1x2"></i> Aperçu</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="logout.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
        </div>
    </nav>

    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Planning Clinique</h4>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Bienvenue, Dr. <?= htmlspecialchars(explode(' ', $info['nom'] ?? '')[0] ?? 'Docteur') ?></h2>
            <p class="text-muted fs-5">Voici votre planning et vos patients confirmés pour aujourd'hui.</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="icon-circle" style="width: 80px; height: 80px; border-radius: 24px; background: rgba(45,212,191,0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;"><?= $stats['total_patients'] ?? 0 ?></h2>
                        <p class="text-muted mb-0 fw-medium fs-5">Patients Uniques</p>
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
                        <p class="text-muted mb-0 fw-medium fs-5">Rendez-vous Aujourd'hui</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 animate-slide-up" style="animation-delay: 0.3s;">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold brand-text mb-0">File d'attente des patients</h5>
                        <span class="badge bg-light text-muted border">Géré par le secrétariat</span>
                    </div>
                    <div class="table-responsive">
                        <?php if (count($prochains_rdv) > 0): ?>
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    <?php foreach ($prochains_rdv as $rdv): ?>
                                        <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                            <td class="pb-3 text-muted fw-bold" style="width: 150px;">
                                                <?= htmlspecialchars($rdv['date']) ?><br>
                                                <?= date('H:i', strtotime($rdv['heure_debut'] ?? '00:00')) ?> 
                                            </td>
                                            <td class="pb-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; background: rgba(11, 59, 95, 0.1) !important;">
                                                        <?= strtoupper(substr($rdv['patient_nom'] ?? 'PA', 0, 2)) ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 fw-bold brand-text"><?= htmlspecialchars($rdv['patient_nom'] ?? 'Patient') ?></h6>
                                                        <small class="text-muted">ID: #<?= $rdv['id'] ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="pb-3 text-end">
                                                <?php if (strtoupper($rdv['statut']) == 'EN_ATTENTE'): ?>
                                                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">En attente de validation</span>
                                                <?php elseif (strtoupper($rdv['statut']) == 'VALIDE' || strtoupper($rdv['statut']) == 'CONFIRME'): ?>
                                                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(45, 212, 191, 0.15); color: var(--fresh-mint);"><i class="bi bi-check-circle-fill me-1"></i> Confirmé</span>
                                                <?php elseif (strtoupper($rdv['statut']) == 'REFUSE' || strtoupper($rdv['statut']) == 'ANNULE'): ?>
                                                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(220, 53, 69, 0.15); color: #dc3545;">Annulé</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= htmlspecialchars($rdv['statut']) ?></span>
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
                    <h5 class="fw-bold brand-text mb-3">Mes Disponibilités</h5>
                    <form method="post" class="small-form mb-3">
                        <div class="row g-2 mb-2">
                            <div class="col-12 mb-2">
                                <input type="date" name="date" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-5"><input type="time" name="heure_debut" class="form-control form-control-sm" required></div>
                            <div class="col-5"><input type="time" name="heure_fin" class="form-control form-control-sm" required></div>
                            <div class="col-2"><button type="submit" name="add_horaire" class="btn btn-primary btn-sm w-100"><i class="bi bi-plus"></i></button></div>
                        </div>
                    </form>
                    <div class="hours-list text-start mt-3">
                        <?php if (count($horaires) > 0): ?>
                            <?php foreach ($horaires as $h): ?>
                                <div class="hour-item d-flex justify-content-between align-items-center mb-2 p-2 border rounded" style="background: rgba(255,255,255,0.5);">
                                    <div>
                                        <strong class="text-primary"><?= date('d/m/Y', strtotime($h['date'])) ?></strong><br>
                                        <small class="text-muted"><?= substr($h['heure_debut'],0,5) ?> – <?= substr($h['heure_fin'],0,5) ?></small>
                                    </div>
                                    <a href="?delete_id=<?= $h['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet horaire ?')"><i class="bi bi-trash3"></i></a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            let a = document.querySelector('.alert-custom');
            if (a) {
                a.classList.remove('show');
                setTimeout(() => a.remove(), 150);
            }
        }, 4000);
    </script>
    <script src="sahtek-transition.js"></script>
</body>
</html>