<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['project_id'])) {
    $project_id = intval($_POST['project_id']);
    $action = $_POST['company_action'];
    $feedback = trim($_POST['company_feedback']);

    // Update company action and feedback in user_projects
    $stmt = $conn->prepare("UPDATE user_projects 
                            SET company_action = ?, company_feedback = ?
                            WHERE id = ?");
    $stmt->bind_param("ssi", $action, $feedback, $project_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to projects page
header("Location: projects.php");
exit;
?>
