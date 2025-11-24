<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Asset | Space DBMS</title>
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
  <h2><i class="bi bi-cpu text-info"></i> Add Asset</h2>
  <form method="POST" action="">
    <div class="mb-3 mt-4">
      <label class="form-label">Asset Name</label>
      <input type="text" class="form-control" name="Asset_Name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Type</label>
      <input type="text" class="form-control" name="Type" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Purchase Date</label>
      <input type="date" class="form-control" name="Purchase_Date" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Agency ID</label>
      <input type="number" class="form-control" name="Agency_ID" required>
    </div>

    <button type="submit" class="btn btn-custom mt-3">Add Asset</button>
  </form>

  <a href="Adddashbrd.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back</a>
</div>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $Asset_Name = $_POST['Asset_Name'];
  $Type = $_POST['Type'];
  $Purchase_Date = $_POST['Purchase_Date'];
  $Agency_ID = $_POST['Agency_ID'];

  $sql = "INSERT INTO Asset (Asset_Name, Type, Purchase_Date, Agency_ID)
          VALUES ('$Asset_Name', '$Type', '$Purchase_Date', '$Agency_ID')";

  if ($conn->query($sql)) {
      echo "<script>alert('✅ Asset Added Successfully!'); window.location.href='view_assets.php';</script>";
  } else {
      echo "<script>alert('❌ Error: " . $conn->error . "');</script>";
  }
}
?>
