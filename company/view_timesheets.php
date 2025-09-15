<?php
session_start();
include "../dbconnection.php";

if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

$company_id = $_SESSION['company_id'];
$user_id = $_GET['user_id'];

$timesheets = $conn->query("SELECT * FROM timesheets WHERE company_id=$company_id AND user_id=$user_id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Timesheet Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>Timesheet Management</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Date</th>
        <th>Hours Worked</th>
        <th>Task</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($t = $timesheets->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $t['work_date']; ?></td>
        <td><?php echo $t['hours_worked']; ?></td>
        <td><?php echo $t['task_description']; ?></td>
        <td><?php echo $t['status']; ?></td>
        <td>
          <a href="update_status.php?type=timesheet&id=<?php echo $t['id']; ?>&status=Accepted" class="btn btn-success btn-sm">Accept</a>
          <a href="update_status.php?type=timesheet&id=<?php echo $t['id']; ?>&status=Rejected" class="btn btn-danger btn-sm">Reject</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
