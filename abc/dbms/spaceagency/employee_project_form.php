<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Assign Employee to Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Assign Employee to Project</h2>
<form method="POST">
  <div class="mb-3"><label>Employee ID</label><input type="number" name="emp_id" class="form-control"></div>
  <div class="mb-3"><label>Project ID</label><input type="number" name="proj_id" class="form-control"></div>
  <div class="mb-3"><label>Role</label><input type="text" name="role" class="form-control"></div>
  <button type="submit" name="submit" class="btn btn-primary">Assign</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $emp_id = $_POST['emp_id'];
    $proj_id = $_POST['proj_id'];
    $role = $_POST['role'];

    $sql = "INSERT INTO Employee_Project (Employee_ID, Project_ID, Role) 
            VALUES ('$emp_id','$proj_id','$role')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Assignment added!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
