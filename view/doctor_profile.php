<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Doctor Profile</title>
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
        .profile-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0a58ca 100%);
            margin-top: 76px; /* navbar height offset */
            padding: 80px 0 60px 0;
            color: white;
        }
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            border: none;
            margin-top: -50px;
            padding: 40px;
        }
        .doctor-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
            margin-top: -90px;
        }
        .info-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .info-value {
            font-weight: 500;
            color: #2b3452;
            font-size: 1.1rem;
        }
        .btn-primary {
            border-radius: 10px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .hospital-badge {
            background-color: #e9f2ff;
            color: var(--primary-blue);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 600;
            display: inline-block;
        }
        .availability-badge {
            background-color: #d1e7dd;
            color: var(--secondary-green);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-outline-primary" href="search_doctors.php"><i class="bi bi-arrow-left me-2"></i>Back to Search</a>
            </div>
        </div>
    </nav>

    <div class="profile-header">
        <div class="container">
            <!-- Header Background space -->
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card text-center">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=400&q=80" alt="Doctor" class="rounded-circle doctor-img mb-4">
                    
                    <h2 class="fw-bold mb-1" style="color: #2b3452;">Dr. Sarah Jenkins</h2>
                    <p class="text-primary fw-medium fs-5 mb-3"><i class="bi bi-heart-pulse"></i> Cardiology Specialist</p>

                    <div class="mb-4">
                        <span class="hospital-badge mx-2"><i class="bi bi-building me-1"></i> City General Hospital</span>
                        <span class="availability-badge mx-2"><i class="bi bi-calendar-check me-1"></i> Accepting Patients</span>
                    </div>

                    <hr class="my-4" style="opacity: 0.1;">

                    <div class="row text-start mb-4 g-4">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-envelope text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="info-label">Email Address</div>
                                    <div class="info-value">sarah.jenkins@cityhospital.com</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-telephone text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="info-label">Phone Number</div>
                                    <div class="info-value">+1 (555) 123-4567</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-mortarboard text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="info-label">Education</div>
                                    <div class="info-value">MD, Harvard Medical School</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-clock text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="info-label">Working Hours</div>
                                    <div class="info-value">Mon-Fri, 9:00 AM - 5:00 PM</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <a href="rendezvous.php?doc_id=1" class="btn btn-primary btn-lg shadow-sm"><i class="bi bi-calendar-plus me-2"></i> Book Appointment Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
