<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalApp - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f0f4f8; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 2rem 0; }
        .register-card { width: 100%; max-width: 450px; padding: 2.5rem; border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,.08); background: white; }
    </style>
</head>
<body>
    <div class="register-card text-center">
        <h3 class="fw-bold mb-4 text-primary">Create Account</h3>
        <form onsubmit="handleRegister(event)">
            <div class="form-floating mb-3 text-start">
                <input type="text" class="form-control" id="nameInput" placeholder="John Doe" required>
                <label for="nameInput">Full Name</label>
            </div>
            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control" id="emailInput" placeholder="name@example.com" required>
                <label for="emailInput">Email address</label>
            </div>
            <div class="form-floating mb-3 text-start">
                <input type="password" class="form-control" id="passwordInput" placeholder="Password" required>
                <label for="passwordInput">Password</label>
            </div>
            <div class="form-floating mb-4 text-start">
                <select class="form-select" id="roleSelect" aria-label="Select Role" required>
                    <option value="" selected disabled>Choose your role...</option>
                    <option value="patient">Patient</option>
                    <option value="doctor">Doctor</option>
                </select>
                <label for="roleSelect">I am a...</label>
            </div>
            <button class="btn btn-primary w-100 py-2 mb-3 rounded-pill" type="submit">Register</button>
            <p class="text-muted mb-0">Already have an account? <a href="login.php" class="text-decoration-none">Sign in here</a></p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleRegister(event) {
            event.preventDefault();
            // TODO: connect to backend to save user (fetch POST request)
            window.location.href = 'login.php';
        }
    </script>
</body>
</html>
