<?php
include 'db.php';
$id = $_GET['id'];

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $status = $_POST['status'];
    $bid = $_POST['bid'];

    $sql = "UPDATE Project SET Title='$title', Start_Date='$start', End_Date='$end', Status='$status', Branch_ID='$bid' WHERE Project_ID=$id";
    $conn->query($sql);
    header("Location: view_project.php");
}
$result = $conn->query("SELECT * FROM Project WHERE Project_ID=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Edit Project</h2>
  <form method="POST">
    <input type="text" name="title" value="<?= $row['Title'] ?>" class="form-control mb-2" required>
    <input type="date" name="start" value="<?= $row['Start_Date'] ?>" class="form-control mb-2" required>
    <input type="date" name="end" value="<?= $row['End_Date'] ?>" class="form-control mb-2" required>
    <input type="text" name="status" value="<?= $row['Status'] ?>" class="form-control mb-2" required>
    <input type="number" name="bid" value="<?= $row['Branch_ID'] ?>" class="form-control mb-2" required>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</body>
</html>
