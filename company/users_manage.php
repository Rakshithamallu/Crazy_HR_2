<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];

// Fetch only users who belong to this company
$sql = "SELECT * FROM users WHERE company_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$users = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - CrazyHR</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Users of Your Company</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
    <?php 
    $sn = 1; // Serial number starts from 1
    while ($row = $users->fetch_assoc()): 
    ?>
    <tr>
        <td><?= $sn++ ?></td> <!-- Serial number -->
        <td><?= htmlspecialchars($row['first_name'] . " " . $row['last_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
</tbody>
 </table><div class="extra-links">
          <a href="company_dashboard.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-house-door"></i> back
          </a>
      </div>
</div>
</body>
</html>
