<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM Space_Agency WHERE Agency_ID = $id");

header("Location: view_agencies.php");
exit();
?>

