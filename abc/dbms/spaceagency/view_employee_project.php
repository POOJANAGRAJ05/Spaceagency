<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee-Project Assignments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Employee-Project Assignments</h2>
<table class="table table-bordered table-hover">
  <thead class="table-dark">
    <tr>
      <th>Employee ID</th>
      <th>Project ID</th>
      <th>Role</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $result = $conn->query("SELECT * FROM Employee_Project");
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['Employee_ID']}</td>
                <td>{$row['Project_ID']}</td>
                <td>{$row['Role']}</td>
              </tr>";
    }
    ?>
  </tbody>
</table>
</body>
</html>
