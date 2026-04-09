<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-blue: #0d6efd; --bg-light: #f8f9fa; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; }
        
        /* Sidebar Styling */
        .sidebar {
            position: fixed; top: 0; bottom: 0; left: 0; width: 260px;
            background-color: white; box-shadow: 2px 0 15px rgba(0,0,0,0.05);
            z-index: 1000; display: flex; flex-direction: column; padding: 25px 0;
        }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .sidebar-brand { font-weight: 700; color: var(--primary-blue); font-size: 1.5rem; padding: 0 25px; margin-bottom: 40px; display: block; text-decoration: none;}
        .sidebar .nav-link {
            color: #6c757d; padding: 12px 25px; border-radius: 0 25px 25px 0; margin-right: 20px; font-weight: 500; transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #e9f2ff; color: var(--primary-blue);
        }
        
        /* Cards */
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,.05); background: white; transition: transform 0.2s;}
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,.1);}
        .stat-card { border-radius: 15px; padding: 25px; border: none; }
        .icon-box { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 15px;}
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item">
                <a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-1x2 me-2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-person me-2"></i> Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="rendezvous.php"><i class="bi bi-calendar-event me-2"></i> Appointments</a>
            </li>
        </ul>
        <ul class="nav flex-column mt-auto">
            <li class="nav-item px-4 mb-3"><hr class="text-muted"></li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="login.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="mb-5 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold" style="color: #2b3452;">Doctor Dashboard</h2>
                <p class="text-muted fs-5">Overview of your practice.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-outline-success rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-circle-fill me-2" style="font-size: 0.6rem;"></i> <span id="availabilityStatus">Available Today</span>
                    </button>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item text-success" href="#" onclick="document.getElementById('availabilityStatus').innerText='Available Today'"><i class="bi bi-circle-fill me-2" style="font-size: 0.6rem;"></i> Available Today</a></li>
                        <li><a class="dropdown-item text-warning" href="#" onclick="document.getElementById('availabilityStatus').innerText='Busy'"><i class="bi bi-circle-fill me-2" style="font-size: 0.6rem;"></i> Busy</a></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="document.getElementById('availabilityStatus').innerText='Unavailable'"><i class="bi bi-circle-fill me-2" style="font-size: 0.6rem;"></i> Unavailable</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="icon-box" style="background-color: #e9f2ff; color: var(--primary-blue);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-1">1,240</h3>
                    <p class="text-muted mb-0">Total Patients</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="icon-box" style="background-color: #d1e7dd; color: #198754;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-1">12</h3>
                    <p class="text-muted mb-0">Appointments Today</p>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mb-4" style="color: #2b3452;">Quick Actions</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div class="icon-box bg-light mx-auto"><i class="bi bi-journal-medical text-secondary"></i></div>
                    <h5 class="fw-bold">Patient Directory</h5>
                    <p class="text-muted small">View patient records and history.</p>
                    <button class="btn btn-outline-primary mt-auto rounded-pill w-100">View Directory</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100" onclick="location.href='rendezvous.php'">
                    <div class="icon-box" style="background-color: #e9f2ff; color: var(--primary-blue); margin-left: auto; margin-right: auto;"><i class="bi bi-calendar2-week"></i></div>
                    <h5 class="fw-bold">My Appointments</h5>
                    <p class="text-muted small">Manage upcoming consultations.</p>
                    <button class="btn btn-primary mt-auto rounded-pill w-100">View Schedule</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div class="icon-box" style="background-color: #fff3cd; color: #ffc107; margin-left: auto; margin-right: auto;"><i class="bi bi-clock"></i></div>
                    <h5 class="fw-bold">Time Settings</h5>
                    <p class="text-muted small">Set your working hours and days off.</p>
                    <button class="btn btn-outline-secondary mt-auto rounded-pill w-100">Edit Hours</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
