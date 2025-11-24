<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Employee-Project | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: radial-gradient(circle at top left, #0b0c10, #1f2833); color: #ffffff; font-family: 'Poppins', sans-serif; }
    .container { max-width: 700px; margin-top: 70px; background: #1f2833; padding: 40px; border-radius: 18px; box-shadow: 0 4px 25px rgba(0,0,0,0.5); }
    h2 { color: #66fcf1; text-align: center; font-weight: 700; }
    label { color: #c5c6c7; }
    .form-control { background: #0b0c10; border: 1px solid #45a29e; color: #fff; border-radius: 10px; }
    .btn-custom { background-color: #45a29e; border: none; color: #fff; border-radius: 10px; padding: 12px 22px; font-weight: 600; width: 100%; }
  </style>
</head>
<body>

<div class="container">
  <h2><i class="bi bi-people text-info"></i> Assign Employee to Project</h2>
  <form method="POST" action="">
    <div class="mb-3 mt-4">
      <label class="form-label">Employee ID</label>
      <input type="number" class="form-control" name="Employee_ID" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Project ID</label>
      <input type="number" class="form-control" name="Project_ID" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Role</label>
      <input type="text" class="form-control" name="Role" required>
    </div>

    <button type="submit" class="btn btn-custom mt-3">Assign Employee</button>
  </form>

  <a href="Adddashbrd.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back</a>
</div>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $Employee_ID = $_POST['Employee_ID'];
  $Project_ID = $_POST['Project_ID'];
  $Role = $_POST['Role'];

  $sql = "INSERT INTO Employee_Project (Employee_ID, Project_ID, Role)
          VALUES ('$Employee_ID', '$Project_ID', '$Role')";

  if ($conn->query($sql)) {
      echo "<script>alert('✅ Employee Assigned to Project Successfully!'); window.location.href='view_employee_project.php';</script>";
  } else {
      echo "<script>alert('❌ Error assigning employee: " . $conn->error . "');</script>";
  }
}
?>
