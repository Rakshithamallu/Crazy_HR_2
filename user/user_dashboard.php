<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}
include "../dbconnection.php";

// ✅ Fix: avoid undefined array key
$user_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : "User";

// ✅ Get user's company ID
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT company_id FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$company_id = $stmt->get_result()->fetch_assoc()['company_id'];

// ✅ Fetch upcoming holidays for this company
$stmt = $conn->prepare("SELECT holiday_name, start_date, end_date 
                        FROM holidays 
                        WHERE company_id = ? 
                        ORDER BY start_date ASC");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$holidays = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>User Dashboard - CrazyHR</title>

  <!-- Favicons -->
  <link href="../assets/img/favicon.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="user_dashboard.php" class="logo d-flex align-items-center">
        <img src="../assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">CrazyHR</span>
      </a>
    </div>
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item">
          <a class="nav-link nav-profile d-flex align-items-center" href="#">
            <span class="d-none d-md-block ps-2"><?= htmlspecialchars($user_name) ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="user_logout.php">Logout</a>
        </li>
      </ul>
    </nav>
  </header>

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link" href="user_dashboard.php">
          <i class="bi bi-grid"></i><span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">
          <i class="bi bi-person"></i><span>Profile</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="timesheet.php">
          <i class="bi bi-clock-history"></i><span>Timesheet</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="leave.php">
          <i class="bi bi-calendar-check"></i><span>Leave</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="documents.php">
          <i class="bi bi-file-earmark-text"></i><span>Documents</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="projects.php">
          <i class="bi bi-briefcase"></i><span>My Projects</span>
        </a>
      </li>
    </ul>
  </aside>

  <!-- ======= Main ======= -->
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>User Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="user_dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div>

    <section class="section dashboard">
      <div class="row">

        <!-- Timesheet Card -->
        <div class="col-lg-3 col-md-6">
          <div class="card info-card">
            <div class="card-body text-center">
              <h5 class="card-title">Timesheet</h5>
              <a href="timesheet.php" class="btn btn-primary">Go</a>
            </div>
          </div>
        </div>

        <!-- Leave Card -->
        <div class="col-lg-3 col-md-6">
          <div class="card info-card">
            <div class="card-body text-center">
              <h5 class="card-title">Leave</h5>
              <a href="leave.php" class="btn btn-primary">Go</a>
            </div>
          </div>
        </div>

        <!-- Document Submission Card -->
        <div class="col-lg-3 col-md-6">
          <div class="card info-card">
            <div class="card-body text-center">
              <h5 class="card-title">Documents</h5>
              <a href="documents.php" class="btn btn-primary">Go</a>
            </div>
          </div>
        </div>

        <!-- Projects Card -->
        <div class="col-lg-3 col-md-6">
          <div class="card info-card">
            <div class="card-body text-center">
              <h5 class="card-title">My Projects</h5>
              <a href="projects.php" class="btn btn-primary">View</a>
            </div>
          </div>
        </div>

        <!-- Holidays Card -->
        <div class="col-lg-6 col-md-12 mt-3">
          <div class="card info-card">
            <div class="card-body">
              <h5 class="card-title">Upcoming Holidays</h5>
              <?php if ($holidays->num_rows > 0): ?>
                <ul>
                  <?php while ($row = $holidays->fetch_assoc()): ?>
                    <li>
                      <strong><?= htmlspecialchars($row['holiday_name']) ?></strong> 
                      (<?= htmlspecialchars($row['start_date']) ?> 
                      <?php if (!empty($row['end_date'])): ?>
                        → <?= htmlspecialchars($row['end_date']) ?>
                      <?php endif; ?>)
                    </li>
                  <?php endwhile; ?>
                </ul>
              <?php else: ?>
                <p>No holidays assigned by your company.</p>
              <?php endif; ?>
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


