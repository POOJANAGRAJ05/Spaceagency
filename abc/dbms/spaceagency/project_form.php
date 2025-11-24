<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Project</h2>
<form method="POST">
  <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control"></div>
  <div class="mb-3"><label>Start Date</label><input type="date" name="start" class="form-control"></div>
  <div class="mb-3"><label>End Date</label><input type="date" name="end" class="form-control"></div>
  <div class="mb-3"><label>Status</label><input type="text" name="status" class="form-control"></div>
  <div class="mb-3"><label>Branch ID</label><input type="number" name="branch_id" class="form-control"></div>
  <button type="submit" name="submit" class="btn btn-primary">Save</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $status = $_POST['status'];
    $branch_id = $_POST['branch_id'];

    $sql = "INSERT INTO Project (Title, Start_Date, End_Date, Status, Branch_ID) 
            VALUES ('$title','$start','$end','$status','$branch_id')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Project added!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
