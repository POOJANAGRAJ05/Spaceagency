<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Assets | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body{background:#f4f7fa} .container{margin-top:50px} thead{background:linear-gradient(90deg,#007bff,#00c6ff);color:#fff}</style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">💻 Assets</h2>

  <div class="mb-4 search-bar">
    <form method="GET" class="d-flex justify-content-center">
      <input type="text" name="search" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>" placeholder="Search by asset name or type" class="form-control w-50 me-2">
      <button class="btn btn-primary">Search</button>
    </form>
  </div>

  <table class="table table-bordered table-hover text-center align-middle">
    <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Purchased</th><th>Agency ID</th><th>Actions</th></tr></thead>
    <tbody>
      <?php
        $s = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $sql = "SELECT * FROM Asset WHERE Asset_Name LIKE '%$s%' OR Type LIKE '%$s%' ORDER BY Asset_ID DESC";
        $res = $conn->query($sql);
        if($res->num_rows>0){
          while($r=$res->fetch_assoc()){
            echo "<tr>
                    <td>{$r['Asset_ID']}</td>
                    <td>{$r['Asset_Name']}</td>
                    <td>{$r['Type']}</td>
                    <td>{$r['Purchase_Date']}</td>
                    <td>{$r['Agency_ID']}</td>
                    <td>
                      <a href='edit_asset.php?id={$r['Asset_ID']}' class='btn btn-sm btn-warning me-1'>Edit</a>
                      <a href='delete_asset.php?id={$r['Asset_ID']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this asset?');\">Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-muted'>No assets found.</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <div class="text-center mt-3"><a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a></div>
</div>
</body>
</html>
