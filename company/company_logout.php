<?php
session_start();

// Remove only company session data
unset($_SESSION['company_id']);
unset($_SESSION['company_name']); 

// Or completely destroy session
session_destroy();

// Redirect to company login page
header("Location: company_login.php");
exit;
?>
