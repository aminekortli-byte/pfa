<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f0f4f8; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,.08); background: white; }
        .brand-icon { width: 64px; height: 64px; color: var(--primary-blue); margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-heart-pulse-fill brand-icon" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M1.475 9C2.702 10.84 4.779 12.871 8 15c3.221-2.129 5.298-4.16 6.525-6H12a.5.5 0 0 1-.464-.314l-1.457-3.642-1.598 5.593a.5.5 0 0 1-.945.049L5.889 6.568l-1.473 2.21A.5.5 0 0 1 4 9H1.475Z"/>
            <path fill-rule="evenodd" d="M.88 8C-2.427 1.68 4.41-2 7.823 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C11.59-2 18.426 1.68 15.12 8h-2.783l-1.874-4.686a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8H.88Z"/>
        </svg>
        <h3 class="fw-bold mb-4">Welcome Back</h3>
        <form onsubmit="handleLogin(event)">
            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control" id="emailInput" placeholder="name@example.com" required>
                <label for="emailInput">Email address</label>
            </div>
            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control" id="passwordInput" placeholder="Password" required>
                <label for="passwordInput">Password</label>
            </div>
            <button class="btn btn-primary w-100 py-2 mb-3 rounded-pill" type="submit">Sign In</button>
            <p class="text-muted mb-0">Don't have an account? <a href="register.php" class="text-decoration-none">Register here</a></p>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleLogin(event) {
            event.preventDefault();
            // TODO: connect to backend for authentication (fetch API)
            // Example redirect after successful login
            window.location.href = 'dashboard.php';
        }
    </script>
</body>
</html>
