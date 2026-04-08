<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { 
            --primary-blue: #0d6efd; 
            --secondary-green: #198754;
            --bg-light: #f8f9fa;
        }
        body { 
            background-color: var(--bg-light); 
            font-family: 'Inter', 'Segoe UI', sans-serif; 
            overflow-x: hidden;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background-color: white;
            box-shadow: 2px 0 15px rgba(0,0,0,.05);
            padding: 30px 20px;
            z-index: 1000;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 40px;
            display: block;
            text-decoration: none;
        }
        .nav-link {
            border-radius: 10px;
            padding: 12px 20px;
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 5px;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            background-color: #e9f2ff;
            color: var(--primary-blue);
        }
        .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,.05); 
            transition: transform 0.2s;
            background: white;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,.1); }
        .hospital-badge { background-color: #e9f2ff; color: var(--primary-blue); padding: 8px 20px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;}
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: inline-block;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2b3452;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
        <div class="nav flex-column mb-auto">
            <a href="doctor_dashboard.php" class="nav-link active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="#" class="nav-link"><i class="bi bi-people-fill"></i> My Patients</a>
            <a href="rendezvous.php" class="nav-link"><i class="bi bi-calendar-check-fill"></i> Timetable</a>
            <a href="#" class="nav-link"><i class="bi bi-clock-fill"></i> Availability</a>
            <a href="#" class="nav-link"><i class="bi bi-person-fill"></i> Profile</a>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <a href="login.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold" style="color: #2b3452;">Doctor Dashboard</h2>
                <p class="text-muted fs-5 mb-0">Overview of your practice.</p>
            </div>
            <div>
                <span class="hospital-badge"><i class="bi bi-building me-1"></i> City General Hospital</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="stat-icon" style="color: var(--primary-blue);"><i class="bi bi-people"></i></div>
                    <div class="stat-number">142</div>
                    <h5 class="fw-bold text-muted">Total Patients</h5>
                    <p class="small text-muted mb-4 mt-2">Active records under your care.</p>
                    <button class="btn btn-outline-primary w-100 mt-auto" style="border-radius: 10px; font-weight: 600;">View Directory</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="stat-icon" style="color: var(--secondary-green);"><i class="bi bi-calendar-event"></i></div>
                    <div class="stat-number">8</div>
                    <h5 class="fw-bold text-muted">Appointments Today</h5>
                    <p class="small text-muted mb-4 mt-2">Next appointment in 30 mins.</p>
                    <button class="btn btn-success w-100 mt-auto" style="border-radius: 10px; font-weight: 600;" onclick="location.href='rendezvous.php'">View Schedule</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="stat-icon" style="color: #ffc107;"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number fs-3 mt-3 mb-2" style="color: var(--secondary-green);">Available</div>
                    <h5 class="fw-bold text-muted mt-2">Status</h5>
                    <p class="small text-muted mb-4 mt-2">Currently accepting walk-ins.</p>
                    <button class="btn btn-outline-warning text-dark w-100 mt-auto" style="border-radius: 10px; font-weight: 600;">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
