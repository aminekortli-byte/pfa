<?php
$db_server   = "localhost";
$db_username = "root";
$db_pwd      = "";
$db_name     = "sahtek";
$cnx = new PDO("mysql:host=$db_server;dbname=$db_name;charset=utf8mb4", $db_username, $db_pwd);
$cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>