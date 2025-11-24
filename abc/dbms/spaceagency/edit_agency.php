<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM Space_Agency WHERE Agency_ID = $id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $hq = $_POST['headquarters'];
    $year = $_POST['year'];
    $contact = $_POST['contact'];

    $conn->query("UPDATE Space_Agency 
                  SET Name='$name', Headquarters='$hq', Established_Year='$year', Contact_Info='$contact'
                  WHERE Agency_ID=$id");

    header("Location: view_agencies.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Agency</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Space Agency</h2>

<form method="POST" class="mt-4">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="<?php echo $row['Name']; ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Headquarters</label>
    <input type="text" name="headquarters" class="form-control" value="<?php echo $row['Headquarters']; ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Established Year</label>
    <input type="number" name="year" class="form-control" value="<?php echo $row['Established_Year']; ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Contact Info</label>
    <input type="text" name="contact" class="form-control" value="<?php echo $row['Contact_Info']; ?>" required>
  </div>
  <button type="submit" class="btn btn-success">Update</button>
  <a href="view_agency.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
