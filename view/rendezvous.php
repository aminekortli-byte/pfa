<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold" href="dashboard.php">MedicalApp</a>
            <div class="d-flex align-items-center">
                <a class="nav-link me-4" href="notifications.php">🔔 Notifications</a>
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container">
        <div class="mb-4">
            <h2 class="fw-bold">Book a Rendezvous</h2>
            <p class="text-muted">Schedule an appointment with a specialist.</p>
        </div>

        <div class="card p-4 mb-5">
            <form onsubmit="bookAppointment(event)">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="doctorSelect" class="form-label">Select Doctor</label>
                        <select class="form-select" id="doctorSelect" required>
                            <option value="">Choose a doctor...</option>
                            <option value="1">Dr. Smith (Cardiologist)</option>
                            <option value="2">Dr. Doe (Dermatologist)</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="dateSelect" class="form-label">Select Date & Time</label>
                        <input type="datetime-local" class="form-control" id="dateSelect" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Submit</button>
                    </div>
                </div>
            </form>
        </div>

        <h4 class="fw-bold mb-3">Your Appointments</h4>
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Doctor</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentsTableBody">
                        <!-- Mock Data -->
                        <tr>
                            <td>May 20, 2026 - 10:00 AM</td>
                            <td>Dr. Smith</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td><button class="btn btn-sm btn-outline-danger rounded-pill">Cancel</button></td>
                        </tr>
                        <tr>
                            <td>May 10, 2026 - 02:30 PM</td>
                            <td>Dr. Doe</td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td><button class="btn btn-sm btn-outline-secondary rounded-pill" disabled>Cancel</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bookAppointment(e) {
            e.preventDefault();
            const doctor = document.getElementById('doctorSelect').value;
            const date = document.getElementById('dateSelect').value;
            console.log("Booking for doctor", doctor, "on", date);
            
            // TODO: submit to backend via fetch POST
            alert("Appointment request submitted successfully!");
            e.target.reset();
        }
        
        // TODO: fetch appointments from backend and populate the table dynamically
    </script>
</body>
</html>
