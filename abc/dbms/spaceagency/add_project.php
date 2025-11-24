<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Project | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: radial-gradient(circle at top left, #0b0c10, #1f2833); color: #ffffff; font-family: 'Poppins', sans-serif; }
    .container { max-width: 700px; margin-top: 70px; background: #1f2833; padding: 40px; border-radius: 18px; box-shadow: 0 4px 25px rgba(0,0,0,0.5); }
    h2 { color: #66fcf1; text-align: center; font-weight: 700; }
    label { color: #c5c6c7; }
    .form-control { background: #0b0c10; border: 1px solid #45a29e; color: #fff; border-radius: 10px; }
    .btn-custom { background-color: #45a29e; border: none; color: #fff; border-radius: 10px; padding: 12px 22px; font-weight: 600; width: 100%; }
  </style>
</head>
<body>

<div class="container">
  <h2><i class="bi bi-kanban text-info"></i> Add Project</h2>
  <form method="POST" action="">
    <div class="mb-3 mt-4">
      <label class="form-label">Title</label>
      <input type="text" class="form-control" name="Title" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Start Date</label>
      <input type="date" class="form-control" name="Start_Date" required>
    </div>

    <div class="mb-3">
      <label class="form-label">End Date</label>
      <input type="date" class="form-control" name="End_Date" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" class="form-control" name="Status" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Branch ID</label>
      <input type="number" class="form-control" name="Branch_ID" required>
    </div>

    <button type="submit" class="btn btn-custom mt-3">Add Project</button>
  </form>

  <a href="Adddashbrd.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back</a>
</div>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $Title = $_POST['Title'];
  $Start_Date = $_POST['Start_Date'];
  $End_Date = $_POST['End_Date'];
  $Status = $_POST['Status'];
  $Branch_ID = $_POST['Branch_ID'];

  $sql = "INSERT INTO Project (Title, Start_Date, End_Date, Status, Branch_ID)
          VALUES ('$Title', '$Start_Date', '$End_Date', '$Status', '$Branch_ID')";

  if ($conn->query($sql)) {
      echo "<script>alert('✅ Project Added Successfully!'); window.location.href='view_projects.php';</script>";
  } else {
      echo "<script>alert('❌ Error: " . $conn->error . "');</script>";
  }
}
?>
