<?php
include 'db.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT b.Branch_ID, b.Location, b.Established_Year, s.Name AS Agency_Name
          FROM Branch b JOIN Space_Agency s ON b.Agency_ID = s.Agency_ID
          WHERE b.Location LIKE '%$search%' OR s.Name LIKE '%$search%'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Branches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-center text-success mb-4">🏢 Space Agency Branches</h2>
    <form method="GET" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by Location or Agency" value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-success">Search</button>
    </form>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr><th>ID</th><th>Location</th><th>Established Year</th><th>Agency Name</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['Branch_ID'] ?></td>
          <td><?= $row['Location'] ?></td>
          <td><?= $row['Established_Year'] ?></td>
          <td><?= $row['Agency_Name'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
