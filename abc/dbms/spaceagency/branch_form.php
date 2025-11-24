<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Branch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Branch</h2>
<form method="POST">
  <div class="mb-3">
    <label>Location</label>
    <input type="text" name="location" class="form-control">
  </div>
  <div class="mb-3">
    <label>Established Year</label>
    <input type="number" name="year" class="form-control">
  </div>
  <div class="mb-3">
    <label>Agency ID</label>
    <input type="number" name="agency_id" class="form-control" required>
  </div>
  <button type="submit" name="submit" class="btn btn-primary">Save</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $location = $_POST['location'];
    $year = $_POST['year'];
    $agency_id = $_POST['agency_id'];

    $sql = "INSERT INTO Branch (Location, Established_Year, Agency_ID) 
            VALUES ('$location','$year','$agency_id')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Branch added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
