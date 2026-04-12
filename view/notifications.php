<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .notification-card { border: none; border-radius: 12px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,.02); transition: background-color 0.2s;}
        .unread { background-color: #f1f8ff; border-left: 4px solid var(--primary-blue); border-top-left-radius: 0; border-bottom-left-radius: 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold d-flex align-items-center gap-2" href="dashboard.php"><i class="bi bi-heart-pulse-fill"></i> Sahtek</a>
            <div class="d-flex align-items-center">
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Notifications <span class="badge bg-danger rounded-pill fs-6 align-middle" id="unreadBadge">1 unread</span></h2>
            <button class="btn btn-outline-secondary btn-sm rounded-pill" onclick="markAllAsRead()">Mark all as read</button>
        </div>

        <div id="notificationsContainer">
            <!-- Mock Notification -->
            <div class="card p-3 notification-card unread d-flex flex-row align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1">Appointment Confirmed</h6>
                    <p class="text-muted small mb-0">Your appointment with Dr. Smith on May 20 is confirmed.</p>
                </div>
                <button class="btn btn-sm btn-light rounded-pill mark-read-btn" onclick="markRead(this)">Mark read</button>
            </div>

            <!-- Mock Notification (Read) -->
            <div class="card p-3 notification-card d-flex flex-row align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1">Welcome to Sahtek</h6>
                    <p class="text-muted small mb-0">Please complete your profile to get started.</p>
                </div>
                <span class="text-muted small">2 days ago</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function markRead(btn) {
            const card = btn.closest('.notification-card');
            card.classList.remove('unread');
            btn.remove();
            updateUnreadCount();
            // TODO: notify backend that this specific notification is read via fetch POST
        }

        function markAllAsRead() {
            const unreadItems = document.querySelectorAll('.unread');
            unreadItems.forEach(item => {
                item.classList.remove('unread');
                const btn = item.querySelector('.mark-read-btn');
                if(btn) btn.remove();
            });
            updateUnreadCount();
            // TODO: notify backend to mark all as read
        }
        
        function updateUnreadCount() {
            const count = document.querySelectorAll('.unread').length;
            const badge = document.getElementById('unreadBadge');
            badge.textContent = count + ' unread';
            if (count === 0) {
                badge.classList.remove('bg-danger');
                badge.classList.add('bg-secondary');
            }
        }

        // TODO: fetch notifications from backend dynamically
    </script>
</body>
</html>
