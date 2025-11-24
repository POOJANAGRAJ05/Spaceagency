<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Space Agency</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Space Agency</h2>
<form method="POST">
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Headquarters</label>
    <input type="text" name="hq" class="form-control">
  </div>
  <div class="mb-3">
    <label>Established Year</label>
    <input type="number" name="year" class="form-control">
  </div>
  <div class="mb-3">
    <label>Contact Info</label>
    <input type="text" name="contact" class="form-control">
  </div>
  <button type="submit" name="submit" class="btn btn-primary">Save</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $hq = $_POST['hq'];
    $year = $_POST['year'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO Space_Agency (Name, Headquarters, Established_Year, Contact_Info) 
            VALUES ('$name','$hq','$year','$contact')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Agency added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
