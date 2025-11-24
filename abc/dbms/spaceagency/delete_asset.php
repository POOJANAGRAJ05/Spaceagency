<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM Asset WHERE Asset_ID=$id");
header("Location: view_assets.php");
?>
