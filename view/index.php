<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        .hero-section {
            padding: 160px 0 100px 0;
            position: relative;
        }
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <!-- Background Blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <nav class="navbar navbar-expand-lg glass-panel fixed-top px-3">
        <div class="container">
            <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="index.php">
                <i class="bi bi-heart-pulse-fill text-primary" style="font-size: 1.8rem;"></i> <span style="font-size: 1.5rem;">Sahtek</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navItems">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navItems">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-dark px-3" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-dark px-3" href="search_doctors.php">Find Doctor</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary rounded-pill px-4 ms-lg-3" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary rounded-pill px-4 shadow-sm" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 animate-slide-up">
                    <h1 class="hero-title brand-text">Premium Healthcare,<br><span class="text-primary">Simplified.</span></h1>
                    <p class="fs-4 text-muted mb-5">Connect with Tunisia's top-rated medical professionals, book appointments, and manage your health seamlessly securely.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="search_doctors.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow"><i class="bi bi-search me-2"></i>Find a Specialist</a>
                        <a href="register.php" class="btn btn-outline-primary btn-lg rounded-pill px-5 bg-white">Join Now</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="position-relative">
                        <div class="position-absolute top-0 end-0 glass-card p-3 d-flex align-items-center gap-3 animate-slide-up" style="animation-delay: 0.6s; z-index:2; margin-top:-20px; margin-right:-20px; border-radius:20px;">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px;"><i class="bi bi-shield-check"></i></div>
                            <div class="text-start">
                                <h6 class="mb-0 fw-bold">Verified Doctors</h6>
                                <small class="text-muted">100% Certified</small>
                            </div>
                        </div>
                        <img src="https://images.unsplash.com/photo-1576091160550-2173ff9e5ee5?auto=format&fit=crop&w=600&q=80" alt="Medical Team" class="img-fluid rounded-4 shadow-lg" style="object-fit: cover; height: 500px; width: 100%; border: 8px solid white;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 mt-5">
        <div class="container">
            <div class="text-center mb-5 animate-slide-up">
                <h2 class="fw-bold brand-text" style="font-size: 2.5rem;">Our Services</h2>
                <p class="text-muted fs-5">Comprehensive digital care designed around you</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="glass-card p-5 text-center h-100">
                        <div class="mx-auto mb-4" style="width:80px;height:80px;background:rgba(45,212,191,0.15);color:var(--fresh-mint);border-radius:25px;display:flex;align-items:center;justify-content:center;font-size:2.5rem;"><i class="bi bi-calendar-check"></i></div>
                        <h4 class="fw-bold brand-text">Instant Booking</h4>
                        <p class="text-muted mt-3">Schedule appointments with ease. Choose your preferred doctor, date, and bypass waiting rooms.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="glass-card p-5 text-center h-100">
                        <div class="mx-auto mb-4" style="width:80px;height:80px;background:rgba(255,179,71,0.15);color:var(--warm-accent);border-radius:25px;display:flex;align-items:center;justify-content:center;font-size:2.5rem;"><i class="bi bi-hospital"></i></div>
                        <h4 class="fw-bold brand-text">Top Clinics</h4>
                        <p class="text-muted mt-3">We partner with leading hospitals to ensure you get the best medical facilities in the region.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="glass-card p-5 text-center h-100">
                        <div class="mx-auto mb-4" style="width:80px;height:80px;background:rgba(11,59,95,0.1);color:var(--deep-medical);border-radius:25px;display:flex;align-items:center;justify-content:center;font-size:2.5rem;"><i class="bi bi-robot"></i></div>
                        <h4 class="fw-bold brand-text">AI Assistant</h4>
                        <p class="text-muted mt-3">Got a quick question? Our integrated AI chatbot evaluates symptoms 24/7 before your visit.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="mt-5 glass-panel border-start-0 border-end-0 border-bottom-0 py-5">
        <div class="container text-center">
            <h4 class="fw-bold brand-text text-primary mb-3 d-flex align-items-center justify-content-center gap-2"><i class="bi bi-heart-pulse-fill"></i> Sahtek</h4>
            <p class="text-muted mb-0">&copy; 2026 Medical Platform Project. Premium UI Concept.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
