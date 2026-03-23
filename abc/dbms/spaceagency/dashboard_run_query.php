<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🧩 Run SQL Query | Space Agency Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background: #0d1117;
  color: #fff;
  font-family: 'Poppins', sans-serif;
}
.sidebar {
  background: #161b22;
  height: 100vh;
  position: fixed;
  width: 250px;
  padding-top: 30px;
}
.sidebar a {
  display: block;
  color: #bbb;
  text-decoration: none;
  padding: 12px 20px;
  border-radius: 10px;
  margin: 5px 15px;
  transition: 0.3s;
}
.sidebar a:hover, .sidebar a.active {
  background: #00bcd4;
  color: #fff;
}
.main-content {
  margin-left: 270px;
  padding: 30px;
}
.card {
  background: linear-gradient(145deg, #1f2633, #2b3242);
  border-radius: 15px;
  padding: 25px;
  color: white;
}
textarea {
  width: 100%;
  height: 200px;
  background: #0d1117;
  color: #00eaff;
  border: 1px solid #00bcd4;
  border-radius: 10px;
  padding: 15px;
  font-family: monospace;
}
.btn-run {
  background: #00bcd4;
  border: none;
  border-radius: 25px;
  padding: 10px 30px;
  color: white;
  font-weight: 500;
  transition: 0.3s;
}
.btn-run:hover {
  background: #009db3;
}
table {
  color: #fff;
}
th {
  background: #00bcd4;
  color: #fff;
}
.footer {
  text-align: center;
  color: #888;
  margin-top: 40px;
}
select {
  background: #1f2633;
  color: white;
  border-radius: 10px;
  border: 1px solid #00bcd4;
  padding: 10px;
  width: 100%;
  margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="sidebar">
  <h4 class="text-center text-white mb-4">🌌 Space DBMS</h4>
  <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="Adddashbrd.php"><i class="bi bi-plus-circle"></i> Add Data</a>
  <a href="view_index.php"><i class="bi bi-table"></i> View Data</a>
  <a href="dashboard_run_query.php" class="active"><i class="bi bi-terminal"></i> Run SQL</a>
</div>

<div class="main-content">
  <h2 class="mb-4">🧩 SQL Query Execution</h2>

  <div class="card">
    <form method="post">
      <label for="querySelect">💡 Choose a Predefined Query:</label>
      <select id="querySelect" onchange="setQuery(this.value)">
        <option value="">-- Select a Query --</option>
        <option value="SELECT * FROM employee;">View All Employees</option>
        <option value="SELECT * FROM branch;">View All Branches</option>
        <option value="SELECT * FROM project;">View All Projects</option>
        <option value="SELECT e.Name, b.Location FROM employee e JOIN branch b ON e.Branch_ID = b.Branch_ID;">Employee and their Branch</option>
        <option value="SELECT p.Title, p.Status, b.Location FROM project p JOIN branch b ON p.Branch_ID = b.Branch_ID;">Project Details by Branch</option>
        <option value="SELECT COUNT(Employee_ID) AS Total_Employees FROM employee;">Total Employees Count</option>
        <option value="SELECT 
    e.Employee_ID,
    e.Name AS Employee_Name,
    e.Designation,
    e.Salary,
    e.Date_of_Joining,
    p.Project_ID,
    p.Title AS Project_Title
FROM Employee_Project ep
JOIN Employee e ON ep.Employee_ID = e.Employee_ID
JOIN Project p ON ep.Project_ID = p.Project_ID
WHERE ep.Project_ID = 1;
">check employee working on particular project</option>
<option value="SELECT
    p.Project_ID,
    p.Title AS Project_Title,
    e.Employee_ID,
    e.Name AS Employee_Name,
    e.Designation AS Employee_Designation
FROM Employee_Project ep
JOIN Employee e ON ep.Employee_ID = e.Employee_ID
JOIN Project p ON ep.Project_ID = p.Project_ID
ORDER BY p.Project_ID, e.Employee_ID;
">check all projectto employee map </option>
      </select>

      <label for="query">✍ Write or Edit SQL Query:</label>
      <textarea id="query" name="query" placeholder="Type your SQL query here..."><?php if(isset($_POST['query'])) echo htmlspecialchars($_POST['query']); ?></textarea>
      <br><br>
      <button type="submit" class="btn-run">▶ Run Query</button>
    </form>
  </div>

  <div class="mt-4">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["query"])) {
        $query = trim($_POST["query"]);
        echo "<h4 class='mt-4'>📊 Query Result:</h4>";

        try {
            // Detect first word
            $firstWord = strtolower(strtok($query, " \t\n\r\0\x0B"));

            if ($firstWord === 'select' || stripos($query, 'select') === 0) {
                // Single SELECT query
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    echo "<div class='table-responsive'><table class='table table-bordered mt-3'><thead><tr>";
                    $fields = $result->fetch_fields();
                    foreach ($fields as $field) echo "<th>{$field->name}</th>";
                    echo "</tr></thead><tbody>";
                    $result->data_seek(0);
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($row as $val) echo "<td>" . htmlspecialchars($val) . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table></div>";
                } else {
                    echo "<p class='text-info mt-3'>No records found.</p>";
                }
            } else {
                // Non-SELECT queries: CREATE, UPDATE, DELETE, etc.
                if ($conn->multi_query($query)) {
                    do {
                        if ($res = $conn->store_result()) {
                            echo "<div class='table-responsive'><table class='table table-bordered mt-3'><thead><tr>";
                            $fields = $res->fetch_fields();
                            foreach ($fields as $field) echo "<th>{$field->name}</th>";
                            echo "</tr></thead><tbody>";
                            while ($row = $res->fetch_assoc()) {
                                echo "<tr>";
                                foreach ($row as $val) echo "<td>" . htmlspecialchars($val) . "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody></table></div>";
                            $res->free();
                        } else {
                            if ($conn->errno) {
                                echo "<p class='text-danger mt-3'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
                            } else {
                                echo "<p class='text-success mt-3'>✅ Statement executed successfully.</p>";
                            }
                        }
                    } while ($conn->more_results() && $conn->next_result());
                } else {
                    echo "<p class='text-danger mt-3'>❌ SQL Error: " . htmlspecialchars($conn->error) . "</p>";
                }
            }
        } catch (Exception $e) {
            echo "<p class='text-danger mt-3'>Exception: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    ?>
  </div>

  <div class="footer">© <?= date('Y') ?> Space Research Management Dashboard</div>
</div>

<script>
function setQuery(q){
  document.getElementById('query').value = q;
}
</script>

</body>
</html>