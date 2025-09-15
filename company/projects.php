<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";
$company_id = $_SESSION['company_id'];

// Fetch projects submitted by users for this company
$sql = "SELECT up.id, up.description, up.company_action, up.assigned_at, up.company_feedback,
               CONCAT(u.first_name,' ',u.last_name) AS user_name
        FROM user_projects up
        JOIN users u ON up.user_id = u.user_id
        WHERE u.company_id = ?
        ORDER BY up.assigned_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$projects = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Projects - CrazyHR</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Projects Submitted by Users</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Submitted By</th>
                <th>Status</th>
                <th>Company Feedback</th>
                <th>Action</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
        <?php $counter = 1; ?>
        <?php while ($row = $projects->fetch_assoc()): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td><?= $row['company_action'] ?></td>
                <td><?= nl2br(htmlspecialchars($row['company_feedback'])) ?></td>
                <td>
                    <form method="post" action="company_action.php">
                        <input type="hidden" name="project_id" value="<?= $row['id'] ?>">
                        <select name="company_action" class="form-select form-select-sm mb-1" required>
                            <option value="">-- Select Action --</option>
                            <option value="Approved">Approve</option>
                            <option value="Rejected">Reject</option>
                            <option value="Changes Required">Request Changes</option>
                        </select>
                        <textarea name="company_feedback" class="form-control form-control-sm mb-1" placeholder="Add feedback (optional)"><?= htmlspecialchars($row['company_feedback']) ?></textarea>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Submit</button>
                    </form>
                    
                </td>
                <td><?= $row['assigned_at'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <div class="extra-links">
       
          <a href="company_dashboard.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-house-door"></i> back
          </a>
      </div>
</div>
</body>
</html>
