<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); transition: transform 0.2s; cursor: pointer; }
        .card:hover { transform: translateY(-5px); }
        .role-badge { background-color: #e9f2ff; color: var(--primary-blue); padding: 5px 15px; border-radius: 20px; font-weight: 500; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold" href="dashboard.php">MedicalApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center mt-2 mt-lg-0">
                    <a class="nav-link me-4" href="notifications.php">🔔 Notifications</a>
                    <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container">
        <div class="row mb-5 align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold">Welcome back! 👋</h2>
                <p class="text-muted fs-5 mb-0" id="userEmail">user@example.com</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="role-badge" id="userRole">System User</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='admin_dashboard.php'">
                    <div class="display-4 mb-3 text-primary">⚙️</div>
                    <h4 class="fw-bold">Admin Panel</h4>
                    <p class="text-muted">Manage users, roles, and system settings.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='patient_dashboard.php'">
                    <div class="display-4 mb-3" style="color: #198754;">🧑‍⚕️</div>
                    <h4 class="fw-bold">Patient Dashboard</h4>
                    <p class="text-muted">View appointments and access the chatbot.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='doctor_dashboard.php'">
                    <div class="display-4 mb-3 text-info">🩺</div>
                    <h4 class="fw-bold">Doctor Dashboard</h4>
                    <p class="text-muted">Manage patients and your schedule.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // TODO: connect to backend to fetch user details (email, role) dynamicallly
        document.addEventListener('DOMContentLoaded', () => {
            // fetch('/api/user').then(...)
            console.log("Dashboard loaded. Waiting for backend integration.");
        });
    </script>
</body>
</html>
