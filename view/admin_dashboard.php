<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --primary-blue: #0d6efd; --bg-light: #f8f9fa; }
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
        
        /* Cards & Tables */
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,.05); background: white; }
        .table th { border-top: none; background-color: white; color: #6c757d; font-weight: 600; padding: 15px; border-bottom: 2px solid #f0f0f0;}
        .table td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #f0f0f0;}
        
        /* Roles Badges */
        .badge.admin { background-color: #ffe5e5; color: #dc3545; }
        .badge.patient { background-color: #e9f2ff; color: #0d6efd; }
        .badge.doctor { background-color: #d1e7dd; color: #198754; }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #2b3452;">Admin Panel</h2>
                <p class="text-muted">Manage system users and their roles.</p>
            </div>
            <button class="btn btn-primary rounded-pill px-4" onclick="loadUsers()"><i class="bi bi-arrow-clockwise me-2"></i> Refresh</button>
        </div>

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td><span class="text-muted fw-medium">#1042</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">JD</div>
                                    <span class="fw-medium">Jane Doe</span>
                                </div>
                            </td>
                            <td class="text-muted">jane@example.com</td>
                            <td><span class="badge doctor px-3 py-2 rounded-pill"><i class="bi bi-heart-pulse me-1"></i> Doctor</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'patient')">Make Patient</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-outline-danger ms-2 rounded-pill px-3" onclick="deleteUser(1042)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="text-muted fw-medium">#1043</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">JS</div>
                                    <span class="fw-medium">John Smith</span>
                                </div>
                            </td>
                            <td class="text-muted">john@example.com</td>
                            <td><span class="badge patient px-3 py-2 rounded-pill"><i class="bi bi-person me-1"></i> Patient</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'doctor')">Make Doctor</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-outline-danger ms-2 rounded-pill px-3" onclick="deleteUser(1043)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="text-muted fw-medium">#1001</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">SA</div>
                                    <span class="fw-medium">System Admin</span>
                                </div>
                            </td>
                            <td class="text-muted">admin@medicalapp.com</td>
                            <td><span class="badge admin px-3 py-2 rounded-pill"><i class="bi bi-shield-lock me-1"></i> Admin</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown" disabled>
                                        Action
                                    </button>
                                </div>
                                <button class="btn btn-sm btn-outline-danger ms-2 rounded-pill px-3" disabled><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadUsers() { console.log("Fetching users from backend..."); }
        function deleteUser(id) { if(confirm("Are you sure you want to delete user " + id + "?")) { console.log("Deleting user", id); } }
        function updateRole(id, role) { console.log("Updating role for user", id, "to", role); }
    </script>
</body>
</html>
