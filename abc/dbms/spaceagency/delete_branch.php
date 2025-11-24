<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM Branch WHERE Branch_ID=$id");
header("Location: view_branches.php");
?>
