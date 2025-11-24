<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Run SQL Query | Space DBMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #0d1117; color: #fff; font-family: 'Poppins', sans-serif; padding: 30px; }
.container { max-width: 1000px; margin: auto; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; }
th, td { border: 1px solid #444; padding: 8px; text-align: center; }
th { background: #00bcd4; color: #000; }
a { color: #00bcd4; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
<h2>🧩 SQL Query Execution</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = trim($_POST['sql_query'] ?? '');
    if ($query === '') {
        echo "<p style='color:#f66;'>⚠️ No SQL query entered.</p>";
    } else {
        try {
            $result = $conn->query($query);
            if ($result === TRUE) {
                echo "<p style='color:#0f0;'>✅ Query executed successfully.</p>";
            } elseif ($result instanceof mysqli_result) {
                echo "<table><tr>";
                while ($field = $result->fetch_field()) {
                    echo "<th>{$field->name}</th>";
                }
                echo "</tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $val) echo "<td>".htmlspecialchars($val)."</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p style='color:#f66;'>❌ Query failed: " . $conn->error . "</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color:#f66;'>Error: ".$e->getMessage()."</p>";
        }
    }
}
?>
<p class="mt-4"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
