<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Find Doctors</title>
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
        }
        .navbar { 
            background-color: white; 
            box-shadow: 0 2px 10px rgba(0,0,0,.05); 
        }
        .navbar-brand { 
            font-weight: 700; 
            color: var(--primary-blue) !important; 
            font-size: 1.5rem;
        }
        .search-header {
            background-color: var(--primary-blue);
            color: white;
            padding: 120px 0 60px 0;
            border-radius: 0 0 40px 40px;
            margin-bottom: -40px;
        }
        .filter-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            padding: 25px;
            border: none;
            position: relative;
            z-index: 10;
        }
        .doctor-card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,.05); 
            background-color: white;
            transition: transform 0.2s;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,.1);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: var(--primary-blue);
        }
        .btn-primary {
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
        }
        .hospital-badge {
            background-color: #e9f2ff;
            color: var(--primary-blue);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-outline-primary" href="dashboard.php">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="search-header text-center">
        <div class="container">
            <h1 class="fw-bold mb-3">Find Your Doctor</h1>
            <p class="fs-5 opacity-75">Book appointments with leading medical experts in your area.</p>
        </div>
    </div>

    <div class="container" style="margin-bottom: 60px;">
        <div class="filter-card">
            <form class="row g-3">
                <div class="col-md-12 mb-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" placeholder="Search by doctor name, disease, etc...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option selected>Category / Specialty</option>
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Pediatrics</option>
                        <option>Orthopedics</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option selected>Region</option>
                        <option>New York</option>
                        <option>Los Angeles</option>
                        <option>Chicago</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option selected>Hospital</option>
                        <option>City General Hospital</option>
                        <option>Sunrise Medical Center</option>
                        <option>Mercy Care Clinic</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="button">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <!-- Doctor Item -->
            <div class="col-lg-6">
                <div class="doctor-card p-4 d-flex align-items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-1">Dr. Sarah Jenkins</h5>
                                <p class="text-primary fw-medium small mb-1"><i class="bi bi-heart-pulse"></i> Cardiology</p>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-circle-fill" style="font-size: 8px;"></i> Available Today</span>
                        </div>
                        <div class="mb-3">
                            <span class="hospital-badge"><i class="bi bi-building"></i> City General Hospital</span>
                        </div>
                        <a href="doctor_profile.php?id=1" class="btn btn-outline-primary btn-sm rounded-pill px-4">View Profile</a>
                    </div>
                </div>
            </div>

            <!-- Doctor Item -->
            <div class="col-lg-6">
                <div class="doctor-card p-4 d-flex align-items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-1">Dr. Mark Lee</h5>
                                <p class="text-primary fw-medium small mb-1"><i class="bi bi-bandaid"></i> Pediatrics</p>
                            </div>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-clock"></i> Next wk</span>
                        </div>
                        <div class="mb-3">
                            <span class="hospital-badge"><i class="bi bi-building"></i> Sunrise Medical Center</span>
                        </div>
                        <a href="doctor_profile.php?id=2" class="btn btn-outline-primary btn-sm rounded-pill px-4">View Profile</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
