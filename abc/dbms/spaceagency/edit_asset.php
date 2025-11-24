<?php
include 'db.php';
$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $aid = $_POST['aid'];

    $sql = "UPDATE Asset SET Asset_Name='$name', Type='$type', Purchase_Date='$date', Agency_ID='$aid' WHERE Asset_ID=$id";
    $conn->query($sql);
    header("Location: view_asset.php");
}
$result = $conn->query("SELECT * FROM Asset WHERE Asset_ID=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Asset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Edit Asset</h2>
  <form method="POST">
    <input type="text" name="name" value="<?= $row['Asset_Name'] ?>" class="form-control mb-2" required>
    <input type="text" name="type" value="<?= $row['Type'] ?>" class="form-control mb-2" required>
    <input type="date" name="date" value="<?= $row['Purchase_Date'] ?>" class="form-control mb-2" required>
    <input type="number" name="aid" value="<?= $row['Agency_ID'] ?>" class="form-control mb-2" required>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</body>
</html>
