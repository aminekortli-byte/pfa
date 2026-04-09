<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Patient Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); transition: transform 0.2s; cursor: pointer; }
        .card:hover { transform: translateY(-5px); }
        .icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px auto; }
        .bg-light-primary { background-color: #e9f2ff; color: var(--primary-blue); }
        .bg-light-success { background-color: #d1e7dd; color: #198754; }
        .bg-light-info { background-color: #cff4fc; color: #0dcaf0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold" href="dashboard.php">MedicalApp</a>
            <div class="d-flex align-items-center">
                <a class="nav-link me-4 position-relative" href="notifications.php">
                    🔔 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">1</span>
                </a>
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container">
        <div class="mb-5">
            <h2 class="fw-bold">Hello, Patient! 💚</h2>
            <p class="text-muted fs-5">How are you feeling today?</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center">
                    <div class="icon-circle bg-light-primary">👤</div>
                    <h5 class="fw-bold">My Profile</h5>
                    <p class="text-muted small">Update your personal information and medical history.</p>
                    <button class="btn btn-outline-primary mt-auto rounded-pill">View Profile</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='rendezvous.php'">
                    <div class="icon-circle bg-light-success">📅</div>
                    <h5 class="fw-bold">My Appointments</h5>
                    <p class="text-muted small">Book an appointment or view upcoming ones.</p>
                    <button class="btn btn-success mt-auto rounded-pill">Book Appointment</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 text-center" onclick="location.href='chatbot.php'">
                    <div class="icon-circle bg-light-info">🤖</div>
                    <h5 class="fw-bold">AI Chatbot</h5>
                    <p class="text-muted small">Get instant answers to your medical questions.</p>
                    <button class="btn btn-info text-white mt-auto rounded-pill">Start Chat</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // TODO: connect to backend to dynamically load patient info
    </script>
</body>
</html>
