<?php
include 'db.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$query = "SELECT a.Asset_ID, a.Asset_Name, a.Type, a.Purchase_Date, s.Name AS Agency_Name
          FROM Asset a JOIN Space_Agency s ON a.Agency_ID = s.Agency_ID WHERE 1=1";
if (!empty($search)) $query .= " AND a.Asset_Name LIKE '%$search%'";
if (!empty($type)) $query .= " AND a.Type = '$type'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-center text-danger mb-4">🧰 Space Assets</h2>
    <form method="GET" class="row g-3 mb-3">
      <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search by Asset Name" value="<?php echo htmlspecialchars($search); ?>">
      </div>
      <div class="col-md-4">
        <select name="type" class="form-select">
          <option value="">All Types</option>
          <option value="Satellite" <?= ($type == 'Satellite') ? 'selected' : '' ?>>Satellite</option>
          <option value="Rocket" <?= ($type == 'Rocket') ? 'selected' : '' ?>>Rocket</option>
          <option value="Telescope" <?= ($type == 'Telescope') ? 'selected' : '' ?>>Telescope</option>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-danger w-100">Filter</button>
      </div>
    </form>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Type</th><th>Purchase Date</th><th>Agency</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['Asset_ID'] ?></td>
          <td><?= $row['Asset_Name'] ?></td>
          <td><?= $row['Type'] ?></td>
          <td><?= $row['Purchase_Date'] ?></td>
          <td><?= $row['Agency_Name'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
