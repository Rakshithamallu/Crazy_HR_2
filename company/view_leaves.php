<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];

// Fetch leave applications for employees of this company
$sql = "SELECT l.leave_id, l.user_id, l.start_date, l.end_date, l.reason, l.status, 
               CONCAT(u.first_name, ' ', u.last_name) AS employee_name
        FROM leaves l
        JOIN users u ON l.user_id = u.user_id
        WHERE u.company_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leave Applications - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include "company_header.php"; ?>
<?php include "company_sidebar.php"; ?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Leave Applications</h1>
  </div>

  <section class="section">
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered table-hover mt-3">
          <thead class="table-light">
            <tr>
              <th>Employee</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Reason</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
              <tr>
                <td><?= $row['employee_name'] ?></td>
                <td><?= $row['start_date'] ?></td>
                <td><?= $row['end_date'] ?></td>
                <td><?= $row['reason'] ?></td>
                <td>
                  <?php if ($row['status'] == 'Accepted') { ?>
                    <span class="badge bg-success">Accepted</span>
                  <?php } elseif ($row['status'] == 'Rejected') { ?>
                    <span class="badge bg-danger">Rejected</span>
                  <?php } else { ?>
                    <span class="badge bg-warning">Pending</span>
                  <?php } ?>
                </td>
                <td>
                  <a href="update_status.php?type=leave&id=<?= $row['leave_id'] ?>&status=Accepted" class="btn btn-success btn-sm">Accept</a>
                  <a href="update_status.php?type=leave&id=<?= $row['leave_id'] ?>&status=Rejected" class="btn btn-danger btn-sm">Reject</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>
</body>
</html>
