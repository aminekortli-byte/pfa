<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Patient Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-blue: #0d6efd; --secondary-green: #198754; --bg-light: #f8f9fa; }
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
        
        /* Dashboard Icons */
        .icon-circle { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; text-align: center; margin-left: auto; margin-right: auto;}
        .bg-light-primary { background-color: #e9f2ff; color: var(--primary-blue); }
        .bg-light-success { background-color: #d1e7dd; color: var(--secondary-green); }
        .bg-light-info { background-color: #cff4fc; color: #0dcaf0; }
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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold" style="color: #2b3452;">Hello, Patient! 💚</h2>
                <p class="text-muted fs-5">How are you feeling today?</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-light rounded-circle position-relative" href="notifications.php" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle bg-light-primary"><i class="bi bi-search"></i></div>
                    <h5 class="fw-bold">Search Doctors</h5>
                    <p class="text-muted small">Find the best specialist near you and book an appointment.</p>
                    <a href="search_doctors.php" class="btn btn-outline-primary mt-auto rounded-pill w-100">Find a Doctor</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle bg-light-success"><i class="bi bi-calendar-check"></i></div>
                    <h5 class="fw-bold">My Appointments</h5>
                    <p class="text-muted small">View your upcoming visits and medical history.</p>
                    <a href="rendezvous.php" class="btn btn-success mt-auto rounded-pill w-100">Manage Appointments</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle bg-light-info text-primary"><i class="bi bi-robot"></i></div>
                    <h5 class="fw-bold">AI Chatbot</h5>
                    <p class="text-muted small">Get instant answers to your health-related questions.</p>
                    <a href="chatbot.php" class="btn btn-info text-white mt-auto rounded-pill w-100">Start Chat</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
