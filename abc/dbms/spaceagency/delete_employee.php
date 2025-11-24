<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM Employee WHERE Employee_ID=$id");
header("Location: view_employees.php");
?>
