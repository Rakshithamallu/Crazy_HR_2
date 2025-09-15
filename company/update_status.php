<?php
session_start();
include "../dbconnection.php";

if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

$type = $_GET['type']; // timesheet / leave / document
$id = $_GET['id'];
$status = $_GET['status'];

$table = "";
switch($type) {
    case "timesheet": $table = "timesheets"; break;
    case "leave": $table = "leaves"; break;
    case "document": $table = "documents"; break;
}

if ($table != "") {
    $stmt = $conn->prepare("UPDATE $table SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
