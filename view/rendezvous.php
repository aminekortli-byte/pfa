<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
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
            <a class="navbar-brand fw-bold brand-text d-flex align-items-center gap-2" href="patient_dashboard.php">
                <i class="bi bi-heart-pulse-fill text-primary"></i> Sahtek
            </a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-light rounded-circle position-relative p-2" href="notifications.php" style="background: rgba(255,255,255,0.8);">
                    <i class="bi bi-bell text-secondary"></i>
                </a>
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 120px;"></div>

    <div class="container pb-5">
        <div class="mb-5 text-center animate-slide-up">
            <h2 class="fw-bold brand-text" style="font-size: 2.5rem;">Book an Appointment</h2>
            <p class="text-muted fs-5">Schedule a consultation with our top specialists instantly.</p>
        </div>

        <div class="glass-card p-5 mb-5 animate-slide-up" style="animation-delay: 0.1s;">
            <form onsubmit="bookAppointment(event)">
                <div class="row g-4">
                    <div class="col-md-5">
                        <label for="doctorSelect" class="form-label fw-bold brand-text">Select Specialist</label>
                        <select class="form-select bg-light border-0 py-3" id="doctorSelect" required>
                            <option value="">Choose a doctor...</option>
                            <option value="1">Dr. Amira Trabelsi (Cardiology)</option>
                            <option value="2">Dr. Youssef Kallel (Dermatology)</option>
                            <option value="3">Dr. Salma Bouaziz (Pediatrics)</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="dateSelect" class="form-label fw-bold brand-text">Select Date & Time</label>
                        <input type="datetime-local" class="form-control bg-light border-0 py-3" id="dateSelect" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 shadow-sm">Confirm Booking</button>
                    </div>
                </div>
            </form>
        </div>

        <h4 class="fw-bold brand-text mb-4 animate-slide-up" style="animation-delay: 0.2s;">Your Appointments</h4>
        <div class="glass-card p-4 animate-slide-up" style="animation-delay: 0.3s;">
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead style="border-bottom: 2px solid rgba(11,59,95,0.05);">
                        <tr>
                            <th class="text-muted fw-bold pb-3">Date & Time</th>
                            <th class="text-muted fw-bold pb-3">Specialist</th>
                            <th class="text-muted fw-bold pb-3">Status</th>
                            <th class="text-end text-muted fw-bold pb-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentsTableBody">
                        <tr style="border-bottom: 1px solid rgba(11,59,95,0.05);">
                            <td class="py-4 fw-medium text-secondary"><i class="bi bi-calendar3 me-2"></i> May 25, 2026 - 14:30 PM</td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-circle" style="width: 40px; height: 40px; overflow: hidden;">
                                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=100&q=80" alt="Doctor" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <span class="fw-bold brand-text">Dr. Amira Trabelsi</span>
                                </div>
                            </td>
                            <td class="py-4"><span class="badge py-2 px-3 rounded-pill" style="background-color: var(--warm-accent); color: white;">Pending Validation</span></td>
                            <td class="py-4 text-end"><button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="showModal('Appointment Cancelled')">Cancel</button></td>
                        </tr>
                        <tr>
                            <td class="py-4 fw-medium text-secondary"><i class="bi bi-calendar3 me-2"></i> Tomorrow - 10:00 AM</td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-circle" style="width: 40px; height: 40px; overflow: hidden;">
                                        <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=100&q=80" alt="Doctor" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <span class="fw-bold brand-text">Dr. Youssef Kallel</span>
                                </div>
                            </td>
                            <td class="py-4"><span class="badge py-2 px-3 rounded-pill bg-success">Confirmed</span></td>
                            <td class="py-4 text-end"><button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>Cancel</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Custom Success Modal -->
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon" style="background: rgba(45, 212, 191, 0.2); color: var(--fresh-mint);"><i class="bi bi-check2-circle"></i></div>
            <h4 class="fw-bold brand-text mb-3">Booking Requested!</h4>
            <p class="text-muted mb-4" id="modalMessage">Your appointment request has been sent successfully to the doctor for validation.</p>
            <button class="btn btn-primary px-5 rounded-pill" onclick="closeModal()">My Appointments</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bookAppointment(e) {
            e.preventDefault();
            document.getElementById('modalMessage').innerText = "Your appointment request has been sent successfully to the doctor for validation.";
            document.getElementById('successModal').classList.add('show');
            e.target.reset();
        }
        
        function showModal(msg) {
            document.getElementById('modalMessage').innerText = msg;
            document.getElementById('successModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
    </script>
</body>
</html>
