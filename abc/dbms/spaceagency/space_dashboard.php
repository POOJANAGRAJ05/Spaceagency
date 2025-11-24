<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🚀 Space DBMS Unified Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {font-family:'Poppins',sans-serif;background:#f4f6fb;margin:0;}
  .sidebar {width:260px;background:#0d1b2a;color:#fff;position:fixed;height:100%;padding:25px 15px;}
  .sidebar h3{font-weight:bold;color:#00b4d8;margin-bottom:25px;}
  .sidebar a{display:block;color:#fff;padding:10px 15px;margin-bottom:10px;border-radius:8px;
             text-decoration:none;transition:0.3s;}
  .sidebar a:hover{background:#00b4d8;color:#0d1b2a;font-weight:600;}
  .main{margin-left:280px;padding:30px;}
  h1{color:#023e8a;font-weight:bold;margin-bottom:20px;}
  .card{border:none;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.1);}
  .search-box{width:280px;margin-bottom:20px;}
  table{width:100%;border-collapse:collapse;margin-top:10px;}
  th{background:#023e8a;color:#fff;padding:10px;text-align:center;}
  td{border:1px solid #ddd;padding:8px;text-align:center;}
  tr:nth-child(even){background:#f1f5ff;}
  tr:hover{background:#dbeafe;}
  .btn-sm{padding:3px 8px;font-size:0.85em;}
</style>
</head>
<body>

<div class="sidebar">
  <h3>🚀 Space DBMS</h3>
  <a href="Adddashbrd.php">➕ Add Data</a>
  <a href="view_index.php">📋 View Data</a>
  <a href="space_dashboard.php">🌐 All-in-One</a>
  <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="main">
  <h1>🌌 Space Agency Data Overview</h1>

  <!-- Search Bar -->
  <input type="text" id="searchInput" class="form-control search-box" placeholder="🔍 Search anything...">

  <div class="card p-3">
    <h5 class="text-primary">All Combined Data</h5>
    <div class="table-responsive">
      <table id="dataTable">
        <thead>
          <tr>
            <th>Agency</th>
            <th>Branch</th>
            <th>Employee</th>
            <th>Designation</th>
            <th>Project</th>
            <th>Asset</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT sa.Agency_ID, sa.Name AS AgencyName,
                       b.Branch_ID, b.Location AS BranchLocation,
                       e.Employee_ID, e.Name AS EmployeeName, e.Designation,
                       p.Project_ID, p.Title AS ProjectTitle,
                       a.Asset_ID, a.Asset_Name
                FROM Space_Agency sa
                LEFT JOIN Branch b ON sa.Agency_ID = b.Agency_ID
                LEFT JOIN Employee e ON b.Branch_ID = e.Branch_ID
                LEFT JOIN Project p ON b.Branch_ID = p.Branch_ID
                LEFT JOIN Asset a ON sa.Agency_ID = a.Agency_ID
                ORDER BY sa.Agency_ID";
        $res = $conn->query($sql);
        if ($res->num_rows > 0) {
          while ($r = $res->fetch_assoc()) {
            echo "<tr>
                    <td>{$r['AgencyName']}</td>
                    <td>{$r['BranchLocation']}</td>
                    <td>{$r['EmployeeName']}</td>
                    <td>{$r['Designation']}</td>
                    <td>{$r['ProjectTitle']}</td>
                    <td>{$r['Asset_Name']}</td>
                    <td>
                      <a href='edit_agency.php?id={$r['Agency_ID']}' class='btn btn-warning btn-sm'>Edit</a>
                      <a href='delete_agency.php?id={$r['Agency_ID']}' class='btn btn-danger btn-sm'>Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7'>No records found.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  // 🔎 Live search filtering
  const input = document.getElementById("searchInput");
  input.addEventListener("keyup", function() {
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("#dataTable tbody tr");
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
    });
  });
</script>

</body>
</html>
