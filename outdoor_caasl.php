<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviation_inventory";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get the total number of 'IN DOOR' items
$sql = "SELECT COUNT(*) as total FROM inventory WHERE status = 'OUT DOOR(Have CAASL)'";
$result = $conn->query($sql);

$totalOutdoorCAASL = 0;
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalOutdoorCAASL = $row['total'];
}

$conn->close();
?>
