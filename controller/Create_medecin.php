<?php
// controller/Create_medecin.php
session_start();
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../controller/traitement.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: ../view/login.php');
    exit();
}

if (!empty($_POST)) {
    $result = AddMedecin($cnx, $_POST);
    if ($result === true)               $msg = 'created';
    elseif ($result === 'email_exists') $msg = 'email_exists';
    else                                $msg = 'error';

    header('Location: ../view/admin_dashboard.php?msg=' . $msg);
    exit();
}

header('Location: ../view/admin_dashboard.php');
exit();
?>
