<?php
include "../dbconnection.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Company fields
    $company_name = trim($_POST['company_name']);
    $addr1 = trim($_POST['addr1']);
    $addr2 = trim($_POST['addr2']);
    $area = trim($_POST['area']);
    $country = trim($_POST['country']);
    $state = trim($_POST['state']);
    $city = trim($_POST['city']);
    $zip = trim($_POST['zip']);
    $registration_type = $_POST['registration_type'];
    $registration_number = trim($_POST['registration_number']);

    // Insert company
    $sql = "INSERT INTO companies (company_name, addr1, addr2, area, country, state, city, zip, registration_type, registration_number) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $company_name, $addr1, $addr2, $area, $country, $state, $city, $zip, $registration_type, $registration_number);

    if ($stmt->execute()) {
        $company_id = $stmt->insert_id; // get newly created company ID

        // If branch details were filled, insert branch also
        if (!empty($_POST['branch_name'])) {
            $branch_name = trim($_POST['branch_name']);
            $b_addr1 = trim($_POST['branch_addr1']);
            $b_addr2 = trim($_POST['branch_addr2']);
            $b_area = trim($_POST['branch_area']);
            $b_country = trim($_POST['branch_country']);
            $b_state = trim($_POST['branch_state']);
            $b_city = trim($_POST['branch_city']);
            $b_zip = trim($_POST['branch_zip']);
            $b_contact = trim($_POST['branch_contact']);

            $sql2 = "INSERT INTO branches (company_id, branch_name, addr1, addr2, area, country, state, city, zip, contact_number) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("isssssssss", $company_id, $branch_name, $b_addr1, $b_addr2, $b_area, $b_country, $b_state, $b_city, $b_zip, $b_contact);
            $stmt2->execute();
        }

        $message = "<div class='alert alert-success'>
        ✅ Company & Branch registered successfully! 
        <a href='../company/company_login.php' class='btn btn-sm btn-primary ms-2'>Click here to login</a>
        </div>";

    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Company Registration - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<main>
<div class="container">
  <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="col-lg-7 col-md-9">

      <div class="card mb-3">
        <div class="card-body">

          <div class="pt-4 pb-2">
            <h5 class="card-title text-center pb-0 fs-4">Company Registration</h5>
            <p class="text-center small">Enter company & branch details to register</p>
          </div>

          <?= $message ?>

          <form method="post" class="row g-3 needs-validation" novalidate>
            
            <!-- Company Fields -->
            <div class="col-12">
              <label class="form-label">Company Name</label>
              <input type="text" name="company_name" class="form-control" required>
            </div>
            <div class="col-12"><label class="form-label">Address Line 1</label><input type="text" name="addr1" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Address Line 2</label><input type="text" name="addr2" class="form-control"></div>
            <div class="col-6"><label class="form-label">Area</label><input type="text" name="area" class="form-control"></div>
            <div class="col-6"><label class="form-label">Country</label><input type="text" name="country" class="form-control" required></div>
            <div class="col-6"><label class="form-label">State</label><input type="text" name="state" class="form-control" required></div>
            <div class="col-6"><label class="form-label">City</label><input type="text" name="city" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Zip</label><input type="text" name="zip" class="form-control"></div>
            <div class="col-6">
              <label class="form-label">Type of Registration</label>
              <select name="registration_type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="GST">GST</option>
                <option value="Udyam">Udyam</option>
                <option value="Partnership">Partnership</option>
                <option value="LLP">LLP</option>
                <option value="LLM">LLM</option>
                <option value="Firm">Firm</option>
                <option value="Others">Others</option>
              </select>
            </div>
            <div class="col-12"><label class="form-label">Registration Number</label><input type="text" name="registration_number" class="form-control"></div>

            <!-- Branch Section Toggle -->
            <div class="col-12">
              <button type="button" class="btn btn-outline-secondary w-100" onclick="toggleBranchForm()">+ Add Branch</button>
            </div>

            <!-- Branch Fields (hidden by default) -->
            <div id="branch_form" style="display:none; margin-top:15px; border:1px solid #ddd; padding:15px; border-radius:5px;">
              <h6>Branch Details</h6>
              <div class="col-12"><label class="form-label">Branch Name</label><input type="text" name="branch_name" class="form-control"></div>
              <div class="col-12"><label class="form-label">Address Line 1</label><input type="text" name="branch_addr1" class="form-control"></div>
              <div class="col-12"><label class="form-label">Address Line 2</label><input type="text" name="branch_addr2" class="form-control"></div>
              <div class="col-6"><label class="form-label">Area</label><input type="text" name="branch_area" class="form-control"></div>
              <div class="col-6"><label class="form-label">Country</label><input type="text" name="branch_country" class="form-control"></div>
              <div class="col-6"><label class="form-label">State</label><input type="text" name="branch_state" class="form-control"></div>
              <div class="col-6"><label class="form-label">City</label><input type="text" name="branch_city" class="form-control"></div>
              <div class="col-6"><label class="form-label">Zip</label><input type="text" name="branch_zip" class="form-control"></div>
              <div class="col-6"><label class="form-label">Contact Number</label><input type="text" name="branch_contact" class="form-control"></div>
            </div>

            <div class="col-12"><button class="btn btn-primary w-100" type="submit">Register Company</button></div>
            <div class="col-12 text-center"><a href="../index.php" class="btn btn-outline-secondary w-100">🌐 Public Dashboard</a></div>
          </form>

        </div>
      </div>
    </div>
  </section>
</div>
</main>

<script>
function toggleBranchForm() {
  var x = document.getElementById("branch_form");
  x.style.display = (x.style.display === "none") ? "block" : "none";
}
</script>
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
