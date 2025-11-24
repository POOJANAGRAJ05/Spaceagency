<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Employee</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Employee</h2>
<form method="POST">
  <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control"></div>
  <div class="mb-3"><label>Designation</label><input type="text" name="designation" class="form-control"></div>
  <div class="mb-3"><label>Salary</label><input type="number" step="0.01" name="salary" class="form-control"></div>
  <div class="mb-3"><label>Date of Joining</label><input type="date" name="doj" class="form-control"></div>
  <div class="mb-3"><label>Branch ID</label><input type="number" name="branch_id" class="form-control"></div>
  <button type="submit" name="submit" class="btn btn-primary">Save</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $doj = $_POST['doj'];
    $branch_id = $_POST['branch_id'];

    $sql = "INSERT INTO Employee (Name, Designation, Salary, Date_of_Joining, Branch_ID) 
            VALUES ('$name','$designation','$salary','$doj','$branch_id')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Employee added!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
