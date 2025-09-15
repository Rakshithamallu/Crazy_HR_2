<?php
session_start();
include "../dbconnection.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['company_id'] = $user['company_id'];
        header("Location: user_dashboard.php");
        exit;
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Invalid Email or Password</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>User Login - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-card {
      max-width: 400px;
      width: 100%;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .login-card .card-body {
      padding: 2rem;
    }
    .login-card h4 {
      font-weight: 600;
      margin-bottom: 1rem;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-login {
      border-radius: 10px;
      padding: 10px;
      font-weight: 600;
    }
    .extra-links {
      margin-top: 15px;
      text-align: center;
    }
    .logo {
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .logo img {
      width: 60px;
    }
  </style>
</head>

<body>

  <div class="card login-card">
    <div class="card-body">
      <div class="logo">
        <img src="../assets/img/favicon.png" alt="CrazyHR Logo">
        <h4 class="mt-2">CrazyHR</h4>
      </div>
      <h5 class="text-center mb-3">Login to Your Account</h5>
      
      <?= $message ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 btn-login">Login</button>
      </form>

      <div class="extra-links">
        <p class="mt-3 mb-1">Don’t have an account? <a href="user_register.php">Create one</a></p>
        <p class="mt-2">
          <a href="../index.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-house-door"></i> Public Dashboard
          </a>
        </p>
        <small class="text-muted">© 2025 CrazyHR</small>
      </div>
    </div>
  </div>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
