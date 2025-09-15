<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];
$message = "";

// Handle Add Holiday
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $holiday_name = trim($_POST['holiday_name']);
    $start_date   = $_POST['start_date'];
    $end_date     = !empty($_POST['end_date']) ? $_POST['end_date'] : null;

    $sql = "INSERT INTO holidays (company_id, holiday_name, start_date, end_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $company_id, $holiday_name, $start_date, $end_date);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ Holiday added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}

// Fetch Holidays
$holidays = $conn->query("SELECT * FROM holidays WHERE company_id = $company_id ORDER BY start_date ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Holiday Management - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="company_dashboard.php" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block">CrazyHR</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
  </header>

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item"><a class="nav-link collapsed" href="company_dashboard.php"><i class="bi bi-grid"></i><span>Dashboard</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="branch_register.php"><i class="bi bi-building"></i><span>Branches</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="projects.php"><i class="bi bi-kanban"></i><span>Projects</span></a></li>
      <li class="nav-item"><a class="nav-link collapsed" href="users_manage.php"><i class="bi bi-people"></i><span>Users</span></a></li>
      <li class="nav-item"><a class="nav-link" href="holidays.php"><i class="bi bi-calendar-event"></i><span>Holiday List</span></a></li>
    </ul>
  </aside>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Holiday Management</h1>
    </div>

    <section class="section">
      <div class="row">
        <!-- Add Holiday -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add New Holiday</h5>
              <?= $message ?>
              <form method="post" class="row g-3">
                <div class="col-12">
                  <label class="form-label">Holiday Name</label>
                  <input type="text" name="holiday_name" class="form-control" required>
                </div>
                <div class="col-6">
                  <label class="form-label">Start Date</label>
                  <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-6">
                  <label class="form-label">End Date (optional)</label>
                  <input type="date" name="end_date" class="form-control">
                  <small class="text-muted">Leave empty if it's a single-day holiday.</small>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">Add Holiday</button>
                  <a href="company_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-house-door"></i> Back</a>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Holiday List -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Holiday List</h5>
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Holiday Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $holidays->fetch_assoc()) { ?>
                    <tr>
                      <td><?= $row['holiday_id'] ?></td>
                      <td><?= htmlspecialchars($row['holiday_name']) ?></td>
                      <td><?= date("d-M-Y", strtotime($row['start_date'])) ?></td>
                      <td><?= !empty($row['end_date']) ? date("d-M-Y", strtotime($row['end_date'])) : "-" ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </section>
  </main>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
