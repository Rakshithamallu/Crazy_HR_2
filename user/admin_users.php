<?php
session_start();
include "../dbconnection.php";

// ✅ Check if logged in and is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../users_login.php");
    exit;
}

// Fetch users with company info
$sql = "SELECT u.user_id, u.full_name, u.email, u.phone, u.role, u.is_active, c.company_name
        FROM users u
        JOIN companies c ON u.company_id = c.company_id
        ORDER BY u.user_id DESC";
$result = $conn->query($sql);

// Handle activate/deactivate
if (isset($_GET['toggle'])) {
    $uid = intval($_GET['toggle']);
    $conn->query("UPDATE users SET is_active = IF(is_active=1,0,1) WHERE user_id = $uid");
    header("Location: admin_users.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE user_id = $uid");
    header("Location: admin_users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin - User Management</title>

  <!-- Vendor CSS -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template CSS -->
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>User Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Users</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">All Users</h5>

          <!-- Users Table -->
          <table class="table datatable">
            <thead>
              <tr>
                <th>#</th>
                <th>Company</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()) { ?>
              <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= $row['company_name'] ?></td>
                <td><?= $row['full_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                  <?php if ($row['is_active']) { ?>
                    <span class="badge bg-success">Active</span>
                  <?php } else { ?>
                    <span class="badge bg-danger">Inactive</span>
                  <?php } ?>
                </td>
                <td>
                  <a href="admin_users.php?toggle=<?= $row['user_id'] ?>" class="btn btn-sm btn-warning">
                    <?= $row['is_active'] ? 'Deactivate' : 'Activate' ?>
                  </a>
                  <a href="user_edit.php?id=<?= $row['user_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                  <a href="admin_users.php?delete=<?= $row['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>

  <!-- Vendor JS -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
