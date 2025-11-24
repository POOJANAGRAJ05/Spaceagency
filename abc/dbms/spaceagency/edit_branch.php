<?php
include 'db.php';
$id = $_GET['id'];

if(isset($_POST['update'])){
    $loc = $_POST['loc'];
    $year = $_POST['year'];
    $aid = $_POST['aid'];

    $sql = "UPDATE Branch SET Location='$loc', Established_Year='$year', Agency_ID='$aid' WHERE Branch_ID=$id";
    $conn->query($sql);
    header("Location: view_branches.php");
}
$result = $conn->query("SELECT * FROM Branch WHERE Branch_ID=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Branch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Edit Branch</h2>
  <form method="POST">
    <input type="text" name="loc" value="<?= $row['Location'] ?>" class="form-control mb-2" required>
    <input type="number" name="year" value="<?= $row['Established_Year'] ?>" class="form-control mb-2" required>
    <input type="number" name="aid" value="<?= $row['Agency_ID'] ?>" class="form-control mb-2" required>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</body>
</html>
