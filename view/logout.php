<?php
session_start();
// Wipes all session variables
$_SESSION = array();
// Destroys the session completely
session_destroy();
// Deletes the remember me cookie if it exists
setcookie('remember_token', '', time() - 3600, '/');

// Redirect back to login
header("Location: login.php");
exit();
?>