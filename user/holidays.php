<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "../dbconnection.php";

// Get user's company
$user_id = $_SESSION['user_id'];
$sql = "SELECT company_id FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$company_id = $stmt->get_result()->fetch_assoc()['company_id'];

// Fetch holidays for this company
$sql = "SELECT holiday_name, holiday_date, description 
        FROM holidays 
        WHERE company_id = ? 
        ORDER BY holiday_date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$holidays = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Holiday List</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Company Holidays</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Holiday Name</th>
                <th>Date</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($row = $holidays->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['holiday_name']) ?></td>
                <td><?= htmlspecialchars($row['holiday_date']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
