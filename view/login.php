<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        body { 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .login-card { 
            width: 100%; 
            max-width: 480px; 
            padding: 3rem; 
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

    <div class="glass-card login-card text-center animate-slide-up">
        <div class="mx-auto mb-4 shadow-sm" style="width: 80px; height: 80px; border-radius: 25px; background: white; color: var(--fresh-mint); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; border: 2px solid rgba(45,212,191,0.2);">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        
        <h3 class="fw-bold brand-text mb-2">Welcome Back</h3>
        <p class="text-muted mb-4 pb-2">Sign in to access your medical dashboard.</p>
        
        <form onsubmit="handleLogin(event)">
            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control bg-light border-0 py-3" id="emailInput" placeholder="name@example.com" style="border-radius:18px;" required>
                <label for="emailInput" class="text-muted px-4">Email address</label>
            </div>
            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control bg-light border-0 py-3" id="passwordInput" placeholder="Password" style="border-radius:18px;" required>
                <label for="passwordInput" class="text-muted px-4">Password</label>
            </div>
            
            <button class="btn btn-primary w-100 py-3 mb-4 rounded-pill shadow-sm" type="submit" style="font-size: 1.1rem;">Sign In securely</button>
            
            <p class="text-muted mb-0">Don't have an account? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create one</a></p>
        </form>
    </div>
    
    <!-- Custom Success Modal -->
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon" style="background: rgba(45, 212, 191, 0.2); color: var(--fresh-mint);"><i class="bi bi-shield-check"></i></div>
            <h4 class="fw-bold brand-text mb-3">Login Successful!</h4>
            <p class="text-muted mb-4">Redirecting you to your dashboard...</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleLogin(event) {
            event.preventDefault();
            document.getElementById('successModal').classList.add('show');
            setTimeout(() => {
                // Determine mock role redirection based on email
                const email = document.getElementById('emailInput').value.toLowerCase();
                if(email.includes('admin')) {
                    window.location.href = 'admin_dashboard.php';
                } else if(email.includes('dr')) {
                    window.location.href = 'doctor_dashboard.php';
                } else {
                    window.location.href = 'patient_dashboard.php';
                }
            }, 1500);
        }
    </script>
</body>
</html>
