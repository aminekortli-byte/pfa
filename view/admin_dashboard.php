<?php
// view/admin_dashboard.php
session_start();
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../controller/traitement.php";

// Guard : ADMIN seulement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit();
}

// Flash messages
$msg = $_GET['msg'] ?? '';

// Recherche ou liste complète
if (!empty($_GET['search'])) {
    $Users = searchUsers($cnx, $_GET['search']);
} else {
    $Users = getAllUsers($cnx);
}

$stats    = getStats($cnx);
$adminNom = $_SESSION['nom'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Sahtek</title>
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
        <a href="admin_dashboard.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>

        <div class="sidebar-profile">
            <div class="profile-circle" style="background:linear-gradient(135deg,#111,#444);color:white;">
                <?= strtoupper(substr($adminNom, 0, 2)) ?>
            </div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size:.9rem;"><?= htmlspecialchars($adminNom) ?></h6>
                <small class="text-muted" style="font-size:.75rem;">Administrateur</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="admin_dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalCreerMedecin">
                <i class="bi bi-person-plus"></i> Ajouter Médecin
            </a>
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
        <h4 class="mb-0 fw-bold brand-text">Panneau Admin</h4>
        <button class="btn btn-primary rounded-pill px-4 d-flex align-items-center gap-2"
                data-bs-toggle="modal" data-bs-target="#modalCreerMedecin">
            <i class="bi bi-person-plus"></i> Nouveau Médecin
        </button>
    </header>

    <div class="main-content">

        <!-- TOASTS -->
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999;">
        <?php if ($msg === 'created'): ?>
            <div class="toast text-bg-success border-0 show align-items-center">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-check-circle me-2"></i>Médecin créé avec succès.</div>
                <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        <?php elseif ($msg === 'email_exists'): ?>
            <div class="toast text-bg-warning border-0 show align-items-center">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-exclamation-triangle me-2"></i>Cet email existe déjà.</div>
                <button class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        <?php elseif ($msg === 'deleted'): ?>
            <div class="toast text-bg-success border-0 show align-items-center">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-check-circle me-2"></i>Utilisateur supprimé.</div>
                <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        <?php elseif ($msg === 'self'): ?>
            <div class="toast text-bg-warning border-0 show align-items-center">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-shield-exclamation me-2"></i>Vous ne pouvez pas vous supprimer.</div>
                <button class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        <?php elseif ($msg === 'error'): ?>
            <div class="toast text-bg-danger border-0 show align-items-center">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-x-circle me-2"></i>Une erreur est survenue.</div>
                <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
            </div>
        <?php endif; ?>
        </div>

        <!-- STATS -->
        <div class="row g-4 mb-5 animate-slide-up">
            <div class="col-md-3">
                <div class="glass-card p-4 text-center">
                    <h2 class="fw-bold brand-text mb-0"><?= $stats['total'] ?></h2>
                    <p class="text-muted mb-0 fw-medium">Total Utilisateurs</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 text-center">
                    <h2 class="fw-bold mb-0" style="color:var(--fresh-mint);"><?= $stats['medecins'] ?></h2>
                    <p class="text-muted mb-0 fw-medium">Médecins</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 text-center">
                    <h2 class="fw-bold mb-0" style="color:var(--warm-accent);"><?= $stats['patients'] ?></h2>
                    <p class="text-muted mb-0 fw-medium">Patients</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 text-center">
                    <h2 class="fw-bold mb-0" style="color:#6366f1;"><?= $stats['rdv'] ?></h2>
                    <p class="text-muted mb-0 fw-medium">Rendez-vous</p>
                </div>
            </div>
        </div>

        <!-- TITRE + RECHERCHE -->
        <div class="mb-4 animate-slide-up">
            <h2 class="fw-bold brand-text">Gestion des Utilisateurs</h2>
            <p class="text-muted fs-5">Gérez les comptes et les accès à la plateforme.</p>
        </div>

        <form method="GET" class="mb-4 d-flex gap-2" style="max-width:420px;">
            <input type="text" class="form-control rounded-pill" name="search"
                   placeholder="Rechercher par nom ou email..."
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button class="btn btn-primary rounded-pill px-4" type="submit">
                <i class="bi bi-search"></i>
            </button>
            <?php if (!empty($_GET['search'])): ?>
                <a href="admin_dashboard.php" class="btn btn-outline-secondary rounded-pill px-3">✕</a>
            <?php endif; ?>
        </form>

        <!-- TABLE -->
        <div class="glass-card p-4 animate-slide-up" style="animation-delay:.2s;">
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead style="border-bottom:2px solid rgba(11,59,95,0.05);">
                        <tr>
                            <th class="text-muted fw-bold pb-3">ID</th>
                            <th class="text-muted fw-bold pb-3">Nom</th>
                            <th class="text-muted fw-bold pb-3">Email</th>
                            <th class="text-muted fw-bold pb-3">Rôle</th>
                            <th class="text-muted fw-bold pb-3">Info</th>
                            <th class="text-end text-muted fw-bold pb-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($Users as $user): ?>
                        <?php
                            $bg = match($user->role) {
                                'ADMIN'   => '#dc3545',
                                'MEDECIN' => 'var(--deep-medical)',
                                default   => '#6c757d'
                            };
                            $badgeStyle = match($user->role) {
                                'ADMIN'   => 'background:rgba(220,53,69,0.1);color:#dc3545;',
                                'MEDECIN' => 'background:rgba(45,212,191,0.15);color:#1bb3a0;',
                                default   => 'background:rgba(11,59,95,0.08);color:var(--deep-medical);'
                            };
                            $icon = match($user->role) {
                                'ADMIN'   => 'bi-shield-lock',
                                'MEDECIN' => 'bi-heart-pulse',
                                default   => 'bi-person'
                            };
                            $info = $user->specialite ?: ($user->telephone ?: '—');
                        ?>
                        <tr style="border-bottom:1px solid rgba(11,59,95,0.05);">
                            <td class="py-4"><span class="text-secondary fw-semibold">#<?= $user->id ?></span></td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:40px;height:40px;min-width:40px;background:<?= $bg ?>;">
                                        <?= strtoupper(substr($user->nom, 0, 2)) ?>
                                    </div>
                                    <span class="fw-bold brand-text"><?= htmlspecialchars($user->nom) ?></span>
                                </div>
                            </td>
                            <td class="text-muted py-4"><?= htmlspecialchars($user->email) ?></td>
                            <td class="py-4">
                                <span class="badge px-3 py-2 rounded-pill" style="<?= $badgeStyle ?>">
                                    <i class="bi <?= $icon ?> me-1"></i><?= $user->role ?>
                                </span>
                            </td>
                            <td class="text-muted py-4"><?= htmlspecialchars($info) ?></td>
                            <td class="text-end py-4">
                                <?php if ($user->id !== (int)$_SESSION['user_id']): ?>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle"
                                            style="width:34px;height:34px;padding:0;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDelete<?= $user->id ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm rounded-circle" disabled
                                            style="width:34px;height:34px;padding:0;background:#f8f9fa;border:1px solid #eaeaea;color:#ccc;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($Users)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Aucun utilisateur trouvé.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /main-content -->


    <!-- MODALS SUPPRESSION -->
    <?php foreach ($Users as $user): ?>
    <?php if ($user->id !== (int)$_SESSION['user_id']): ?>
    <div class="modal fade" id="modalDelete<?= $user->id ?>" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0 shadow-lg">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold brand-text">
                <i class="bi bi-exclamation-triangle text-danger me-2"></i>Confirmer la suppression
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center py-3">
            <p class="mb-1">Voulez-vous vraiment supprimer</p>
            <p class="fw-bold brand-text fs-5"><?= htmlspecialchars($user->nom) ?></p>
            <small class="text-muted">Cette action est irréversible.</small>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
            <a href="../controller/Delete_user.php?idu=<?= $user->id ?>"
               class="btn btn-danger rounded-pill px-4">
                <i class="bi bi-trash me-1"></i>Supprimer
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>


    <!-- MODAL CRÉER MÉDECIN -->
    <div class="modal fade" id="modalCreerMedecin" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0 shadow-lg">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold brand-text">
                <i class="bi bi-person-plus text-primary me-2"></i>Créer un compte Médecin
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form action="../controller/Create_medecin.php" method="POST">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nom complet</label>
                <input type="text" name="nom" class="form-control bg-light border-0" style="border-radius:12px;"
                       placeholder="Dr. Prénom Nom" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control bg-light border-0" style="border-radius:12px;"
                       placeholder="dr@sahtek.tn" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Mot de passe</label>
                <input type="password" name="password" class="form-control bg-light border-0" style="border-radius:12px;"
                       placeholder="Min. 6 caractères" required minlength="6">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Spécialité</label>
                <select name="specialite" class="form-select bg-light border-0" style="border-radius:12px;">
                    <option>Cardiologie</option>
                    <option>Neurologie</option>
                    <option>Pédiatrie</option>
                    <option>Dermatologie</option>
                    <option>Généraliste</option>
                    <option>Gynécologie</option>
                    <option>Orthopédie</option>
                    <option>Ophtalmologie</option>
                    <option>Psychiatrie</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="form-label fw-semibold">Poste <span class="text-muted fw-normal">(optionnel)</span></label>
                <input type="text" name="poste" class="form-control bg-light border-0" style="border-radius:12px;"
                       placeholder="Chef de service...">
              </div>
              <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-check-circle me-1"></i>Créer le compte
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide toasts après 4s
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(t => {
                bootstrap.Toast.getOrCreateInstance(t).hide();
            });
        }, 4000);

        // Nettoyer l'URL
        if (window.history.replaceState && window.location.search.includes('msg')) {
            const url = new URL(window.location);
            url.searchParams.delete('msg');
            window.history.replaceState({}, '', url.pathname + (url.searchParams.toString() ? '?' + url.searchParams : ''));
        }
    </script>
</body>
</html>
