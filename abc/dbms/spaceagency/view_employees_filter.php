<?php
include 'db.php';

// Get search and filter inputs
$search = isset($_GET['search']) ? $_GET['search'] : '';
$branch = isset($_GET['branch']) ? $_GET['branch'] : '';

// Fetch all branches for filter dropdown
$branchQuery = "SELECT Branch_ID, Location FROM Branch";
$branchResult = $conn->query($branchQuery);

// Build main query dynamically
$query = "SELECT e.Employee_ID, e.Name, e.Designation, e.Salary, e.Date_of_Joining, b.Location AS Branch_Location 
          FROM Employee e
          JOIN Branch b ON e.Branch_ID = b.Branch_ID
          WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (e.Name LIKE '%$search%' OR e.Designation LIKE '%$search%')";
}
if (!empty($branch)) {
    $query .= " AND e.Branch_ID = '$branch'";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Employees</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f4f8;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }
    .table thead {
      background: #007bff;
      color: white;
    }
    .btn-search {
      background-color: #007bff;
      color: white;
      border: none;
    }
    .btn-search:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card">
    <h2 class="text-center mb-4 text-primary">👩‍🚀 Employee Directory</h2>

    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by Name or Designation" value="<?php echo htmlspecialchars($search); ?>">
      </div>
      <div class="col-md-4">
        <select name="branch" class="form-select">
          <option value="">All Branches</option>
          <?php
          if ($branchResult->num_rows > 0) {
            while ($b = $branchResult->fetch_assoc()) {
              $selected = ($branch == $b['Branch_ID']) ? "selected" : "";
              echo "<option value='{$b['Branch_ID']}' $selected>{$b['Location']}</option>";
            }
          }
          ?>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-search w-100">Apply</button>
      </div>
    </form>

    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Designation</th>
          <th>Salary</th>
          <th>Date of Joining</th>
          <th>Branch Location</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['Employee_ID']}</td>
                    <td>{$row['Name']}</td>
                    <td>{$row['Designation']}</td>
                    <td>₹ {$row['Salary']}</td>
                    <td>{$row['Date_of_Joining']}</td>
                    <td>{$row['Branch_Location']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-center text-muted'>No employees found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
