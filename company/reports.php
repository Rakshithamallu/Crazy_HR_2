<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];

// Fetch project reports for this company
$sql = "SELECT up.id, up.user_id, up.project_id, up.company_action, up.assigned_at,
               u.first_name, u.last_name, p.project_name
        FROM user_projects up
        JOIN users u ON up.user_id = u.user_id
        JOIN projects p ON up.project_id = p.project_id
        WHERE u.company_id = ?
        ORDER BY up.assigned_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Reports - CrazyHR</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Project Reports Submitted by Users</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Project Name</th>
                <th>User</th>
                <th>Action Status</th>
                <th>Assigned At</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if($result->num_rows > 0){
                $count = 1;
                while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= $row['project_name'] ?></td>
                    <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>
                    <td><?= $row['company_action'] ?></td>
                    <td><?= $row['assigned_at'] ?></td>
                </tr>
            <?php endwhile; 
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No reports found.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
