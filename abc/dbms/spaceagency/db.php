<?php
// Database configuration
$servername = "127.0.0.1";   // or "localhost"
$username   = "root";
$password   = "";
$database   = "sadb";        // ✅ your actual database name
$port       = 3307;          // ✅ your MySQL port

// Create connection
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    // You can uncomment the line below for testing
    // echo "✅ Connected successfully to Database: $database on port $port";
}
?>

