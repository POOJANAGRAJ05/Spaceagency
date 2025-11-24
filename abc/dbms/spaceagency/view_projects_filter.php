<?php
include 'db.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$query = "SELECT p.Project_ID, p.Title, p.Start_Date, p.End_Date, p.Status, b.Location AS Branch_Location
          FROM Project p JOIN Branch b ON p.Branch_ID = b.Branch_ID WHERE 1=1";
if (!empty($search)) $query .= " AND (p.Title LIKE '%$search%')";
if (!empty($status)) $query .= " AND p.Status = '$status'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Projects</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h2 class="text-center text-warning mb-4">🛰️ Space Projects</h2>
    <form method="GET" class="row g-3 mb-3">
      <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search by Title" value="<?php echo htmlspecialchars($search); ?>">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">All Statuses</option>
          <option value="Active" <?= ($status == 'Active') ? 'selected' : '' ?>>Active</option>
          <option value="Completed" <?= ($status == 'Completed') ? 'selected' : '' ?>>Completed</option>
          <option value="Planned" <?= ($status == 'Planned') ? 'selected' : '' ?>>Planned</option>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-warning w-100">Filter</button>
      </div>
    </form>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr><th>ID</th><th>Title</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Branch Location</th></tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['Project_ID'] ?></td>
          <td><?= $row['Title'] ?></td>
          <td><?= $row['Start_Date'] ?></td>
          <td><?= $row['End_Date'] ?></td>
          <td><?= $row['Status'] ?></td>
          <td><?= $row['Branch_Location'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
