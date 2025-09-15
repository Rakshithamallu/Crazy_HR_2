<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: ../company/company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];

// Fetch company information
$sql = "SELECT * FROM companies WHERE company_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$company = $stmt->get_result()->fetch_assoc();

// Fetch counts for dashboard
$branchCount  = $conn->query("SELECT COUNT(*) AS cnt FROM branches WHERE company_id = $company_id")->fetch_assoc()['cnt'];
$userCount    = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE company_id = $company_id")->fetch_assoc()['cnt'];
$projectCount = $conn->query("
    SELECT COUNT(up.id) AS cnt
    FROM user_projects up
    JOIN users u ON up.user_id = u.user_id
    WHERE u.company_id = $company_id
")->fetch_assoc()['cnt'];
$holidayCount = $conn->query("SELECT COUNT(*) AS cnt FROM holidays WHERE company_id = $company_id")->fetch_assoc()['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Company Dashboard - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="company_dashboard.php" class="logo d-flex align-items-center">
        <img src="../assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">CrazyHR</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= htmlspecialchars($company['company_name']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li>
              <a class="dropdown-item d-flex align-items-center" href="../company/company_logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
</header>
<!-- End Header -->

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link" href="company_dashboard.php"><i class="bi bi-grid"></i><span>Dashboard</span></a>
      </li>
      <li class="nav-item"><a class="nav-link collapsed" href="branch_register.php"><i class="bi bi-building"></i><span>Branches</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="projects.php"><i class="bi bi-kanban"></i><span>Projects</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="users_manage.php"><i class="bi bi-people"></i><span>Users</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="holidays.php"><i class="bi bi-calendar-event"></i><span>Holiday List</span></a></li>
  </ul>
</aside>
<!-- End Sidebar-->

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Company Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="company_dashboard.php">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div>

  <section class="section dashboard">
    <div class="row">

      <!-- Company Info Card -->
      <div class="col-lg-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Company Information</h5>
            <p><strong>Name:</strong> <?= htmlspecialchars($company['company_name']) ?></p>
            <p><strong>Registration No:</strong> <?= htmlspecialchars($company['registration_number']) ?></p>
            <p><strong>Address:</strong> 
              <?= htmlspecialchars($company['addr1']) ?>, <?= htmlspecialchars($company['city']) ?>, 
              <?= htmlspecialchars($company['state']) ?>, <?= htmlspecialchars($company['country']) ?> - <?= htmlspecialchars($company['zip']) ?>
            </p>
          </div>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="col-lg-6">
        <div class="row">

          <div class="col-6">
            <div class="card info-card">
              <div class="card-body">
                <h6 class="card-title">Branches</h6>
                <h3><?= $branchCount ?></h3>
                <p>Total branches</p>
              </div>
            </div>
          </div>

          <div class="col-6">
            <div class="card info-card">
              <div class="card-body">
                <h6 class="card-title">Users</h6>
                <h3><?= $userCount ?></h3>
                <p>Total employees</p>
              </div>
            </div>
          </div>

          <div class="col-6">
            <div class="card info-card">
              <div class="card-body">
                <h6 class="card-title">Projects</h6>
                <h3><?= $projectCount ?></h3>
                <p>Submitted projects</p>
              </div>
            </div>
          </div>

          <div class="col-6">
            <div class="card info-card">
              <div class="card-body">
                <h6 class="card-title">Holidays</h6>
                <h3><?= $holidayCount ?></h3>
                <p>Holiday entries</p>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>

</main>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>

</body>
</html>
