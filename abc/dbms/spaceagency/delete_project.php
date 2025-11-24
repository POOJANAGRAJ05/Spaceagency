<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM Project WHERE Project_ID=$id");
header("Location: view_project.php");
?>
