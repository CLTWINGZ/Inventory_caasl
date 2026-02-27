<?php
session_start();

// Include database connection
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itemType = $_POST['itemType'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $description = $_POST['description'];
    $serialNo = $_POST['serialNo'];
    $inventoryNo = $_POST['inventoryNo'];
    $warrantyDate = $_POST['warrantyDate'];
    $cost = $_POST['cost'];
    $purchaseDate = $_POST['purchaseDate'];

    // Insert data into the database
    $sql = "INSERT INTO inventory (itemType, brand, model, description, serialNo, inventoryNo, warrantyDate, cost, purchaseDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssssss", $itemType, $brand, $model, $description, $serialNo, $inventoryNo, $warrantyDate, $cost, $purchaseDate);
        if ($stmt->execute()) {
            $_SESSION['message'] = "New item added successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Error: " . $conn->error;
        $_SESSION['message_type'] = "error";
    }
    $conn->close();
    header("Location: add_device.php");
    exit;
}
?>
