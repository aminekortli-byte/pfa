<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Sahtek</title>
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
            <div class="profile-circle" style="background: linear-gradient(135deg, #111, #444); color:white;">SA</div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;">System Admin</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Administrator</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link" href="#"><i class="bi bi-people"></i> Users Management</a>
            <a class="nav-link" href="#"><i class="bi bi-shield-check"></i> Roles & Security</a>
            <a class="nav-link" href="#"><i class="bi bi-bar-chart"></i> System Logs</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="login.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </nav>

    <!-- Sticky Header -->
    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Admin Panel</h4>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary rounded-pill px-4 d-flex align-items-center gap-2" onclick="showModal('System indexes rebuilt successfully!')"><i class="bi bi-arrow-clockwise"></i> Refresh DB</button>
        </div>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">User Management</h2>
            <p class="text-muted fs-5">Control access levels and manage platform accounts securely.</p>
        </div>

        <div class="glass-card p-4 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead style="border-bottom: 2px solid rgba(11,59,95,0.05);">
                        <tr>
                            <th class="text-muted fw-bold pb-3">User ID</th>
                            <th class="text-muted fw-bold pb-3">Name</th>
                            <th class="text-muted fw-bold pb-3">Email Address</th>
                            <th class="text-muted fw-bold pb-3">Role</th>
                            <th class="text-end text-muted fw-bold pb-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid rgba(11,59,95,0.05);">
                            <td class="py-4"><span class="text-secondary fw-semibold">#1042</span></td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; background: var(--deep-medical);">AT</div>
                                    <span class="fw-bold brand-text">Amira Trabelsi</span>
                                </div>
                            </td>
                            <td class="text-muted py-4">amira.trabelsi@medical.tn</td>
                            <td class="py-4"><span class="badge px-3 py-2 rounded-pill" style="background: rgba(45,212,191,0.15); color: #1bb3a0;"><i class="bi bi-heart-pulse me-1"></i> Doctor</span></td>
                            <td class="text-end py-4">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm rounded-pill px-3 dropdown-toggle shadow-sm" style="background: white; border: 1px solid #eaeaea;" type="button" data-bs-toggle="dropdown">Action</button>
                                    <ul class="dropdown-menu glass-panel border-0 shadow-sm mt-2 rounded-4">
                                        <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="showModal('Role updated to Patient')">Make Patient</a></li>
                                        <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="showModal('Role updated to Admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-outline-danger ms-2 rounded-circle" style="width:34px; height:34px; padding:0;" onclick="showModal('User Amira Trabelsi deleted.')"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        
                        <tr style="border-bottom: 1px solid rgba(11,59,95,0.05);">
                            <td class="py-4"><span class="text-secondary fw-semibold">#1043</span></td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; background: #6c757d;">SM</div>
                                    <span class="fw-bold brand-text">Sami Mansour</span>
                                </div>
                            </td>
                            <td class="text-muted py-4">sami.mansour@gmail.com</td>
                            <td class="py-4"><span class="badge px-3 py-2 rounded-pill" style="background: rgba(11,59,95,0.08); color: var(--deep-medical);"><i class="bi bi-person me-1"></i> Patient</span></td>
                            <td class="text-end py-4">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm rounded-pill px-3 dropdown-toggle shadow-sm" style="background: white; border: 1px solid #eaeaea;" type="button" data-bs-toggle="dropdown">Action</button>
                                    <ul class="dropdown-menu glass-panel border-0 shadow-sm mt-2 rounded-4">
                                        <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="showModal('Role updated to Doctor')">Make Doctor</a></li>
                                        <li><a class="dropdown-item py-2 fw-medium" href="#" onclick="showModal('Role updated to Admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-outline-danger ms-2 rounded-circle" style="width:34px; height:34px; padding:0;" onclick="showModal('User Sami Mansour deleted.')"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="py-4"><span class="text-secondary fw-semibold">#1001</span></td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; background: #dc3545;">SA</div>
                                    <span class="fw-bold brand-text">System Admin</span>
                                </div>
                            </td>
                            <td class="text-muted py-4">admin@medical.tn</td>
                            <td class="py-4"><span class="badge px-3 py-2 rounded-pill" style="background: rgba(220,53,69,0.1); color: #dc3545;"><i class="bi bi-shield-lock me-1"></i> Admin</span></td>
                            <td class="text-end py-4">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm rounded-pill px-3 shadow-sm" style="background: #f8f9fa; border: 1px solid #eaeaea; color:#aaa;" type="button" disabled>Action</button>
                                </div>
                                <button class="btn btn-sm ms-2 rounded-circle" style="width:34px; height:34px; padding:0; background:#f8f9fa; border:1px solid #eaeaea; color:#aaa;" disabled><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Custom Success Modal -->
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon"><i class="bi bi-check-lg"></i></div>
            <h4 class="fw-bold brand-text mb-3">Success!</h4>
            <p class="text-muted mb-4" id="modalMessage">Action completed successfully.</p>
            <button class="btn btn-primary px-5 rounded-pill" onclick="closeModal()">Got it</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showModal(message) {
            document.getElementById('modalMessage').innerText = message;
            document.getElementById('successModal').classList.add('show');
        }
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
    </script>
</body>
</html>
