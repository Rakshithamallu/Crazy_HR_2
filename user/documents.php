<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users_login.php");
    exit;
}
include "../dbconnection.php";

$user_id = $_SESSION['user_id'];
$company_id = $_SESSION['company_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['document'])) {
    $doc_name = $_POST['document_name'];
    $file_name = $_FILES['document']['name'];
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $target_file = $target_dir . basename($file_name);

    if (move_uploaded_file($_FILES['document']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO documents (user_id, company_id, document_name, file_path) 
                VALUES ('$user_id', '$company_id', '$doc_name', '$target_file')";
        if (mysqli_query($conn, $sql)) {
            $message = "✅ Document uploaded successfully!";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $message = "❌ Failed to upload file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Document - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Upload Document</h2>
  <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Document Name</label>
      <input type="text" name="document_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Choose File</label>
      <input type="file" name="document" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="user_dashboard.php" class="btn btn-secondary">Back</a>
  </form>
</body>
</html>
