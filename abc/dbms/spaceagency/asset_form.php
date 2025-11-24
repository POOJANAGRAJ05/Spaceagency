<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Asset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Asset</h2>
<form method="POST">
  <div class="mb-3"><label>Asset Name</label><input type="text" name="name" class="form-control"></div>
  <div class="mb-3"><label>Type</label><input type="text" name="type" class="form-control"></div>
  <div class="mb-3"><label>Purchase Date</label><input type="date" name="pdate" class="form-control"></div>
  <div class="mb-3"><label>Agency ID</label><input type="number" name="agency_id" class="form-control"></div>
  <button type="submit" name="submit" class="btn btn-primary">Save</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $pdate = $_POST['pdate'];
    $agency_id = $_POST['agency_id'];

    $sql = "INSERT INTO Asset (Asset_Name, Type, Purchase_Date, Agency_ID) 
            VALUES ('$name','$type','$pdate','$agency_id')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success mt-3'>Asset added!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
