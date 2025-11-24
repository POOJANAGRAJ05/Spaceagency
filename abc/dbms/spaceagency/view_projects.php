<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Projects | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body{background:#f4f7fa} .container{margin-top:50px} thead{background:linear-gradient(90deg,#007bff,#00c6ff);color:#fff}</style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">🛰 Projects</h2>

  <div class="mb-4 search-bar">
    <form method="GET" class="d-flex justify-content-center">
      <input type="text" name="search" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>" placeholder="Search by title or status" class="form-control w-50 me-2">
      <button class="btn btn-primary">Search</button>
    </form>
  </div>

  <table class="table table-bordered table-hover text-center align-middle">
    <thead><tr><th>ID</th><th>Title</th><th>Start</th><th>End</th><th>Status</th><th>Branch ID</th><th>Actions</th></tr></thead>
    <tbody>
      <?php
        $s = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $sql = "SELECT * FROM Project WHERE Title LIKE '%$s%' OR Status LIKE '%$s%' ORDER BY Project_ID DESC";
        $res = $conn->query($sql);
        if($res->num_rows>0){
          while($r=$res->fetch_assoc()){
            echo "<tr>
                    <td>{$r['Project_ID']}</td>
                    <td>{$r['Title']}</td>
                    <td>{$r['Start_Date']}</td>
                    <td>{$r['End_Date']}</td>
                    <td>{$r['Status']}</td>
                    <td>{$r['Branch_ID']}</td>
                    <td>
                      <a href='edit_project.php?id={$r['Project_ID']}' class='btn btn-sm btn-warning me-1'>Edit</a>
                      <a href='delete_project.php?id={$r['Project_ID']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this project?');\">Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7' class='text-muted'>No projects found.</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <div class="text-center mt-3"><a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a></div>
</div>
</body>
</html>
