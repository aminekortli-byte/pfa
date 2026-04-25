<?php
session_start();
require_once '../config/database.php'; 

$logged_in = isset($_SESSION['id']) && $_SESSION['role'] === 'PATIENT';

// Fetch filters from our actual schema
$specialties = $db->query("SELECT DISTINCT specialite FROM utilisateurs WHERE role='MEDECIN' AND specialite IS NOT NULL ORDER BY specialite")->fetchAll(PDO::FETCH_COLUMN);
$regions = $db->query("SELECT DISTINCT region FROM hopital ORDER BY region")->fetchAll(PDO::FETCH_COLUMN);
$clinics = $db->query("SELECT DISTINCT nom FROM hopital ORDER BY nom")->fetchAll(PDO::FETCH_COLUMN);

$search    = trim($_GET['search']    ?? '');
$specialty = trim($_GET['specialty'] ?? '');
$region    = trim($_GET['region']    ?? '');
$clinic    = trim($_GET['clinic']    ?? '');

$where  = ["u.role = 'MEDECIN'"];
$params = [];

if ($search !== '') {
    $where[]  = "(u.nom LIKE ? OR u.specialite LIKE ?)";
    $like     = "%$search%";
    $params[] = $like;
    $params[] = $like;
}
if ($specialty !== '') {
    $where[]  = "u.specialite = ?";
    $params[] = $specialty;
}
if ($region !== '') {
    $where[]  = "h.region = ?";
    $params[] = $region;
}
if ($clinic !== '') {
    $where[]  = "h.nom = ?";
    $params[] = $clinic;
}

$whereSQL = implode(' AND ', $where);

// The mapped query to Sahtek schema
$stmt = $db->prepare("
    SELECT u.id, u.nom, u.specialite, u.email, u.telephone, 
           h.region as ville, h.nom as clinique
    FROM utilisateurs u
    LEFT JOIN hopital h ON u.hopital_id = h.id
    WHERE $whereSQL
    ORDER BY u.nom ASC
");
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($doctors);

function specialtyIcon(string $spec): string {
    $spec = mb_strtolower($spec);
    $map  = ['cardiolog' => 'bi-heart-pulse', 'pediatr' => 'bi-bandaid', 'ophtalmol' => 'bi-eye', 'dermatol' => 'bi-person-heart', 'general' => 'bi-stethoscope'];
    foreach ($map as $key => $icon) { if (str_contains($spec, $key)) return $icon; }
    return 'bi-hospital';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trouver un médecin | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        .search-hero { padding: 140px 0 60px; position: relative; }
        .results-badge { display: inline-flex; align-items: center; gap: .4rem; background: rgba(45,212,191,0.12); color: #1bb3a0; padding: .35rem .9rem; border-radius: 50px; font-size: .88rem; font-weight: 600; }
        .doctor-card { transition: transform .2s, box-shadow .2s; }
        .doctor-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(11,59,95,.12); }
        .badge-available { background: rgba(45,212,191,0.1); color: #1bb3a0; }
        .empty-state { padding: 4rem 2rem; text-align: center; opacity: .7; }
        .empty-state i { font-size: 3.5rem; color: var(--fresh-mint); margin-bottom: 1rem; }
        .form-select, .form-control { border-radius: 14px !important; }
        .search-input { border-radius: 50px !important; }
    </style>
</head>
<body>

<div class="bg-blobs">
    <div class="blob blob-1"></div><div class="blob blob-2"></div><div class="blob blob-3"></div>
</div>

<nav class="navbar navbar-expand-lg glass-panel fixed-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>
        <div class="d-flex align-items-center gap-3">
            <?php if ($logged_in): ?>
                <a class="btn btn-outline-primary rounded-pill px-4" href="patient_dashboard.php"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <?php else: ?>
                <a class="btn btn-outline-primary rounded-pill px-4" href="login.php">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="search-hero text-center animate-slide-up">
    <div class="container">
        <h1 class="fw-bold brand-text mb-3" style="font-size: 3.5rem;">Trouvez votre Spécialiste</h1>
        <p class="fs-5 text-muted">Connectez-vous aux meilleurs experts médicaux de votre région.</p>
    </div>
</div>

<div class="container position-relative" style="z-index:10; margin-bottom:50px;">
    <div class="glass-card p-4 animate-slide-up" style="animation-delay:.2s;">
        <form method="GET" action="search_doctors.php" class="row g-3">
            <div class="col-12 mb-1">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-4"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 search-input py-3" placeholder="Rechercher par nom ou spécialité..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="specialty" class="form-select bg-light border-0 py-3">
                    <option value="">Toutes spécialités</option>
                    <?php foreach ($specialties as $sp): ?>
                    <option value="<?= htmlspecialchars($sp) ?>" <?= $specialty === $sp ? 'selected' : '' ?>><?= htmlspecialchars($sp) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="region" class="form-select bg-light border-0 py-3">
                    <option value="">Toutes régions</option>
                    <?php foreach ($regions as $r): ?>
                    <option value="<?= htmlspecialchars($r) ?>" <?= $region === $r ? 'selected' : '' ?>><?= htmlspecialchars($r) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="clinic" class="form-select bg-light border-0 py-3">
                    <option value="">Tous les hôpitaux</option>
                    <?php foreach ($clinics as $cl): ?>
                    <option value="<?= htmlspecialchars($cl) ?>" <?= $clinic === $cl ? 'selected' : '' ?>><?= htmlspecialchars($cl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100 py-3 shadow-sm" type="submit" style="border-radius:14px;"><i class="bi bi-funnel me-2"></i>Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="container mb-5 pb-5">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <h4 class="fw-bold brand-text mb-0">Spécialistes en vedette</h4>
        <span class="results-badge"><i class="bi bi-person-lines-fill"></i> <?= $total ?> médecin(s) trouvé(s)</span>
    </div>

    <?php if (empty($doctors)): ?>
    <div class="glass-card empty-state animate-slide-up">
        <i class="bi bi-search d-block"></i>
        <h5 class="fw-bold brand-text mb-2">Aucun médecin trouvé</h5>
        <p class="text-muted mb-4">Essayez d'autres critères de recherche.</p>
        <a href="search_doctors.php" class="btn btn-outline-primary rounded-pill px-5">Réinitialiser</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($doctors as $i => $doc):
            $delay = 0.2 + ($i % 6) * 0.1;
            $fullName = htmlspecialchars($doc['nom']);
            $specialite = htmlspecialchars($doc['specialite'] ?? 'Médecin Généraliste');
            $icon = specialtyIcon($doc['specialite'] ?? '');
        ?>
        <div class="col-lg-6 animate-slide-up" style="animation-delay: <?= $delay ?>s;">
            <div class="glass-card p-4 d-flex align-items-center gap-4 doctor-card">
                
                <div class="rounded-circle shadow-sm flex-shrink-0 d-flex align-items-center justify-content-center text-white fw-bold fs-3" style="width:110px;height:110px; background: linear-gradient(135deg, var(--deep-medical), var(--primary-blue));">
                    <?= strtoupper(substr($doc['nom'], 0, 2)) ?>
                </div>

                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold brand-text mb-1">Dr. <?= $fullName ?></h5>
                            <p class="fw-medium small mb-0" style="color:var(--fresh-mint);"><i class="<?= $icon ?> me-1"></i><?= $specialite ?></p>
                        </div>
                        <span class="badge py-2 px-3 rounded-pill badge-available"><i class="bi bi-circle-fill me-1" style="font-size:8px;"></i> Actif</span>
                    </div>

                    <div class="mb-3 mt-2 d-flex flex-wrap gap-2">
                        <?php if ($doc['ville']): ?>
                        <span class="badge bg-light text-dark fw-normal px-3 py-2 rounded-pill"><i class="bi bi-geo-alt text-muted me-1"></i><?= htmlspecialchars($doc['ville']) ?></span>
                        <?php endif; ?>
                        <?php if ($doc['clinique']): ?>
                        <span class="badge bg-light text-dark fw-normal px-3 py-2 rounded-pill"><i class="bi bi-building text-muted me-1"></i><?= htmlspecialchars($doc['clinique']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="rendezvous.php?doc_id=<?= (int)$doc['id'] ?>" class="btn btn-primary btn-sm rounded-pill px-4">
                            <i class="bi bi-calendar-plus me-1"></i>Réserver
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>