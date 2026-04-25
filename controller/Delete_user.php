<?php
// controller/Delete_user.php
session_start();
include_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: ../view/login.php');
    exit();
}

if (isset($_GET['idu'])) {
    $id = (int)$_GET['idu'];

    if ($id === (int)$_SESSION['user_id']) {
        header('Location: ../view/admin_dashboard.php?msg=self');
        exit();
    }

    $req = $cnx->prepare("DELETE FROM utilisateurs WHERE id = :id");
    $ok  = $req->execute([':id' => $id]);

    header('Location: ../view/admin_dashboard.php?msg=' . ($ok ? 'deleted' : 'error'));
    exit();
}

header('Location: ../view/admin_dashboard.php');
exit();
?>
