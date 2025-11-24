<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📋 View Data | Space DBMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background-color: #0d1117;
  color: #e0e0e0;
  font-family: 'Poppins', sans-serif;
  display: flex;
  min-height: 100vh;
}
.sidebar {
  width: 260px;
  background-color: #111827;
  position: fixed;
  height: 100vh;
  padding-top: 20px;
}
.sidebar a {
  display: block;
  color: #00eaff;
  padding: 12px 25px;
  text-decoration: none;
}
.sidebar a:hover {
  background-color: #00bcd4;
  color: #fff;
  border-radius: 10px;
}
.main {
  margin-left: 260px;
  padding: 40px;
  width: calc(100% - 260px);
}
</style>
</head>
<body>

<div class="sidebar">
  <h4>🚀 Space DBMS</h4>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="add_data.php">➕ Add Data</a>
  <a href="view_data.php" style="background-color:#00bcd4;color:#fff;">📋 View Data</a>
  <a href="dashboard_run_query.php">🧩 Run SQL Query</a>
</div>

<div class="main">
  <h2>📋 View Table Data</h2>
  <p class="text-secondary">Select a table to see its records.</p>

  <form method="GET" class="mb-4">
    <select name="table" class="form-select w-50 d-inline">
      <option value="employee">Employee</option>
      <option value="project">Project</option>
      <option value="branch">Branch</option>
      <option value="asset">Asset</option>
    </select>
    <button class="btn btn-info ms-2" type="submit">View</button>
  </form>

  <?php
  if(isset($_GET['table'])) {
      $table = $_GET['table'];
      $query = "SELECT * FROM $table";
      $result = mysqli_query($conn, $query);

      if($result && mysqli_num_rows($result) > 0) {
          echo "<table class='table table-dark table-bordered'>";
          echo "<thead><tr>";
          while ($fieldinfo = mysqli_fetch_field($result)) {
              echo "<th>{$fieldinfo->name}</th>";
          }
          echo "</tr></thead><tbody>";

          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              foreach ($row as $value) {
                  echo "<td>$value</td>";
              }
              echo "</tr>";
          }

          echo "</tbody></table>";
      } else {
          echo "<p class='text-warning'>No data found in $table table.</p>";
      }
  }
  ?>
</div>

</body>
</html>
