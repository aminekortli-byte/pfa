<?php
session_start();
require_once '../config/database.php';

$cnx = $db; // Alias for the database connection

// Guard : ADMIN seulement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: ../view/login.php');
    exit();
}

if (isset($_GET['idu'])) {
    $target_id = (int)$_GET['idu'];

    // Prevent the admin from deleting their own account
    if ($target_id === (int)$_SESSION['id']) {
        header('Location: ../view/admin_dashboard.php?msg=self');
        exit();
    }

    // Secure PDO Deletion
    $req = $cnx->prepare("DELETE FROM utilisateurs WHERE id = :id");
    $ok  = $req->execute([':id' => $target_id]);

    header('Location: ../view/admin_dashboard.php?msg=' . ($ok ? 'deleted' : 'error'));
    exit();
}

header('Location: ../view/admin_dashboard.php');
exit();
?>