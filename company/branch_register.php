<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $branch_name = trim($_POST['branch_name']);
    $addr1 = trim($_POST['addr1']);
    $addr2 = trim($_POST['addr2']);
    $area = trim($_POST['area']);
    $country = trim($_POST['country']);
    $state = trim($_POST['state']);
    $city = trim($_POST['city']);
    $zip = trim($_POST['zip']);
    $contact_number = trim($_POST['contact_number']);

    $sql = "INSERT INTO branches 
        (company_id, branch_name, addr1, addr2, area, country, state, city, zip, contact_number) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssssss", $company_id, $branch_name, $addr1, $addr2, $area, $country, $state, $city, $zip, $contact_number);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ Branch added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}

// Fetch all branches
$branches = $conn->query("SELECT * FROM branches WHERE company_id = $company_id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Branch Management - CrazyHR</title>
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
      <li class="nav-item">
        <a class="nav-link collapsed" href="company_dashboard.php"><i class="bi bi-grid"></i><span>Dashboard</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="branch_register.php"><i class="bi bi-building"></i><span>Branches</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="projects.php"><i class="bi bi-kanban"></i><span>Projects</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="users_manage.php"><i class="bi bi-people"></i><span>Users</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="holidays.php"><i class="bi bi-calendar-event"></i><span>Holiday List</span></a>
      </li>
    </ul>
  </aside>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Branch Management</h1>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add New Branch</h5>
              <?= $message ?>
              <form method="post" class="row g-3">
                <div class="col-12">
                  <label class="form-label">Branch Name</label>
                  <input type="text" name="branch_name" class="form-control" required>
                </div>
                <div class="col-12"><label class="form-label">Address Line 1</label><input type="text" name="addr1" class="form-control"></div>
                <div class="col-12"><label class="form-label">Address Line 2</label><input type="text" name="addr2" class="form-control"></div>
                <div class="col-6"><label class="form-label">Area</label><input type="text" name="area" class="form-control"></div>
                <div class="col-6"><label class="form-label">Country</label><input type="text" name="country" class="form-control"></div>
                <div class="col-6"><label class="form-label">State</label><input type="text" name="state" class="form-control"></div>
                <div class="col-6"><label class="form-label">City</label><input type="text" name="city" class="form-control"></div>
                <div class="col-6"><label class="form-label">Zip</label><input type="text" name="zip" class="form-control"></div>
                <div class="col-6"><label class="form-label">Contact Number</label><input type="text" name="contact_number" class="form-control"></div>
                <div class="col-12"><button type="submit" class="btn btn-primary">Add Branch</button></div>
                <div class="extra-links">
          <a href="company_dashboard.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-house-door"></i> back
          </a>
      </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Branch List -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">All Branches</h5>
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Branch Name</th>
                    <th>City</th>
                    <th>Contact</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $branches->fetch_assoc()) { ?>
                    <tr>
                      <td><?= $row['branch_id'] ?></td>
                      <td><?= $row['branch_name'] ?></td>
                      <td><?= $row['city'] ?></td>
                      <td><?= $row['contact_number'] ?></td>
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
