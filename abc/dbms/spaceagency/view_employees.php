<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Records</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f7fa;
    }
    .container {
      margin-top: 50px;
    }
    .table thead {
      background: linear-gradient(90deg, #007bff, #00c6ff);
      color: white;
    }
    .btn-edit {
      background-color: #28a745;
      color: white;
    }
    .btn-delete {
      background-color: #dc3545;
      color: white;
    }
    .btn-edit:hover, .btn-delete:hover {
      opacity: 0.9;
    }
    .search-bar {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    h2 {
      color: #333;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="text-center mb-4">👨‍🚀 Employee Management</h2>

  <!-- 🔍 Search Bar -->
  <div class="search-bar mb-4">
    <form method="GET" class="d-flex justify-content-center">
      <input type="text" name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" 
             placeholder="Search by Employee Name or Designation" class="form-control w-50 me-2">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>
  </div>

  <!-- 📊 Employee Table -->
  <table class="table table-bordered table-hover align-middle text-center">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Designation</th>
        <th>Salary</th>
        <th>Date of Joining</th>
        <th>Branch ID</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $query = "SELECT * FROM Employee WHERE Name LIKE '%$search%' OR Designation LIKE '%$search%'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['Employee_ID']}</td>
                    <td>{$row['Name']}</td>
                    <td>{$row['Designation']}</td>
                    <td>₹{$row['Salary']}</td>
                    <td>{$row['Date_of_Joining']}</td>
                    <td>{$row['Branch_ID']}</td>
                    <td>
                      <a href='edit_employee.php?id={$row['Employee_ID']}' class='btn btn-sm btn-edit me-2'>✏️ Edit</a>
                      <a href='delete_employee.php?id={$row['Employee_ID']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure you want to delete this record?');\">🗑️ Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7' class='text-muted'>No records found.</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
  </div>
</div>

</body>
</html>
