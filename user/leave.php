<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}
include "../dbconnection.php";

$user_id = $_SESSION['user_id'];
$company_id = $_SESSION['company_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO leaves (user_id, company_id, leave_type, start_date, end_date, reason) 
            VALUES ('$user_id', '$company_id', '$leave_type', '$start_date', '$end_date', '$reason')";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Leave request submitted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply Leave - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Apply for Leave</h2>
  <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
  <form method="post">
    <div class="mb-3">
      <label>Leave Type</label>
      <input type="text" name="leave_type" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Start Date</label>
      <input type="date" name="start_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>End Date</label>
      <input type="date" name="end_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Reason</label>
      <textarea name="reason" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="user_dashboard.php" class="btn btn-secondary">Back </a>
        </form>
</body>
</html>

