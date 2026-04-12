<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Route | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
</head>
<body>
    <!-- Background Blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Sidebar -->
    <nav class="sidebar glass-panel">
        <a href="index.php" class="sidebar-brand fw-bold fs-4 text-decoration-none px-4 mb-4 brand-text d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
        </a>
        
        <div class="sidebar-profile">
            <div class="profile-circle" style="background: linear-gradient(135deg, var(--fresh-mint), #111); color:white;">SU</div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;">System User</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Global Access</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-1x2"></i> Overview</a>
            <a class="nav-link" href="#"><i class="bi bi-person"></i> My Profile</a>
            <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event"></i> System Schedule</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="login.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </nav>

    <!-- Sticky Header -->
    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Portal Hub</h4>
        <div class="d-flex align-items-center gap-3">
            <a class="btn btn-light rounded-circle position-relative shadow-sm" href="notifications.php" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.8);">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: var(--warm-accent); border: 2px solid white;"></span>
            </a>
            <span class="badge" style="background: rgba(11, 59, 95, 0.1); color: var(--deep-medical); padding: 8px 15px; border-radius: 20px; font-weight: 500; font-size: 0.9rem;">System Access</span>
        </div>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold mb-1 brand-text">Welcome back! 👋</h2>
            <p class="text-muted fs-5 mb-0" id="userEmail">user@santetunisie.tn</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.1s;">
                <div class="glass-card h-100 p-5 text-center" onclick="location.href='admin_dashboard.php'" style="cursor: pointer;">
                    <div class="icon-circle mb-4" style="background-color: rgba(11, 59, 95, 0.1); color: var(--deep-medical); width: 80px; height: 80px; border-radius: 25px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-left: auto; margin-right: auto;"><i class="bi bi-shield-lock"></i></div>
                    <h4 class="fw-bold brand-text">Admin Panel</h4>
                    <p class="text-muted mt-3">Manage user permissions, roles, and global system configuration.</p>
                </div>
            </div>
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.2s;">
                <div class="glass-card h-100 p-5 text-center" onclick="location.href='patient_dashboard.php'" style="cursor: pointer;">
                    <div class="icon-circle mb-4" style="background-color: rgba(45,212,191,0.15); color: var(--fresh-mint); width: 80px; height: 80px; border-radius: 25px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-left: auto; margin-right: auto;"><i class="bi bi-person-heart"></i></div>
                    <h4 class="fw-bold brand-text">Patient Portal</h4>
                    <p class="text-muted mt-3">View appointments, search doctors, and interact with the AI assistant.</p>
                </div>
            </div>
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.3s;">
                <div class="glass-card h-100 p-5 text-center" onclick="location.href='doctor_dashboard.php'" style="cursor: pointer;">
                    <div class="icon-circle mb-4" style="background-color: rgba(255, 179, 71, 0.15); color: var(--warm-accent); width: 80px; height: 80px; border-radius: 25px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-left: auto; margin-right: auto;"><i class="bi bi-heart-pulse"></i></div>
                    <h4 class="fw-bold brand-text">Doctor Dashboard</h4>
                    <p class="text-muted mt-3">Manage daily agenda, accept or reject incoming consultation requests.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            console.log("Portal loaded.");
        });
    </script>
</body>
</html>
