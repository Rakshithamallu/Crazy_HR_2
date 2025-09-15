<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}

include "../dbconnection.php";

$user_id = $_SESSION['user_id'];

// Handle new report submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['project_name'], $_POST['report_text'])) {
    $project_name = trim($_POST['project_name']);
    $report_text  = trim($_POST['report_text']);

    // Insert project (if not exists)
    $stmt = $conn->prepare("INSERT INTO projects (project_name) VALUES (?)");
    $stmt->bind_param("s", $project_name);
    $stmt->execute();
    $project_id = $stmt->insert_id;
    $stmt->close();

    // Link user to project (if not already linked)
    $check = $conn->prepare("SELECT id FROM user_projects WHERE user_id=? AND project_id=?");
    $check->bind_param("ii", $user_id, $project_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows == 0) {
        $insertLink = $conn->prepare("INSERT INTO user_projects (user_id, project_id) VALUES (?, ?)");
        $insertLink->bind_param("ii", $user_id, $project_id);
        $insertLink->execute();
        $insertLink->close();
    }
    $check->close();

    // Insert report
    $stmt = $conn->prepare("INSERT INTO user_project_reports (user_id, project_id, report_text, status) VALUES (?, ?, ?, 'Submitted')");
    $stmt->bind_param("iis", $user_id, $project_id, $report_text);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Report submitted successfully!'); window.location='projects.php';</script>";
    exit;
}

// Fetch user reports
$sql = "SELECT upr.report_id, p.project_name, upr.report_text, upr.status, upr.submitted_at, up.company_action
        FROM user_project_reports upr
        INNER JOIN projects p ON upr.project_id = p.project_id
        LEFT JOIN user_projects up ON upr.user_id = up.user_id AND upr.project_id = up.project_id
        WHERE upr.user_id = ?
        ORDER BY upr.submitted_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>My Projects - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">My Projects</h2>

  <!-- Submit New Report -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Submit Project Report</h5>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Project Name</label>
          <input type="text" name="project_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Report Description</label>
          <textarea name="report_text" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Submit Report</button>
      </form>
      </div>
    
    <a href="user_dashboard.php" class="btn btn-secondary">Back </a>
    </div>
    </div>
  </div>

  <!-- Show Submitted Reports -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title">My Submitted Reports</h5>
      <table class="table table-bordered text-center">
        <thead class="table-light">
          <tr>
            <th>Project Name</th>
            <th>Report</th>
            <th>Status</th>
            <th>Submitted At</th>
            <th>Company Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
              <tr>
                <td><?= htmlspecialchars($row['project_name']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['report_text'])) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= $row['submitted_at'] ?></td>
                <td>
                  <?php if (!empty($row['company_action'])) { ?>
                    <span class="badge bg-info"><?= htmlspecialchars($row['company_action']) ?></span>
                  <?php } else { ?>
                    <span class="text-muted">Pending</span>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          <?php } else { ?>
            <tr>
              <td colspan="5">No reports submitted yet.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
