<?php

session_start();

// Remove all session variables
session_unset();

// Destroy session
session_destroy();

// Remove cookie if exists
setcookie("remember_user", "", time() - 3600, "/");

// Redirect to login page
header("Location: login.php");
exit;

?>