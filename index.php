<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CrazyHR - Welcome</title>

  <!-- Bootstrap CSS -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- ======= Navbar ======= -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">CrazyHR</a>
    </div>
  </nav>

  <!-- ======= Hero Section ======= -->
  <section class="py-5 text-center bg-primary text-white">
    <div class="container">
      <h1>Welcome to CrazyHR</h1>
      <p class="lead">Manage Employees, Timesheets, Leaves, and Documents easily</p>
    </div>
  </section>

  <!-- ======= Options Section ======= -->
  <section class="container py-5">
    <div class="row g-4">

      <!-- Company Section -->
      <div class="col-lg-6">
        <div class="card shadow-lg border-0">
          <div class="card-body text-center">
            <i class="bi bi-building display-3 text-primary"></i>
            <h3 class="mt-3">Company</h3>
            <p>Login or register your company to manage employees and projects.</p>
            <div class="d-flex justify-content-center gap-3">
              <a href="company/company_login.php" class="btn btn-primary">Company Login</a>
              <a href="company/company_register.php" class="btn btn-outline-primary">Register Company</a>
            </div>
          </div>
        </div>
      </div>

      <!-- User Section -->
      <div class="col-lg-6">
        <div class="card shadow-lg border-0">
          <div class="card-body text-center">
            <i class="bi bi-person-circle display-3 text-success"></i>
            <h3 class="mt-3">User</h3>
            <p>Login or register as an employee to submit timesheets, leaves, and documents.</p>
            <div class="d-flex justify-content-center gap-3">
              <a href="user/users_login.php" class="btn btn-success">User Login</a>
              <a href="user/user_register.php" class="btn btn-outline-success">Register User</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ======= Footer ======= -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; <?= date("Y"); ?> CrazyHR. All Rights Reserved.</p>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
