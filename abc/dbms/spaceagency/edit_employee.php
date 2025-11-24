<?php
include 'db.php';
$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $des = $_POST['des'];
    $sal = $_POST['sal'];
    $date = $_POST['date'];
    $bid = $_POST['bid'];

    $sql = "UPDATE Employee SET Name='$name', Designation='$des', Salary='$sal', Date_of_Joining='$date', Branch_ID='$bid' WHERE Employee_ID=$id";
    $conn->query($sql);
    header("Location: view_employees.php");
}
$result = $conn->query("SELECT * FROM Employee WHERE Employee_ID=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Employee</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Edit Employee</h2>
  <form method="POST">
    <input type="text" name="name" value="<?= $row['Name'] ?>" class="form-control mb-2" required>
    <input type="text" name="des" value="<?= $row['Designation'] ?>" class="form-control mb-2" required>
    <input type="number" name="sal" value="<?= $row['Salary'] ?>" class="form-control mb-2" required>
    <input type="date" name="date" value="<?= $row['Date_of_Joining'] ?>" class="form-control mb-2" required>
    <input type="number" name="bid" value="<?= $row['Branch_ID'] ?>" class="form-control mb-2" required>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</body>
</html>
