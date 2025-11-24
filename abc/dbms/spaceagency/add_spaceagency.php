<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Space Agency | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: radial-gradient(circle at top left, #0b0c10, #1f2833);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      max-width: 700px;
      margin-top: 70px;
      background: #1f2833;
      padding: 40px;
      border-radius: 18px;
      box-shadow: 0 4px 25px rgba(0,0,0,0.5);
    }
    h2 {
      color: #66fcf1;
      font-weight: 700;
      text-align: center;
    }
    label {
      color: #c5c6c7;
      font-weight: 500;
    }
    .form-control {
      background: #0b0c10;
      color: #fff;
      border: 1px solid #45a29e;
      border-radius: 10px;
      padding: 10px;
    }
    .form-control:focus {
      border-color: #66fcf1;
      box-shadow: 0 0 5px #66fcf1;
    }
    .btn-custom {
      background-color: #45a29e;
      border: none;
      color: #fff;
      padding: 12px 22px;
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s;
      width: 100%;
    }
    .btn-custom:hover {
      background-color: #66fcf1;
      color: #0b0c10;
      transform: scale(1.05);
    }
    .back-btn {
      text-decoration: none;
      color: #66fcf1;
      font-weight: 500;
      display: inline-block;
      margin-top: 15px;
    }
    .back-btn:hover {
      color: #45a29e;
    }
  </style>
</head>
<body>

<div class="container">
  <h2><i class="bi bi-building text-info"></i> Add Space Agency</h2>
  <form method="POST" action="">
    <div class="mb-3 mt-4">
      <label for="Name" class="form-label">Agency Name</label>
      <input type="text" class="form-control" id="Name" name="Name" required>
    </div>

    <div class="mb-3">
      <label for="Headquarters" class="form-label">Headquarters</label>
      <input type="text" class="form-control" id="Headquarters" name="Headquarters" required>
    </div>

    <div class="mb-3">
      <label for="Established_Year" class="form-label">Established Year</label>
      <input type="number" class="form-control" id="Established_Year" name="Established_Year" min="1900" max="2099" required>
    </div>

    <div class="mb-3">
      <label for="Contact_Info" class="form-label">Contact Information</label>
      <input type="text" class="form-control" id="Contact_Info" name="Contact_Info" required>
    </div>

    <button type="submit" class="btn btn-custom mt-3">Add Agency</button>
  </form>

  <a href="Adddashbrd.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back</a>
</div>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $Name = $_POST['Name'];
  $Headquarters = $_POST['Headquarters'];
  $Established_Year = $_POST['Established_Year'];
  $Contact_Info = $_POST['Contact_Info'];

  $sql = "INSERT INTO Space_Agency (Name, Headquarters, Established_Year, Contact_Info)
          VALUES ('$Name', '$Headquarters', '$Established_Year', '$Contact_Info')";

  if ($conn->query($sql)) {
      echo "<script>alert('✅ Space Agency Added Successfully!'); window.location.href='view_agencies.php';</script>";
  } else {
      echo "<script>alert('❌ Error adding agency: " . $conn->error . "');</script>";
  }
}
?>
