<?php
include 'db.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM Space_Agency WHERE Name LIKE '%$search%' OR Headquarters LIKE '%$search%'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Space Agencies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-center text-primary mb-4">🚀 Space Agencies</h2>
    <form method="GET" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by Name or HQ" value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-primary">Search</button>
    </form>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Headquarters</th><th>Established Year</th><th>Contact</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['Agency_ID'] ?></td>
          <td><?= $row['Name'] ?></td>
          <td><?= $row['Headquarters'] ?></td>
          <td><?= $row['Established_Year'] ?></td>
          <td><?= $row['Contact_Info'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
wsa 3