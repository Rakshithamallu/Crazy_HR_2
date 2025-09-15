<?php
include "../dbconnection.php";
$message = "";

// Fetch companies for dropdown
$companies = $conn->query("SELECT company_id, company_name FROM companies");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_id = $_POST['company_id'];
    $email      = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $phone      = trim($_POST['phone']);
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if email already exists
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "<div class='alert alert-danger'>❌ Email already exists! Please use another email.</div>";
    } else {
        // First user of company → Admin
        $role = "Associate SE";
        $checkAdmin = $conn->query("SELECT * FROM users WHERE company_id = $company_id AND role = 'Admin'");
        if ($checkAdmin->num_rows == 0) {
            $role = "Admin";
        }

        $sql = "INSERT INTO users (company_id, email, first_name, last_name, password, phone, role) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssss", $company_id, $email, $first_name, $last_name, $password, $phone, $role);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>✅ User registered successfully! <a href='users_login.php'>Login here</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>User Registration - CrazyHR</title>

  <!-- Favicons -->
  <link href="../assets/img/favicon.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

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
            <div class="col-lg-6 col-md-8 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">CrazyHR</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">
                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Create a User Account</h5>
                    <p class="text-center small">Enter your details to register</p>
                  </div>

                  <?= $message ?>

                  <form method="post" class="row g-3 needs-validation" novalidate>
                    
                    <div class="col-12">
                      <label class="form-label">Select Company</label>
                      <select name="company_id" class="form-select" required>
                        <option value="">-- Select Company --</option>
                        <?php while ($row = $companies->fetch_assoc()) { ?>
                          <option value="<?= $row['company_id'] ?>"><?= $row['company_name'] ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" id="yourEmail" required>
                      <div class="invalid-feedback">Please enter a valid Email address!</div>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">First Name</label>
                      <input type="text" name="first_name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Last Name</label>
                      <input type="text" name="last_name" class="form-control" required>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>

                    <div class="col-12">
                      <label class="form-label">Phone Number</label>
                      <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Register</button>
                    </div>

                    <div class="col-12">
                      <p class="small mb-0">Already have an account? <a href="users_login.php">Log in</a></p>
                    </div>

                    <!-- ✅ Added Public Dashboard Button -->
                     <div class="col-12 text-center">
                      <a href="../index.php" class="btn btn-outline-secondary w-100">🌐 Public Dashboard</a>
                      </div>

                  </form>

                </div>
              </div>

              <div class="credits">
                Designed by <a href="https://bootstrapmade.com/"></a>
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
