<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Agencies | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f7fa; }
    .container { margin-top: 50px; }
    thead { background: linear-gradient(90deg,#007bff,#00c6ff); color:#fff; }
    .search-bar { background:#fff; border-radius:10px; padding:15px; box-shadow:0 2px 8px rgba(0,0,0,.1); }
  </style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">🏢 Space Agencies</h2>

  <div class="search-bar mb-4">
    <form method="GET" class="d-flex justify-content-center">
      <input type="text" name="search" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>" placeholder="Search by Name or Headquarters" class="form-control w-50 me-2">
      <button class="btn btn-primary">Search</button>
    </form>
  </div>

  <table class="table table-bordered table-hover align-middle text-center">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Headquarters</th><th>Year</th><th>Contact</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php
        $s = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $sql = "SELECT * FROM Space_Agency WHERE Name LIKE '%$s%' OR Headquarters LIKE '%$s%' ORDER BY Agency_ID DESC";
        $res = $conn->query($sql);
        if($res->num_rows>0){
          while($r=$res->fetch_assoc()){
            echo "<tr>
                    <td>{$r['Agency_ID']}</td>
                    <td>{$r['Name']}</td>
                    <td>{$r['Headquarters']}</td>
                    <td>{$r['Established_Year']}</td>
                    <td>{$r['Contact_Info']}</td>
                    <td>
                      <a href='edit_agency.php?id={$r['Agency_ID']}' class='btn btn-sm btn-warning me-1'>Edit</a>
                      <a href='delete_agency.php?id={$r['Agency_ID']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this agency?');\">Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-muted'>No agencies found.</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <div class="text-center mt-3">
    <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
  </div>
</div>
</body>
</html>
