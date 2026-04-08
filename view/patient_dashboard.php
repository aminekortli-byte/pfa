<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Patient Dashboard</title>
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
        .icon-circle {
            width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px auto;
        }
        .btn-custom { border-radius: 10px; font-weight: 600; padding: 10px 20px; }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
        <div class="nav flex-column mb-auto">
            <a href="patient_dashboard.php" class="nav-link active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="search_doctors.php" class="nav-link"><i class="bi bi-search"></i> Find Doctors</a>
            <a href="#" class="nav-link"><i class="bi bi-calendar-check-fill"></i> My Appointments</a>
            <a href="#" class="nav-link"><i class="bi bi-person-fill"></i> Profile</a>
            <a href="chatbot.php" class="nav-link"><i class="bi bi-robot"></i> AI Assistant</a>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <a href="login.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="mb-5">
            <h2 class="fw-bold" style="color: #2b3452;">Hello, Patient! 💚</h2>
            <p class="text-muted fs-5">How can we help you today?</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle" style="background-color: #e9f2ff; color: var(--primary-blue);">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-bold">Find a Doctor</h5>
                    <p class="text-muted small mb-4">Search our network for the best medical professionals.</p>
                    <button class="btn btn-primary btn-custom mt-auto" onclick="location.href='search_doctors.php'">Search Doctors</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle" style="background-color: #d1e7dd; color: #198754;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold">Appointments</h5>
                    <p class="text-muted small mb-4">View your upcoming visits or schedule a new one.</p>
                    <button class="btn btn-success btn-custom mt-auto" onclick="location.href='rendezvous.php'">My Appointments</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle" style="background-color: #cff4fc; color: #0dcaf0;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <h5 class="fw-bold">AI Chatbot</h5>
                    <p class="text-muted small mb-4">Have questions? Get an instant response.</p>
                    <button class="btn btn-info text-white btn-custom mt-auto" onclick="location.href='chatbot.php'">Start Chat</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
