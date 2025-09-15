<?php
include "../dbconnection.php";
$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE user_id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $conn->query("UPDATE users SET full_name='$full_name', phone='$phone', role='$role' WHERE user_id=$id");
    header("Location: admin_users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h3>Edit User</h3>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="full_name" class="form-control" value="<?= $user['full_name'] ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select">
        <option <?= $user['role']=="Associate SE"?"selected":"" ?>>Associate SE</option>
        <option <?= $user['role']=="SE"?"selected":"" ?>>SE</option>
        <option <?= $user['role']=="SSE"?"selected":"" ?>>SSE</option>
        <option <?= $user['role']=="CEO"?"selected":"" ?>>CEO</option>
        <option <?= $user['role']=="Admin"?"selected":"" ?>>Admin</option>
      </select>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
</body>
</html>
