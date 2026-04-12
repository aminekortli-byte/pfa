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
            <div class="profile-circle">SM</div>
            <div>
                <h6 class="mb-0 fw-bold brand-text" style="font-size: 0.9rem;">Sami Mansour</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Patient</small>
            </div>
        </div>

        <div class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link" href="search_doctors.php"><i class="bi bi-search"></i> Find Doctor</a>
            <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event"></i> Appointments</a>
            <a class="nav-link" href="chatbot.php"><i class="bi bi-robot"></i> AI Assistant</a>
        </div>
        
        <div class="nav flex-column mt-auto px-3">
            <hr class="text-muted opacity-25">
            <a class="nav-link text-danger" href="login.php" style="color: #ff6b6b !important;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </nav>

    <!-- Sticky Header -->
    <header class="dashboard-header glass-panel">
        <h4 class="mb-0 fw-bold brand-text">Patient Dashboard</h4>
        <div class="d-flex align-items-center gap-3">
            <a class="btn btn-light rounded-circle position-relative shadow-sm" href="notifications.php" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.8);">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: var(--warm-accent); border: 2px solid white;"></span>
            </a>
        </div>
    </header>

    <div class="main-content">
        <div class="mb-5 animate-slide-up">
            <h2 class="fw-bold brand-text">Hello, Sami! 👋</h2>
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
                        <i class="bi bi-robot"></i>
                    </div>
                    <h5 class="fw-bold brand-text">AI Chatbot</h5>
                    <p class="text-muted small mb-4">Get instant preliminary answers to your health-related questions.</p>
                    <a href="chatbot.php" class="btn btn-primary w-100 rounded-pill" style="background-color: var(--warm-accent) !important; border-color: var(--warm-accent) !important; color: white !important;">Start Chat</a>
                </div>
            </div>
        </div>
        
        <!-- Mock Data Section -->
        <div class="mt-5 glass-card p-4 animate-slide-up" style="animation-delay: 0.4s;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold brand-text mb-0">Upcoming Consultations</h5>
                <a href="rendezvous.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr style="border-bottom: 1px solid rgba(11, 59, 95, 0.05);">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; overflow: hidden;">
                                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=100&q=80" alt="Doctor" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold brand-text">Dr. Amira Trabelsi</h6>
                                        <small class="text-muted">Cardiology</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: rgba(45,212,191,0.15); color: #1bb3a0; padding: 8px 12px; border-radius: 10px;"><i class="bi bi-calendar3 me-1"></i> Tomorrow, 10:00 AM</span>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-success rounded-pill px-3 py-2 fw-normal">Confirmed</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="pt-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; overflow: hidden;">
                                        <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80" alt="Doctor" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold brand-text">Dr. Youssef Kallel</h6>
                                        <small class="text-muted">Dermatology</small>
                                    </div>
                                </div>
                            </td>
                            <td class="pt-3">
                                <span class="badge" style="background: rgba(11, 59, 95, 0.08); color: var(--deep-medical); padding: 8px 12px; border-radius: 10px;"><i class="bi bi-calendar3 me-1"></i> May 25, 14:30 PM</span>
                            </td>
                            <td class="text-end pt-3">
                                <span class="badge rounded-pill px-3 py-2 fw-normal" style="background-color: var(--warm-accent); color: white;">Pending</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
