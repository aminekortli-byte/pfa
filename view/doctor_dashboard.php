<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard | Sahtek</title>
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
            <div class="profile-circle" style="background: linear-gradient(135deg, var(--deep-medical), #2a5a82); color:white;">AT</div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;">Dr. Amira Trabelsi</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Cardiologist</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-1x2"></i> Overview</a>
            <a class="nav-link" href="#"><i class="bi bi-people"></i> My Patients</a>
            <a class="nav-link" href="#"><i class="bi bi-calendar-check"></i> Consultation Schedule</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="login.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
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
            <h2 class="fw-bold brand-text">Welcome back, Dr. Trabelsi</h2>
            <p class="text-muted fs-5">Here is what's happening at your clinic today.</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center gap-4 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="icon-circle" style="width: 80px; height: 80px; border-radius: 24px; background: rgba(45,212,191,0.15); color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;">842</h2>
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
                        <h2 class="fw-bold brand-text mb-0" style="font-size: 2.5rem;">12</h2>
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
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                    <td class="pb-3 text-muted fw-bold" style="width: 100px;">10:00 AM</td>
                                    <td class="pb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 45px; height: 45px; background: rgba(11, 59, 95, 0.1) !important;">SM</div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Sami Mansour</h6>
                                                <span class="badge" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">Pending</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pb-3 text-end d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="showModal()">Accept</button>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="showModal()">Reject</button>
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                    <td class="py-3 text-muted fw-bold">11:30 AM</td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 45px; height: 45px; background: rgba(255, 179, 71, 0.15) !important; color:var(--warm-accent) !important;">NB</div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Nadia Ben Ali</h6>
                                                <span class="badge" style="background: rgba(45, 212, 191, 0.15); color: var(--fresh-mint);">Confirmed</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>Accepted</button>
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                    <td class="py-3 text-muted fw-bold">02:00 PM</td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 45px; height: 45px; background: #6c757d !important;">YK</div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Youssef Kallel</h6>
                                                <span class="badge" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">Pending</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="showModal()">Accept</button>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="showModal()">Reject</button>
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                                    <td class="py-3 text-muted fw-bold">03:30 PM</td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 45px; height: 45px; background: var(--deep-medical) !important;">FK</div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Fatma Khemiri</h6>
                                                <span class="badge" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">Pending</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="showModal()">Accept</button>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="showModal()">Reject</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pt-3 text-muted fw-bold">05:00 PM</td>
                                    <td class="pt-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 45px; height: 45px; background: var(--warm-accent) !important;">MB</div>
                                            <div>
                                                <h6 class="mb-0 fw-bold brand-text">Mohamed Bouazizi</h6>
                                                <span class="badge" style="background: rgba(255, 179, 71, 0.15); color: var(--warm-accent);">Pending</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pt-3 text-end d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="showModal()">Accept</button>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="showModal()">Reject</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 animate-slide-up" style="animation-delay: 0.4s;">
                <div class="glass-card p-4 h-100 text-center d-flex flex-column justify-content-center">
                    <div class="icon-circle mb-4 mx-auto" style="width: 70px; height: 70px; border-radius: 20px; background: rgba(11, 59, 95, 0.05); color: var(--deep-medical); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5 class="fw-bold brand-text mb-3">Time Settings</h5>
                    <p class="text-muted small mb-4">Set your working hours, break times, and manage your weekly days off.</p>
                    <button class="btn btn-primary rounded-pill w-100 py-2">Edit Hours</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Custom Success Modal -->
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
    </script>
</body>
</html>
