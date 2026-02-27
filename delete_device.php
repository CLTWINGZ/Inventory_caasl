<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Check if the id is provided in the POST request
if (!isset($_POST['id'])) {
    die("Error: ID not provided.");
}

$device_id = (int) $_POST['id'];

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

// Update the status of the device to 'BIN'
$sql = "UPDATE inventory SET status = 'Cannot Use Device' WHERE Iid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $device_id);

if ($stmt->execute() === TRUE) {
    echo "Record updated successfully";
    header("Location: indoor_details.php"); // Redirect back to the indoor details page
} else {
    echo "Error updating record: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
