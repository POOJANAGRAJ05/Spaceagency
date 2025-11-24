<?php
// add_data.php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>➕ Add Data | Space DBMS</title>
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
  <a href="add_data.php" style="background-color:#00bcd4;color:#fff;">➕ Add Data</a>
  <a href="view_data.php">📋 View Data</a>
  <a href="dashboard_run_query.php">🧩 Run SQL Query</a>
</div>

<div class="main">
  <h2>➕ Add New Data</h2>
  <p class="text-secondary">Select a table and fill the form to insert a new record.</p>

  <form action="insert_data.php" method="POST" class="mt-4">
    <div class="mb-3">
      <label class="form-label">Table Name</label>
      <select class="form-select" name="table">
        <option value="employee">Employee</option>
        <option value="project">Project</option>
        <option value="branch">Branch</option>
        <option value="asset">Asset</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Field Values (comma-separated)</label>
      <input type="text" name="values" class="form-control" placeholder="e.g., 'John', 'Engineer', 50000">
    </div>

    <button type="submit" class="btn btn-info">Insert Data</button>
  </form>
</div>

</body>
</html>
