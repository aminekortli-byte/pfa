<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Admin Dashboard</title>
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
            background: white;
        }
        .table th { border-top: none; background-color: #f8f9fa; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px;}
        .table td { vertical-align: middle; color: #2b3452; font-weight: 500;}
        .badge { padding: 6px 12px; border-radius: 20px; font-weight: 600; }
        .btn-action { border-radius: 8px; padding: 6px 12px; font-size: 0.85rem;}
    </style>
</head>
<body>
    
    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="bi bi-heart-pulse-fill me-2"></i>MedicalApp</a>
        <div class="nav flex-column mb-auto">
            <a href="admin_dashboard.php" class="nav-link active"><i class="bi bi-shield-lock-fill"></i> Admin Panel</a>
            <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-fill"></i> Main Dashboard</a>
            <a href="#" class="nav-link"><i class="bi bi-person-fill"></i> Profile</a>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <a href="login.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: #2b3452;">User Management</h2>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="loadUsers()"><i class="bi bi-arrow-clockwise me-2"></i>Refresh Data</button>
        </div>

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email Request</th>
                            <th>Current Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td class="text-muted">#1042</td>
                            <td>Jane Doe</td>
                            <td>jane@example.com</td>
                            <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Doctor</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-action btn-light dropdown-toggle border" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Role
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'patient')">Set Patient</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'admin')">Set Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-action btn-outline-danger ms-2" onclick="deleteUser(1042)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">#1043</td>
                            <td>John Smith</td>
                            <td>john@example.com</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Patient</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-action btn-light dropdown-toggle border" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Role
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'doctor')">Set Doctor</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'admin')">Set Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-action btn-outline-danger ms-2" onclick="deleteUser(1043)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">#1044</td>
                            <td>Admin Sys</td>
                            <td>admin@medicalapp.com</td>
                            <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Admin</span></td>
                            <td class="text-end">
                                <span class="text-muted small">No actions</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadUsers() { console.log("Fetching users..."); }
        function deleteUser(id) { if(confirm("Delete user " + id + "?")) console.log("Deleting"); }
        function updateRole(id, role) { console.log("Update role", id, role); }
    </script>
</body>
</html>
