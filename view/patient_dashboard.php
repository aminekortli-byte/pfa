<?php
session_start();

// EMPÊCHER LA MISE EN CACHE DU NAVIGATEUR (Correction du bug de déconnexion/BFCache)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../config/database.php';

// Sécurité : Uniquement pour les PATIENTS
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'PATIENT') {
    header('Location: login.php');
    exit();
}

$patient_id = $_SESSION['id'];
$patientNom = $_SESSION['nom'] ?? 'Patient';

// Fonction pour humaniser les dates (Aujourd'hui, Demain)
function humanize_date($date_string) {
    $date = new DateTime($date_string);
    $today = new DateTime('today');
    $tomorrow = new DateTime('tomorrow');
    $date->setTime(0, 0, 0);

    if ($date == $today) return "Aujourd'hui";
    if ($date == $tomorrow) return "Demain";
    
    // Format français standard pour les autres jours
    $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    $mois = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    return $jours[$date->format('w')] . ' ' . $date->format('d') . ' ' . $mois[$date->format('n')];
}

// Calcul des initiales pour l'avatar
$name_parts = explode(' ', $patientNom);
$initials = count($name_parts) >= 2 ? strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[1], 0, 1)) : strtoupper(substr($patientNom, 0, 2));

// Compteur de notifications non lues
$stmt_notif = $db->prepare("SELECT COUNT(*) FROM notifications WHERE utilisateur_id = :uid AND lu = 0");
$stmt_notif->execute([':uid' => $patient_id]);
$unread_count = $stmt_notif->fetchColumn();

// Fetch des statistiques (pour les cartes)
$stmt_docs = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'MEDECIN'");
$total_docs = $stmt_docs->fetchColumn();

$stmt_my_rdv = $db->prepare("SELECT COUNT(*) FROM rendez_vous WHERE patient_id = :pid");
$stmt_my_rdv->execute([':pid' => $patient_id]);
$total_my_rdv = $stmt_my_rdv->fetchColumn();

// Fetch de la dernière Alerte Hospitalière (avec try/catch pour éviter les erreurs si la table n'est pas encore créée)
$latest_alerte = null;
try {
    $stmt_alertes = $db->query("SELECT * FROM alertes ORDER BY date_creation DESC LIMIT 1");
    if ($stmt_alertes) {
        $latest_alerte = $stmt_alertes->fetch(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    // La table n'existe pas encore, on ignore simplement
}

// Fetch des rendez-vous à venir (On récupère u.* pour avoir statut_dispo sans casser la requête s'il manque)
$stmt_rdv = $db->prepare("
    SELECT r.date, r.heure_debut, r.statut, u.nom as medecin_nom, u.specialite, 
           (SELECT statut_dispo FROM utilisateurs WHERE id = u.id) as statut_dispo
    FROM rendez_vous r 
    JOIN utilisateurs u ON r.medecin_id = u.id 
    WHERE r.patient_id = :pid AND r.date >= CURDATE()
    ORDER BY r.date ASC, r.heure_debut ASC 
    LIMIT 5
");
try {
    $stmt_rdv->execute([':pid' => $patient_id]);
    $upcoming_rdvs = $stmt_rdv->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback si statut_dispo n'est pas encore créé
    $stmt_rdv_fallback = $db->prepare("
        SELECT r.date, r.heure_debut, r.statut, u.nom as medecin_nom, u.specialite 
        FROM rendez_vous r 
        JOIN utilisateurs u ON r.medecin_id = u.id 
        WHERE r.patient_id = :pid AND r.date >= CURDATE()
        ORDER BY r.date ASC, r.heure_debut ASC 
        LIMIT 5
    ");
    $stmt_rdv_fallback->execute([':pid' => $patient_id]);
    $upcoming_rdvs = $stmt_rdv_fallback->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Patient | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        /* CSS Spécifique pour la Timeline des Rendez-vous */
        .sahtek-timeline {
            border-left: 3px solid rgba(45, 212, 191, 0.3);
            padding-left: 1.5rem;
            margin-left: 1rem;
            position: relative;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.05rem;
            top: 0.2rem;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--fresh-mint);
            border: 3px solid white;
            box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.2);
            z-index: 2;
        }
        .timeline-date {
            font-size: 0.9rem;
            text-transform: capitalize;
            letter-spacing: 0.5px;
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

    <nav class="sidebar glass-panel">
        <a href="dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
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
            <a class="nav-link active" href="patient_dashboard.php"><i class="bi bi-grid-1x2"></i> Tableau de bord</a>
            <a class="nav-link" href="search_doctors.php"><i class="bi bi-search"></i> Trouver un médecin</a>
            <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event"></i> Rendez-vous</a>
            <a class="nav-link" href="user_profile.php"><i class="bi bi-person"></i> Mon profil</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="logout.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
        </div>
    </nav>

    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Tableau de bord Patient</h4>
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
        
        <?php if ($latest_alerte): ?>
            <?php 
                $alert_bg = "rgba(255, 179, 71, 0.15)";
                $alert_icon = "bi-info-circle-fill text-warning";
                $alert_text = "text-warning";
                
                if ($latest_alerte['type_alerte'] === 'URGENCE' || $latest_alerte['type_alerte'] === 'PANNE_EQUIPEMENT') {
                    $alert_bg = "rgba(220, 53, 69, 0.1)";
                    $alert_icon = "bi-exclamation-triangle-fill text-danger";
                    $alert_text = "text-danger";
                }
            ?>
            <div class="glass-card mb-4 p-3 animate-slide-up" style="background: <?= $alert_bg ?>; border-left: 4px solid currentcolor; color: inherit;">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi <?= $alert_icon ?> fs-2"></i>
                    <div>
                        <h6 class="fw-bold mb-1 <?= $alert_text ?>">Actualité Réseau Santé : <?= htmlspecialchars($latest_alerte['titre'] ?? 'Alerte') ?></h6>
                        <p class="mb-0 small" style="color: var(--deep-medical);"><?= htmlspecialchars($latest_alerte['message']) ?></p>
                        <small class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y à H:i', strtotime($latest_alerte['date_creation'])) ?></small>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-5 animate-slide-up" style="animation-delay: 0.1s;">
            <h2 class="fw-bold brand-text">Bonjour, <?= htmlspecialchars(explode(' ', $patientNom)[0]) ?> ! 👋</h2>
            <p class="text-muted fs-5">Comment vous sentez-vous aujourd'hui ? Prenons soin de votre santé.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-xl-3">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.15s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(45,212,191,0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Trouver un médecin</h5>
                    <p class="text-muted small mb-4">Recherchez parmi nos <?= $total_docs ?> spécialistes qualifiés.</p>
                    <a href="search_doctors.php" class="btn btn-outline-primary mt-auto rounded-pill w-100">Rechercher</a>
                </div>
            </div>
            
            <div class="col-md-6 col-xl-3">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(11, 59, 95, 0.1); color: var(--deep-medical); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Mes Rendez-vous</h5>
                    <p class="text-muted small mb-4">Vous avez <?= $total_my_rdv ?> rendez-vous dans votre historique.</p>
                    <a href="rendezvous.php" class="btn btn-primary mt-auto rounded-pill w-100">Gérer plannings</a>
                </div>
            </div>
            
            <div class="col-md-6 col-xl-3">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.25s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(255, 179, 71, 0.15); color: var(--warm-accent); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Mon Profil</h5>
                    <p class="text-muted small mb-4">Mettez à jour vos informations personnelles.</p>
                    <a href="user_profile.php" class="btn btn-outline-primary w-100 rounded-pill mt-auto">Modifier le profil</a>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="glass-card p-4 text-center h-100 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="icon-circle mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 20px; background: rgba(45, 212, 191, 0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <h5 class="fw-bold brand-text">Assistant IA</h5>
                    <p class="text-muted small mb-4">Posez vos questions de santé à notre assistant intelligent.</p>
                    <a href="chatbot.php" class="btn btn-primary mt-auto rounded-pill w-100 d-flex justify-content-center align-items-center gap-2">
                        <i class="bi bi-chat-dots"></i> Démarrer chat
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-5 glass-card p-4 animate-slide-up" style="animation-delay: 0.4s;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold brand-text mb-0">Votre Parcours de Soins</h5>
                <a href="rendezvous.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">Tout voir</a>
            </div>
            
            <div class="sahtek-timeline">
                <?php if (empty($upcoming_rdvs)): ?>
                    <div class="text-muted py-3">Vous n'avez aucune consultation prévue.</div>
                <?php else: ?>
                    <?php foreach ($upcoming_rdvs as $rdv): ?>
                        <?php
                            $statut = strtoupper($rdv['statut']);
                            if ($statut === 'EN_ATTENTE') {
                                $badgeClass = 'bg-warning text-dark';
                                $badgeText = 'En attente';
                            } elseif ($statut === 'VALIDE' || $statut === 'CONFIRME') {
                                $badgeClass = 'bg-success text-white';
                                $badgeText = 'Confirmé';
                            } elseif ($statut === 'REFUSE' || $statut === 'ANNULE') {
                                $badgeClass = 'bg-danger text-white';
                                $badgeText = 'Annulé';
                            } else {
                                $badgeClass = 'bg-secondary text-white';
                                $badgeText = ucfirst(strtolower($statut));
                            }
                            
                            $is_urgence = (isset($rdv['statut_dispo']) && $rdv['statut_dispo'] === 'EN_URGENCE');
                            $doc_initials = strtoupper(substr($rdv['medecin_nom'], 0, 2));
                        ?>
                        
                        <div class="timeline-item">
                            <div class="timeline-date text-primary fw-bold mb-2 d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-event"></i>
                                <?= humanize_date($rdv['date']) ?> à <?= date('H:i', strtotime($rdv['heure_debut'])) ?>
                            </div>
                            
                            <div class="glass-card p-3 shadow-sm border-0" style="background: rgba(255,255,255,0.6);">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 48px; height: 48px; color: var(--deep-medical); background: white !important;">
                                            <?= htmlspecialchars($doc_initials) ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold brand-text">Consultation en <?= htmlspecialchars($rdv['specialite'] ?? 'Médecine') ?></h6>
                                            <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                                                <i class="bi bi-person-badge me-1"></i> Dr. <?= htmlspecialchars($rdv['medecin_nom']) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-2 fw-normal <?= $badgeClass ?>"><?= $badgeText ?></span>
                                </div>
                                
                                <?php if ($is_urgence): ?>
                                    <div class="mt-3 p-2 rounded-3 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25" style="font-size: 0.85rem;">
                                        <i class="bi bi-exclamation-octagon-fill me-1"></i> 
                                        <strong>Attention :</strong> Ce médecin a été appelé pour une urgence vitale. Ce rendez-vous risque de subir un retard important.
                                    </div>
                                <?php endif; ?>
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