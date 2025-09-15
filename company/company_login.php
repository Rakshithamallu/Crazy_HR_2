<?php
session_start();
include "../dbconnection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_name = trim($_POST['company_name']);
    $registration_number = trim($_POST['registration_number']);

    // Check company in DB
    $sql = "SELECT * FROM companies WHERE company_name = ? AND registration_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $company_name, $registration_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $company = $result->fetch_assoc();
        $_SESSION['company_id'] = $company['company_id'];
        $_SESSION['company_name'] = $company['company_name'];
        header("Location: company_dashboard.php");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>❌ Invalid company login details</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Company Login - CrazyHR</title>

  <!-- Favicons -->
  <link href="../assets/img/favicon.png" rel="icon">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.php" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">CrazyHR</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Company Login</h5>
                    <p class="text-center small">Enter company credentials to login</p>
                  </div>

                  <?= $message ?>

                  <form method="post" class="row g-3 needs-validation" novalidate>

                    <div class="col-12">
                      <label for="companyName" class="form-label">Company Name</label>
                      <input type="text" name="company_name" class="form-control" id="companyName" required>
                      <div class="invalid-feedback">Please enter your company name.</div>
                    </div>

                    <div class="col-12">
                      <label for="regNumber" class="form-label">Registration Number</label>
                      <input type="text" name="registration_number" class="form-control" id="regNumber" required>
                      <div class="invalid-feedback">Please enter your registration number.</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Don’t have a company account? <a href="company_register.php">Register here</a></p>
                    </div>
                    <!-- ✅ Added Public Dashboard Button -->
                       <!-- #region --><div class="col-12 text-center">
                        <a href="../index.php" class="btn btn-outline-secondary w-100">🌐 Public Dashboard</a>
                         </div>

                  </form>

                </div>
              </div>

              <div class="credits">
                <a href="https://bootstrapmade.com/"></a>
              </div>

            </div>
          </div>
        </div>
      </section>

    </div>
  </main>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>

</body>
</html>
