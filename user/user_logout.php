<?php
session_start();

// Remove only user session data
unset($_SESSION['user_id']);
unset($_SESSION['full_name']); 

// Or completely destroy session
session_destroy();

// Redirect to user login page
header("Location: users_login.php");
exit;
?>
