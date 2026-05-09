<?php
session_start();

// EMPÊCHER LA MISE EN CACHE (Correction BFCache)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../config/database.php';
require_once '../model/Disponibilite.php';
require_once '../model/RendezVous.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'PATIENT') {
    header("Location: login.php");
    exit();
}

$success_msg = null;
$error_msg = null;
$available_slots = [];
$selected_doctorId = null;
$selected_date = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $doctorId = $_POST['doctorSelect'] ?? null;
    $date = $_POST['dateSelect'] ?? null;
    
    $selected_doctorId = $doctorId;
    $selected_date = $date;

    if ($action === 'check_availability') {
        if ($doctorId && $date) {
            $horaires = Disponibilite::getByMedecin($db, $doctorId);
            foreach ($horaires as $h) {
                if ($h['date'] === $date) {
                    $start = strtotime($date . ' ' . $h['heure_debut']);
                    $end = strtotime($date . ' ' . $h['heure_fin']);
                    
                    while ($start < $end) {
                        $time = date('H:i:s', $start);
                        if (RendezVous::estHeureDisponible($db, $doctorId, $date, $time)) {
                            $available_slots[] = date('H:i', $start);
                        }
                        $start += 30 * 60;
                    }
                }
            }
        }
    } elseif ($action === 'confirm_booking') {
        $time = $_POST['heureSelect'] ?? null;
        if ($doctorId && $date && $time) {
            
            // SÉCURITÉ : Double vérification de la disponibilité avant l'insertion !
            $sql_time = date('H:i:s', strtotime($time));
            if (!RendezVous::estHeureDisponible($db, $doctorId, $date, $sql_time)) {
                $error_msg = "Désolé, ce créneau a déjà été réservé.";
            } else {
                $time_fin = date('H:i:s', strtotime($time) + 30 * 60);
                $stmt = $db->prepare("INSERT INTO rendez_vous (patient_id, medecin_id, date, heure_debut, heure_fin, statut) VALUES (:pid, :mid, :date, :heure_debut, :heure_fin, 'EN_ATTENTE')");
                $pid = $_SESSION['user_id'] ?? $_SESSION['id'] ?? 1;
                
                if ($stmt->execute([
                    ':pid' => $pid,
                    ':mid' => $doctorId,
                    ':date' => $date,
                    ':heure_debut' => $sql_time,
                    ':heure_fin' => $time_fin
                ])) {
                    $success_msg = "Votre demande de rendez-vous a été envoyée.";
                    $selected_doctorId = null;
                    $selected_date = null;
                    $available_slots = [];
                }
            }
        }
    } elseif ($action === 'cancel_booking') {
        // LOGIQUE D'ANNULATION
        $rdv_id = $_POST['rdv_id'] ?? null;
        $pid = $_SESSION['user_id'] ?? $_SESSION['id'] ?? 1;
        
        if ($rdv_id) {
            $stmt = $db->prepare("UPDATE rendez_vous SET statut = 'ANNULE' WHERE id = :id AND patient_id = :pid");
            if ($stmt->execute([':id' => $rdv_id, ':pid' => $pid])) {
                $success_msg = "Rendez-vous annulé avec succès.";
            }
        }
    }
}

// Récupérer tous les médecins
$stmt = $db->prepare("SELECT id, nom, specialite FROM utilisateurs WHERE role = 'MEDECIN'");
$stmt->execute();
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les rendez-vous existants
$pid = $_SESSION['user_id'] ?? $_SESSION['id'] ?? 1;
$stmt_apt = $db->prepare("SELECT r.id as rdv_id, r.date as date, r.heure_debut as time, r.statut, u.nom as nom_medecin 
                          FROM rendez_vous r 
                          JOIN utilisateurs u ON r.medecin_id = u.id 
                          WHERE r.patient_id = :pid 
                          ORDER BY r.date DESC, r.heure_debut DESC");
$stmt_apt->execute([':pid' => $pid]);
$myAppointments = $stmt_apt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rendez-vous | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <nav class="navbar navbar-expand-lg glass-panel fixed-top px-3">
        <div class="container">
            <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="patient_dashboard.php">
                <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
            </a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-light rounded-circle position-relative p-2" href="notifications.php" style="background: rgba(255,255,255,0.8);">
                    <i class="bi bi-bell text-secondary"></i>
                </a>
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="logout.php">Déconnexion</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 120px;"></div>

    <div class="container pb-5">
        <div class="mb-5 text-center animate-slide-up">
            <h2 class="fw-bold brand-text" style="font-size: 2.5rem;">Prendre un rendez-vous</h2>
            <p class="text-muted fs-5">Planifiez une consultation avec nos meilleurs spécialistes instantanément.</p>
        </div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger shadow-sm rounded-4 mb-4 text-center">
                <i class="bi bi-exclamation-circle me-2"></i> <?= htmlspecialchars($error_msg) ?>
            </div>
        <?php endif; ?>

        <div class="glass-card p-5 mb-5 animate-slide-up" style="animation-delay: 0.1s;">
            <form method="POST" action="rendezvous.php">
                <div class="row g-4 align-items-end">
                    <div class="col-md-4">
                        <label for="doctorSelect" class="form-label fw-bold brand-text">Sélectionner un spécialiste</label>
                        <select class="form-select bg-light border-0 py-3" id="doctorSelect" name="doctorSelect" required>
                            <option value="">Choisir un médecin...</option>
                            <?php foreach($doctors as $doc): ?>
                                <option value="<?= htmlspecialchars($doc['id']) ?>" <?= ($selected_doctorId == $doc['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($doc['nom'] ?? '') ?> (<?= htmlspecialchars($doc['specialite'] ?? '') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="dateSelect" class="form-label fw-bold brand-text">Sélectionner une date</label>
                        <input type="date" class="form-control bg-light border-0 py-3" id="dateSelect" name="dateSelect" value="<?= htmlspecialchars($selected_date ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="action" value="check_availability" class="btn btn-outline-primary w-100 rounded-pill py-3 shadow-sm">Vérifier la disponibilité</button>
                    </div>
                    <div class="col-md-3">
                        <label for="heureSelect" class="form-label fw-bold brand-text">Sélectionner l'heure</label>
                        <select class="form-select bg-light border-0 py-3" id="heureSelect" name="heureSelect" <?= empty($available_slots) ? 'disabled' : 'required' ?>>
                            <option value="">Choisir une heure...</option>
                            <?php foreach($available_slots as $slot): ?>
                                <option value="<?= htmlspecialchars($slot) ?>"><?= htmlspecialchars($slot) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12 d-flex justify-content-end mt-4">
                        <button type="submit" name="action" value="confirm_booking" class="btn btn-primary rounded-pill py-3 px-5 shadow-sm" <?= empty($available_slots) ? 'disabled' : '' ?>>Confirmer le rendez-vous</button>
                    </div>
                </div>
            </form>
        </div>

        <h4 class="fw-bold brand-text mb-4 animate-slide-up" style="animation-delay: 0.2s;">Vos Rendez-vous</h4>
        <div class="glass-card p-4 animate-slide-up" style="animation-delay: 0.3s;">
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead style="border-bottom: 2px solid rgba(11,59,95,0.05);">
                        <tr>
                            <th class="text-muted fw-bold pb-3">Date & Heure</th>
                            <th class="text-muted fw-bold pb-3">Spécialiste</th>
                            <th class="text-muted fw-bold pb-3">Statut</th>
                            <th class="text-end text-muted fw-bold pb-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentsTableBody">
                        <?php if (!empty($myAppointments)): ?>
                            <?php foreach($myAppointments as $apt): ?>
                            <tr style="border-bottom: 1px solid rgba(11,59,95,0.05);">
                                <td class="py-4 fw-medium text-secondary">
                                    <i class="bi bi-calendar3 me-2"></i> 
                                    <?= date('d/m/Y', strtotime($apt['date'])) ?> à <?= date('H:i', strtotime($apt['time'] ?? '00:00')) ?>
                                </td>
                                <td class="py-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; overflow: hidden; background: rgba(11,59,95,0.1) !important;">
                                            <i class="bi bi-person-fill text-secondary fs-4"></i>
                                        </div>
                                        <span class="fw-bold brand-text"><?= htmlspecialchars($apt['nom_medecin'] ?? 'Inconnu') ?></span>
                                    </div>
                                </td>
                                <?php
                                    $statut = $apt['statut'] ?? 'EN_ATTENTE';
                                    $badgeClass = 'bg-secondary';
                                    $statut_display = $statut;
                                    
                                    if ($statut === 'EN_ATTENTE') {
                                        $badgeClass = 'bg-warning text-dark';
                                        $statut_display = 'En attente';
                                    } elseif ($statut === 'VALIDE' || $statut === 'CONFIRME') {
                                        $badgeClass = 'bg-success';
                                        $statut_display = 'Confirmé';
                                    } elseif ($statut === 'REFUSE') {
                                        $badgeClass = 'bg-danger';
                                        $statut_display = 'Refusé';
                                    } elseif ($statut === 'ANNULE') {
                                        $badgeClass = 'bg-dark text-white';
                                        $statut_display = 'Annulé';
                                    }
                                ?>
                                <td class="py-4">
                                    <span class="badge py-2 px-3 rounded-pill <?= $badgeClass ?>"><?= htmlspecialchars($statut_display) ?></span>
                                </td>
                                <td class="py-4 text-end">
                                    <?php if($statut === 'EN_ATTENTE' || $statut === 'VALIDE'): ?>
                                    <form method="POST" action="rendezvous.php" class="d-inline">
                                        <input type="hidden" name="action" value="cancel_booking">
                                        <input type="hidden" name="rdv_id" value="<?= htmlspecialchars($apt['rdv_id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?');">Annuler</button>
                                    </form>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>Annuler</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="py-4 text-center text-muted">Aucun rendez-vous trouvé.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon" style="background: rgba(45, 212, 191, 0.2); color: var(--fresh-mint);"><i class="bi bi-check2-circle"></i></div>
            <h4 class="fw-bold brand-text mb-3">Succès !</h4>
            <p class="text-muted mb-4" id="modalMessage">Opération terminée avec succès.</p>
            <button class="btn btn-primary px-5 rounded-pill" onclick="closeModal()">Fermer</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="sahtek-transition.js"></script>
    <script>
        <?php if (!empty($success_msg)): ?>
        document.addEventListener("DOMContentLoaded", function() {
            showModal(<?= json_encode($success_msg) ?>);
        });
        <?php endif; ?>

        function showModal(msg) {
            document.getElementById('modalMessage').innerText = msg;
            document.getElementById('successModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
    </script>
</body>
</html>