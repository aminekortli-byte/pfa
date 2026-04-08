<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { 
            --primary-blue: #0d6efd; 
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
        .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,.05); 
            transition: transform 0.2s; 
            cursor: pointer; 
            background: white;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,.1); }
        .role-badge { background-color: #e9f2ff; color: var(--primary-blue); padding: 8px 20px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;}
        .icon-circle {
            width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px auto;
        }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
        <div class="nav flex-column mb-auto">
            <a href="dashboard.php" class="nav-link active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="#" class="nav-link"><i class="bi bi-person-fill"></i> Profile</a>
            <a href="#" class="nav-link"><i class="bi bi-calendar-check-fill"></i> Appointments</a>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <a href="login.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold" style="color: #2b3452;">Welcome back! 👋</h2>
                <p class="text-muted fs-5 mb-0" id="userEmail">user@example.com</p>
            </div>
            <div>
                <span class="role-badge" id="userRole">System User</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='admin_dashboard.php'">
                    <div class="icon-circle" style="background-color: #f8d7da; color: #dc3545;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5 class="fw-bold">Admin Panel</h5>
                    <p class="text-muted small">Manage users, roles, and system settings.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='patient_dashboard.php'">
                    <div class="icon-circle" style="background-color: #cff4fc; color: #0dcaf0;">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <h5 class="fw-bold">Patient Dashboard</h5>
                    <p class="text-muted small">View appointments and access the chatbot.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='doctor_dashboard.php'">
                    <div class="icon-circle" style="background-color: #d1e7dd; color: #198754;">
                        <i class="bi bi-capsule"></i>
                    </div>
                    <h5 class="fw-bold">Doctor Dashboard</h5>
                    <p class="text-muted small">Manage patients and your schedule.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
