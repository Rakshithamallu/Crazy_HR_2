<?php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

include "../dbconnection.php";

$company_id = $_SESSION['company_id'];

// Fetch uploaded documents for employees of this company
$sql = "SELECT d.document_id, d.user_id, d.file_name, d.uploaded_at, d.status, 
               CONCAT(u.first_name, ' ', u.last_name) AS employee_name
        FROM documents d
        JOIN users u ON d.user_id = u.user_id
        WHERE u.company_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Document Submissions - CrazyHR</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include "company_header.php"; ?>
<?php include "company_sidebar.php"; ?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Document Submissions</h1>
  </div>

  <section class="section">
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered table-hover mt-3">
          <thead class="table-light">
            <tr>
              <th>Employee</th>
              <th>File Name</th>
              <th>Uploaded At</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
              <tr>
                <td><?= $row['employee_name'] ?></td>
                <td><a href="../uploads/<?= $row['file_name'] ?>" target="_blank"><?= $row['file_name'] ?></a></td>
                <td><?= $row['uploaded_at'] ?></td>
                <td>
                  <?php if ($row['status'] == 'Accepted') { ?>
                    <span class="badge bg-success">Accepted</span>
                  <?php } elseif ($row['status'] == 'Rejected') { ?>
                    <span class="badge bg-danger">Rejected</span>
                  <?php } else { ?>
                    <span class="badge bg-warning">Pending</span>
                  <?php } ?>
                </td>
                <td>
                  <a href="update_status.php?type=document&id=<?= $row['document_id'] ?>&status=Accepted" class="btn btn-success btn-sm">Accept</a>
                  <a href="update_status.php?type=document&id=<?= $row['document_id'] ?>&status=Rejected" class="btn btn-danger btn-sm">Reject</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>
</body>
</html>
