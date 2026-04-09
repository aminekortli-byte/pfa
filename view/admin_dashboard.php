<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; --danger-red: #dc3545; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); }
        .table th { border-top: none; background-color: #f8f9fa; color: #495057; font-weight: 600; }
        .table td { vertical-align: middle; }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Admin Panel</h2>
            <button class="btn btn-primary rounded-pill" onclick="loadUsers()">↻ Refresh</button>
        </div>

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <!-- Mock Data -->
                        <tr>
                            <td>#1042</td>
                            <td>Jane Doe</td>
                            <td>jane@example.com</td>
                            <td><span class="badge bg-success">Doctor</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Change Role
                                    </button>
                                    <ul class="dropdown-menu shadow-sm">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'patient')">Make Patient</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1042, 'admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-danger ms-2" onclick="deleteUser(1042)">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#1043</td>
                            <td>John Smith</td>
                            <td>john@example.com</td>
                            <td><span class="badge bg-info text-dark">Patient</span></td>
                            <td class="text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Change Role
                                    </button>
                                    <ul class="dropdown-menu shadow-sm">
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'doctor')">Make Doctor</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateRole(1043, 'admin')">Make Admin</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-sm btn-danger ms-2" onclick="deleteUser(1043)">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // TODO: connect to backend to fetch users
        function loadUsers() {
            console.log("Fetching users from backend...");
            // fetch('/api/admin/users').then(...)
        }

        function deleteUser(id) {
            if(confirm("Are you sure you want to delete user " + id + "?")) {
                console.log("Deleting user", id);
                // fetch(`/api/admin/users/${id}`, { method: 'DELETE' }).then(...)
            }
        }

        function updateRole(id, role) {
            console.log("Updating role for user", id, "to", role);
            // fetch(`/api/admin/users/${id}/role`, { method: 'POST', body: JSON.stringify({role}) }).then(...)
        }
    </script>
</body>
</html>
