<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Welcome</title>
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
        .hero-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #ffffff 0%, #e9f2ff 100%);
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: #2b3452;
            margin-bottom: 20px;
        }
        .hero-subtitle {
            font-size: 1.25rem;
            color: #6c757d;
            margin-bottom: 30px;
        }
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 4px 20px rgba(0,0,0,.05); 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
            background-color: white;
        }
        .card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(0,0,0,.1);
        }
        .service-icon {
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 15px;
            background: #e9f2ff;
            width: 80px;
            height: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        .btn-primary {
            background-color: var(--primary-blue);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-outline-primary {
            border-width: 2px;
            padding: 10px 28px;
            border-radius: 10px;
            font-weight: 600;
        }
        footer {
            background-color: white;
            padding: 40px 0;
            border-top: 1px solid #eaeaea;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navItems">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navItems">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="search_doctors.php">Find Doctor</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Your Health,<br>Our Priority</h1>
                    <p class="hero-subtitle">Connect with top-rated medical professionals, book appointments, and manage your health seamlessly with MedicalApp.</p>
                    <div class="d-flex gap-3">
                        <a href="search_doctors.php" class="btn btn-primary btn-lg"><i class="bi bi-search me-2"></i>Find a Doctor</a>
                        <a href="register.php" class="btn btn-outline-primary btn-lg">Join Now</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                    <img src="https://images.unsplash.com/photo-1576091160550-2173ff9e5ee5?auto=format&fit=crop&w=600&q=80" alt="Medical Team" class="img-fluid rounded-4 shadow-lg" style="object-fit: cover; height: 400px; width: 100%;">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #2b3452;">Our Services</h2>
                <p class="text-muted">Comprehensive care designed around you</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card p-4 text-center h-100">
                        <div class="service-icon mx-auto"><i class="bi bi-calendar-check"></i></div>
                        <h4 class="fw-bold">Easy Booking</h4>
                        <p class="text-muted">Schedule appointments with ease. Choose your preferred doctor, date, and time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 text-center h-100">
                        <div class="service-icon mx-auto" style="background: #d1e7dd; color: var(--secondary-green);"><i class="bi bi-hospital"></i></div>
                        <h4 class="fw-bold">Top Hospitals</h4>
                        <p class="text-muted">We partner with leading hospitals to ensure you get the best medical facilities.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 text-center h-100">
                        <div class="service-icon mx-auto" style="background: #cff4fc; color: #0dcaf0;"><i class="bi bi-robot"></i></div>
                        <h4 class="fw-bold">AI Assistant</h4>
                        <p class="text-muted">Got a quick question? Our AI chatbot is available 24/7 for health inquiries.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold" style="color: #2b3452;">Featured Doctors</h2>
                    <p class="text-muted mb-0">Meet our top-rated specialists</p>
                </div>
                <a href="search_doctors.php" class="btn btn-outline-primary">View All</a>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card h-100 text-center p-3">
                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5 class="fw-bold mb-1">Dr. Sarah Jenkins</h5>
                        <p class="text-primary fw-medium small mb-1"><i class="bi bi-heart-pulse"></i> Cardiology</p>
                        <p class="text-muted small"><i class="bi bi-building"></i> City General Hospital</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 text-center p-3">
                        <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5 class="fw-bold mb-1">Dr. Mark Lee</h5>
                        <p class="text-primary fw-medium small mb-1"><i class="bi bi-bandaid"></i> Pediatrics</p>
                        <p class="text-muted small"><i class="bi bi-building"></i> Sunrise Medical Center</p>
                    </div>
                </div>
                <!-- More doctors can scale out here -->
            </div>
        </div>
    </section>

    <footer class="mt-5">
        <div class="container text-center">
            <h4 class="fw-bold text-primary mb-3"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</h4>
            <p class="text-muted mb-0">&copy; 2026 MedicalApp. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
