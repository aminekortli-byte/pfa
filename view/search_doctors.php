<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Doctors | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        .search-hero {
            padding: 140px 0 60px 0;
            position: relative;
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

    <nav class="navbar navbar-expand-lg glass-panel fixed-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="index.php">
                <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
            </a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-outline-primary rounded-pill px-4" href="patient_dashboard.php">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="search-hero text-center animate-slide-up">
        <div class="container">
            <h1 class="fw-bold brand-text mb-3" style="font-size: 3.5rem;">Find Your Specialist</h1>
            <p class="fs-5 text-muted">Connect with the best medical experts in your region.</p>
        </div>
    </div>

    <div class="container position-relative" style="z-index: 10; margin-bottom: 80px;">
        <div class="glass-card p-4 animate-slide-up" style="animation-delay: 0.2s;">
            <form class="row g-3">
                <div class="col-md-12 mb-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-4"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 rounded-end-pill py-3" placeholder="Search by name, specialty, or condition...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-light border-0 py-3">
                        <option selected>Category / Specialty</option>
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Pediatrics</option>
                        <option>Orthopedics</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-light border-0 py-3">
                        <option selected>Region</option>
                        <option>Tunis</option>
                        <option>Sfax</option>
                        <option>Sousse</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select bg-light border-0 py-3">
                        <option selected>Hospital / Clinic</option>
                        <option>Clinique Pasteur</option>
                        <option>Clinique Les Jasmins</option>
                        <option>Polyclinique El Menzah</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100 py-3 shadow-sm" type="button"><i class="bi bi-funnel me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container mb-5 pb-5">
        <div class="mb-4">
            <h4 class="fw-bold brand-text">Featured Specialists</h4>
        </div>
        <div class="row g-4">
            <!-- Doctor Item -->
            <div class="col-lg-6 animate-slide-up" style="animation-delay: 0.3s;">
                <div class="glass-card p-4 d-flex align-items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle shadow-sm" style="width: 110px; height: 110px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold brand-text mb-1 d-flex align-items-center gap-2">Dr. Amira Trabelsi <i class="bi bi-patch-check-fill text-primary fs-6"></i></h5>
                                <p class="fw-medium small mb-1" style="color: var(--fresh-mint);"><i class="bi bi-heart-pulse"></i> Cardiology</p>
                            </div>
                            <span class="badge py-2 px-3 rounded-pill" style="background: rgba(45,212,191,0.1); color: #1bb3a0;"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Available Today</span>
                        </div>
                        <div class="mb-3 mt-3">
                            <span class="badge bg-light text-dark fw-normal px-3 py-2 rounded-pill"><i class="bi bi-building text-muted me-1"></i> Clinique Pasteur, Tunis</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="doctor_profile.php?id=1" class="btn btn-outline-primary btn-sm rounded-pill px-4">View Profile</a>
                            <a href="rendezvous.php?doc_id=1" class="btn btn-primary btn-sm rounded-pill px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Item -->
            <div class="col-lg-6 animate-slide-up" style="animation-delay: 0.4s;">
                <div class="glass-card p-4 d-flex align-items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle shadow-sm" style="width: 110px; height: 110px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold brand-text mb-1">Dr. Youssef Kallel</h5>
                                <p class="text-primary fw-medium small mb-1"><i class="bi bi-bandaid"></i> Pediatrics</p>
                            </div>
                            <span class="badge py-2 px-3 rounded-pill" style="background: rgba(11, 59, 95, 0.1); color: var(--deep-medical);"><i class="bi bi-clock me-1"></i> Next wk</span>
                        </div>
                        <div class="mb-3 mt-3">
                            <span class="badge bg-light text-dark fw-normal px-3 py-2 rounded-pill"><i class="bi bi-building text-muted me-1"></i> Polyclinique El Menzah</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="doctor_profile.php?id=2" class="btn btn-outline-primary btn-sm rounded-pill px-4">View Profile</a>
                            <a href="rendezvous.php?doc_id=2" class="btn btn-primary btn-sm rounded-pill px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Doctor Item -->
            <div class="col-lg-6 animate-slide-up" style="animation-delay: 0.5s;">
                <div class="glass-card p-4 d-flex align-items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1594824436998-0522c06adbb3?auto=format&fit=crop&w=200&q=80" alt="Doctor" class="rounded-circle shadow-sm" style="width: 110px; height: 110px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold brand-text mb-1">Dr. Salma Bouaziz</h5>
                                <p class="text-primary fw-medium small mb-1"><i class="bi bi-eye"></i> Ophthalmology</p>
                            </div>
                            <span class="badge py-2 px-3 rounded-pill" style="background: rgba(45,212,191,0.1); color: #1bb3a0;"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Available Today</span>
                        </div>
                        <div class="mb-3 mt-3">
                            <span class="badge bg-light text-dark fw-normal px-3 py-2 rounded-pill"><i class="bi bi-building text-muted me-1"></i> Clinique Les Jasmins</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="doctor_profile.php?id=3" class="btn btn-outline-primary btn-sm rounded-pill px-4">View Profile</a>
                            <a href="rendezvous.php?doc_id=3" class="btn btn-primary btn-sm rounded-pill px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
