<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="sante-tunisie.css">
    <style>
        body { 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            padding: 40px 0;
        }
        .login-card { 
            width: 100%; 
            max-width: 550px; 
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
            <i class="bi bi-person-plus-fill"></i>
        </div>
        
        <h3 class="fw-bold brand-text mb-2">Patient Registration</h3>
        <p class="text-muted mb-4 pb-2">Join Sahtek as a new patient.</p>
        
        <form onsubmit="handleRegister(event)">
            <div class="row g-3">
                <div class="col-md-6 form-floating mb-3 text-start">
                    <input type="text" class="form-control bg-light border-0 py-3" id="fnameInput" placeholder="First Name" style="border-radius:18px;" required>
                    <label for="fnameInput" class="text-muted px-4">First Name</label>
                </div>
                <div class="col-md-6 form-floating mb-3 text-start">
                    <input type="text" class="form-control bg-light border-0 py-3" id="lnameInput" placeholder="Last Name" style="border-radius:18px;" required>
                    <label for="lnameInput" class="text-muted px-4">Last Name</label>
                </div>
            </div>

            <div class="form-floating mb-3 text-start">
                <input type="email" class="form-control bg-light border-0 py-3" id="emailInput" placeholder="name@example.com" style="border-radius:18px;" required>
                <label for="emailInput" class="text-muted px-4">Email address</label>
            </div>
            
            <input type="hidden" id="roleInput" value="patient">

            <div class="form-floating mb-4 text-start">
                <input type="password" class="form-control bg-light border-0 py-3" id="passwordInput" placeholder="Password" style="border-radius:18px;" required>
                <label for="passwordInput" class="text-muted px-4">Password</label>
            </div>
            
            <button class="btn btn-primary w-100 py-3 mb-4 rounded-pill shadow-sm" type="submit" style="font-size: 1.1rem;">Create Account</button>
            
            <p class="text-muted mb-0">Already have an account? <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign in here</a></p>
        </form>
    </div>
    
    <!-- Custom Success Modal -->
    <div class="custom-modal-overlay" id="successModal">
        <div class="glass-card custom-modal">
            <div class="modal-icon" style="background: rgba(45, 212, 191, 0.2); color: var(--fresh-mint);"><i class="bi bi-shield-check"></i></div>
            <h4 class="fw-bold brand-text mb-3">Registration Successful!</h4>
            <p class="text-muted mb-4">Your account has been created. Redirecting to login...</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleRegister(event) {
            event.preventDefault();
            document.getElementById('successModal').classList.add('show');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 2000);
        }
    </script>
</body>
</html>
