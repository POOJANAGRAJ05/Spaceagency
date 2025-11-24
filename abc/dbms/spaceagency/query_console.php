<?php
include('db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SQL Query Console | Space Agency DB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #0b132b;
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      margin-top: 50px;
    }
    .console-box {
      background: #1c2541;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 15px rgba(255,255,255,0.1);
    }
    textarea {
      width: 100%;
      height: 120px;
      background: #3a506b;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px;
      resize: none;
    }
    table {
      background: #1c2541;
      color: #fff;
    }
    th {
      background: #5bc0be;
      color: #000;
    }
    .btn-run {
      background-color: #5bc0be;
      border: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn-run:hover {
      background-color: #3a506b;
      color: #fff;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="text-center mb-4">🛰 SQL Query Console</h2>
  <div class="console-box">
    <form method="POST">
      <label for="query" class="form-label">Enter your SQL query below:</label>
      <textarea name="query" placeholder="Example: SELECT * FROM Employee;"></textarea>
      <div class="text-center mt-3">
        <button type="submit" name="run" class="btn btn-run px-4">Run Query</button>
      </div>
    </form>
  </div>

  <div class="mt-4">
    <?php
    if (isset($_POST['run'])) {
      $query = trim($_POST['query']);
      if ($query != "") {
        $result = $conn->query($query);
        if ($result) {
          if ($result instanceof mysqli_result) {
            echo "<h5 class='mt-4'>Query Result:</h5>";
            echo "<div class='table-responsive'><table class='table table-bordered table-striped'>";
            echo "<thead><tr>";
            while ($fieldinfo = $result->fetch_field()) {
              echo "<th>{$fieldinfo->name}</th>";
            }
            echo "</tr></thead><tbody>";
            while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              foreach ($row as $data) {
                echo "<td>{$data}</td>";
              }
              echo "</tr>";
            }
            echo "</tbody></table></div>";
          } else {
            echo "<p class='text-success mt-3'>✅ Query executed successfully!</p>";
          }
        } else {
          echo "<p class='text-danger mt-3'>❌ Error: " . $conn->error . "</p>";
        }
      } else {
        echo "<p class='text-warning mt-3'>⚠️ Please enter a query.</p>";
      }
    }
    ?>
  </div>
</div>

</body>
</html>
