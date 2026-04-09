<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); transition: transform 0.2s; cursor: pointer; }
        .card:hover { transform: translateY(-5px); }
        .icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px auto; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold" href="dashboard.php">MedicalApp</a>
            <div class="d-flex align-items-center">
                <a class="nav-link me-4 position-relative" href="notifications.php">
                    🔔 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">3</span>
                </a>
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container">
        <div class="mb-5">
            <h2 class="fw-bold">Doctor Dashboard</h2>
            <p class="text-muted fs-5">Overview of your practice.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle" style="background-color: #e2e3e5; color: #495057;">👥</div>
                    <h5 class="fw-bold">My Patients</h5>
                    <p class="text-muted small">View patient records and history.</p>
                    <button class="btn btn-outline-secondary mt-auto rounded-pill">View Directory</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='rendezvous.php'">
                    <div class="icon-circle" style="background-color: #d1e7dd; color: #198754;">📅</div>
                    <h5 class="fw-bold">My Appointments</h5>
                    <p class="text-muted small">Manage upcoming consultations.</p>
                    <button class="btn btn-success mt-auto rounded-pill">View Schedule</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle" style="background-color: #fff3cd; color: #ffc107;">⚙️</div>
                    <h5 class="fw-bold">My Availability</h5>
                    <p class="text-muted small">Set your working hours and days off.</p>
                    <button class="btn btn-warning text-dark mt-auto rounded-pill">Edit Hours</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // TODO: connect to backend to dynamically load doctor stats
    </script>
</body>
</html>
