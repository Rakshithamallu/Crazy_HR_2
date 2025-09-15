<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}

include "../dbconnection.php";

$user_id = $_SESSION['user_id'];

// ✅ Fetch user details (combine first_name + last_name as full_name)
$sql = "SELECT CONCAT(u.first_name, ' ', u.last_name) AS full_name, 
               u.email, 
               u.phone, 
               c.company_name 
        FROM users u
        LEFT JOIN companies c ON u.company_id = c.company_id
        WHERE u.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// ✅ Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $phone      = $_POST['phone'];

    $update = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE user_id = ?");
    $update->bind_param("sssi", $first_name, $last_name, $phone, $user_id);

    if ($update->execute()) {
        $_SESSION['full_name'] = $first_name . " " . $last_name; // ✅ update session
        echo "<script>alert('Profile updated successfully!'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>User Profile - CrazyHR</title>

  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <?php include("user_header.php"); ?>
  <?php include("user_sidebar.php"); ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>My Profile</h1>
    </div>

    <section class="section profile">
      <div class="card">
        <div class="card-body pt-3">

          <!-- ✅ Profile Info -->
          <div class="row mb-3">
            <div class="col-lg-3"><strong>Full Name:</strong></div>
            <div class="col-lg-9"><?= htmlspecialchars($user['full_name']) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-lg-3"><strong>Email:</strong></div>
            <div class="col-lg-9"><?= htmlspecialchars($user['email']) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-lg-3"><strong>Phone:</strong></div>
            <div class="col-lg-9"><?= htmlspecialchars($user['phone']) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-lg-3"><strong>Company:</strong></div>
            <div class="col-lg-9"><?= htmlspecialchars($user['company_name']) ?></div>
          </div>

          <hr>

          <!-- ✅ Edit Profile Form -->
          <h5 class="mt-4">Edit Profile</h5>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" value="<?= htmlspecialchars(explode(' ', $user['full_name'])[0]) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" value="<?= htmlspecialchars(explode(' ', $user['full_name'])[1] ?? '') ?>" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
          </form>
           <div class="extra-links">
        
          <a href="user_dashboard.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-house-door"></i>Back
          </a>
       
      </div>
        </div>
      </div>
    </section>
  </main>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
