<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

$user_id = $_SESSION['id'];

// --- DYNAMIC BACK BUTTON LOGIC ---
$fallback_dashboard = ($_SESSION['role'] === 'MEDECIN') ? 'doctor_dashboard.php' : 'patient_dashboard.php';
$previous_page = $_SERVER['HTTP_REFERER'] ?? $fallback_dashboard;

// --- STRICT PHP POSTBACK LOGIC (NO AJAX ALLOWED) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'mark_read') {
        $notif_id = $_POST['notif_id'] ?? null;
        if ($notif_id) {
            $stmt = $db->prepare("UPDATE notifications SET lu = 1 WHERE id = :id AND utilisateur_id = :uid");
            $stmt->execute([':id' => $notif_id, ':uid' => $user_id]);
        }
    } elseif ($action === 'mark_all_read') {
        $stmt = $db->prepare("UPDATE notifications SET lu = 1 WHERE utilisateur_id = :uid");
        $stmt->execute([':uid' => $user_id]);
    }
    
    // Redirect to the same page to prevent the browser from asking "Confirm Form Resubmission" on refresh
    header("Location: notifications.php");
    exit();
}

// --- FETCH DATA ---
$stmt_notifs = $db->prepare("SELECT * FROM notifications WHERE utilisateur_id = :uid ORDER BY date DESC");
$stmt_notifs->execute([':uid' => $user_id]);
$notifications = $stmt_notifs->fetchAll(PDO::FETCH_ASSOC);

// Calculate unread count
$unread_count = 0;
foreach ($notifications as $n) {
    if ($n['lu'] == 0) {
        $unread_count++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
            <div class="d-flex align-items-center gap-3">
                <a href="<?= htmlspecialchars($previous_page, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-light border-0 shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left text-secondary fs-5"></i>
                </a>
                
                <a class="navbar-brand text-primary fw-bold d-flex align-items-center gap-2 m-0" href="<?= $fallback_dashboard ?>">
                    <i class="bi bi-heart-pulse-fill"></i> Sahtek
                </a>
            </div>
            <div class="d-flex align-items-center">
                <a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="margin-top: 100px;"></div>

    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                Notifications 
                <?php if ($unread_count > 0): ?>
                    <span class="badge bg-danger rounded-pill fs-6 align-middle"><?= $unread_count ?> unread</span>
                <?php else: ?>
                    <span class="badge bg-secondary rounded-pill fs-6 align-middle">0 unread</span>
                <?php endif; ?>
            </h2>
            
            <?php if ($unread_count > 0): ?>
                <form method="POST" class="m-0">
                    <input type="hidden" name="action" value="mark_all_read">
                    <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill">Mark all as read</button>
                </form>
            <?php else: ?>
                <button class="btn btn-outline-secondary btn-sm rounded-pill" disabled>Mark all as read</button>
            <?php endif; ?>
        </div>

        <div id="notificationsContainer">
            <?php if (empty($notifications)): ?>
                <div class="text-center text-muted p-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-bell-slash fs-1 mb-3 d-block"></i>
                    <h5>No notifications yet</h5>
                    <p>When you have updates about your appointments, they will appear here.</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                    <?php 
                        $title = "Notification";
                        if ($n['type'] === 'DEMANDE_RENDEZ_VOUS') $title = "Demande de Rendez-vous";
                        if ($n['type'] === 'RENDEZ_VOUS_ACCEPTE') $title = "Rendez-vous Confirmé";
                        if ($n['type'] === 'RENDEZ_VOUS_REFUSE') $title = "Rendez-vous Refusé";
                        
                        $is_unread = ($n['lu'] == 0);
                    ?>
                    <div class="card p-3 notification-card <?= $is_unread ? 'unread' : '' ?> d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h6>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($n['message'], ENT_QUOTES, 'UTF-8') ?></p>
                            <small class="text-muted" style="font-size: 0.7rem;">
                                <?= date('d M Y, H:i', strtotime($n['date'])) ?>
                            </small>
                        </div>
                        
                        <?php if ($is_unread): ?>
                            <form method="POST" class="m-0">
                                <input type="hidden" name="action" value="mark_read">
                                <input type="hidden" name="notif_id" value="<?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-sm btn-light rounded-pill">Mark read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>