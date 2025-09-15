<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}
include "../dbconnection.php";

$user_id = $_SESSION['user_id'];
$company_id = $_SESSION['company_id']; // make sure you store company_id in session after login
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $work_date = $_POST['work_date'];
    $hours_worked = $_POST['hours_worked'];
    $task_description = $_POST['task_description'];

    $sql = "INSERT INTO timesheets (user_id, company_id, work_date, hours_worked, task_description) 
            VALUES ('$user_id', '$company_id', '$work_date', '$hours_worked', '$task_description')";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Timesheet submitted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Timesheet - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Submit Timesheet</h2>
  <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
  <form method="post">
    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="work_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Hours Worked</label>
      <input type="number" step="0.1" name="hours_worked" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Task Description</label>
      <textarea name="task_description" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="user_dashboard.php" class="btn btn-secondary">Back </a>
  </form>
</body>
</html>
