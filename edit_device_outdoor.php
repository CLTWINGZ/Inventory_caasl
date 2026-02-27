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

// Database credentials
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

$editSuccess = false;

// Check if device ID is provided in the URL
if (isset($_GET['id'])) {
    $device_id = $_GET['id'];

    // Fetch device details from database
    $stmt = $conn->prepare("SELECT Iid, itemType, brand, model, description, serialNo, inventoryNo, warrantyDate, cost, purchaseDate FROM inventory WHERE Iid = ?");
    
    // Bind parameters
    $stmt->bind_param("i", $device_id);

    // Execute query
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        // Fetch device details
        if ($result->num_rows > 0) {
            $deviceDetails = $result->fetch_assoc();
        } else {
            echo "Device not found.";
        }
    } else {
        echo "Error executing query: " . $stmt->error;
    }

    // Close statement
    $stmt->close();

    // Fetch issue details from database
    $stmt = $conn->prepare("SELECT * FROM issue_details WHERE inventory_id = ? ORDER BY id DESC LIMIT 1");
    
    // Bind parameters
    $stmt->bind_param("i", $device_id);

    // Execute query
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        // Fetch issue details
        if ($result->num_rows > 0) {
            $issueDetails = $result->fetch_assoc();
        } else {
            echo "Issue details not found.";
        }
    } else {
        echo "Error executing query: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Handle form submission for updating device details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Iid'],$_POST['itemType'],$_POST['brand'],$_POST['model'],$_POST['description'],$_POST['serialNo'],$_POST['inventoryNo'],$_POST['warrantyDate'],$_POST['cost'],$_POST['purchaseDate'])) {
    // Sanitize input
    $Iid = $_POST['Iid'];
    $itemType = htmlspecialchars($_POST['itemType']);
    $brand = htmlspecialchars($_POST['brand']);
    $model = htmlspecialchars($_POST['model']);
    $description = htmlspecialchars($_POST['description']);
    $serialNo = htmlspecialchars($_POST['serialNo']);
    $inventoryNo = htmlspecialchars($_POST['inventoryNo']);
    $warrantyDate = htmlspecialchars($_POST['warrantyDate']);
    $cost = htmlspecialchars($_POST['cost']);
    $purchaseDate = htmlspecialchars($_POST['purchaseDate']);

    // Prepare update statement
    $stmt = $conn->prepare("UPDATE inventory SET itemType=?, brand=?, model=?, description=?, serialNo=?, inventoryNo=?, warrantyDate=?, cost=?, purchaseDate=? WHERE Iid=?");
    
    // Bind parameters
    $stmt->bind_param("sssssssssi", $itemType, $brand, $model, $description, $serialNo, $inventoryNo, $warrantyDate, $cost, $purchaseDate, $Iid);

    // Execute update
    if ($stmt->execute()) {
        $editSuccess = true;
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Handle form submission for updating issue details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inventory_id'], $_POST['sender_name'], $_POST['sender_employee_number'], $_POST['unit'], $_POST['issue_name'], $_POST['issue_employee_number'])) {
    // Sanitize input
    $inventory_id = $_POST['inventory_id'];
    $sender_name = htmlspecialchars($_POST['sender_name']);
    $sender_employee_number = htmlspecialchars($_POST['sender_employee_number']);
    $unit = htmlspecialchars($_POST['unit']);
    $issue_name = htmlspecialchars($_POST['issue_name']);
    $issue_employee_number = htmlspecialchars($_POST['issue_employee_number']);

    // Prepare update statement
    $stmt = $conn->prepare("UPDATE issue_details SET sender_name=?, sender_employee_number=?, unit=?, issue_name=?, issue_employee_number=? WHERE inventory_id=? ORDER BY id DESC LIMIT 1");
    
    // Bind parameters
    $stmt->bind_param("sssssi", $sender_name, $sender_employee_number, $unit, $issue_name, $issue_employee_number, $inventory_id);

    // Execute update
    if ($stmt->execute()) {
        $editSuccess = true;
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Device and Issue Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            background-color: #f4f4f4;
        }
        .container {
            margin-top: 50px;
        }
        .back-button {
            margin-bottom: 20px;
        }
        /* Spinner styling */
.loading-spinner {
    border: 6px solid rgba(0, 0, 0, 0.1); /* Light border */
    border-radius: 50%;
    border-top: 6px solid #007bff; /* Blue color */
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
    margin-bottom: 15px;
}

/* Spinner animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Overlay styling */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.5); /* Semi-transparent white background */
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    display: none; /* Hidden by default */
    flex-direction: column;
    text-align: center;
    padding: 20px;
    border-radius: 10px; /* Rounded corners */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Soft shadow */
    animation: fadeIn 0.5s ease-in-out; /* Fade-in animation */
    backdrop-filter: blur(15px); /* Apply blur effect to the background */
    -webkit-backdrop-filter: blur(15px); /* For Safari */
}

/* Logo styling */
.loading-logo img {
    width: 100px; /* Adjust as needed */
    margin-bottom: 15px;
}

/* Custom text styling */
.loading-text {
    font-size: 1.25rem;
    color: #333;
    font-weight: bold;
}

/* Fade-in animation */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

    </style>
</head>
<body onload="showLoading()">


  <div class="overlay" id="loading">
    <div class="loading-logo">
            <img src="favicon .ico" alt="Your Logo">
        </div>
        <div class="loading-spinner"></div>
        <div class="loading-text">Loading, please wait...</div>
    </div>
</div>
    <div>
        <?php include("nav.php"); ?>
    </div>
    <div class="container">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-long-arrow-left" aria-hidden="true"></i> Back</button>
        </div>
        <h1 class="text-center mb-4"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Device and Issue Details</h1>
        <?php if (!empty($deviceDetails)): ?>
            <form method="post">
                <input type="hidden" name="Iid" value="<?php echo htmlspecialchars($deviceDetails['Iid']); ?>">
                <div class="mb-3">
                    <label for="itemType" class="form-label">Item Type</label>
                    <input type="text" class="form-control" id="itemType" name="itemType" value="<?php echo htmlspecialchars($deviceDetails['itemType']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="brand" class="form-label">Brand</label>
                    <input type="text" class="form-control" id="brand" name="brand" value="<?php echo htmlspecialchars($deviceDetails['brand']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="model" class="form-label">Model</label>
                    <input type="text" class="form-control" id="model" name="model" value="<?php echo htmlspecialchars($deviceDetails['model']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($deviceDetails['description']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="serialNo" class="form-label">Serial No</label>
                    <input type="text" class="form-control" id="serialNo" name="serialNo" value="<?php echo htmlspecialchars($deviceDetails['serialNo']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="inventoryNo" class="form-label">Inventory No</label>
                    <input type="text" class="form-control" id="inventoryNo" name="inventoryNo" value="<?php echo htmlspecialchars($deviceDetails['inventoryNo']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="warrantyDate" class="form-label">Warranty Expiry Date</label>
                    <input type="date" class="form-control" id="warrantyDate" name="warrantyDate" value="<?php echo htmlspecialchars($deviceDetails['warrantyDate']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="cost" class="form-label">Cost</label>
                    <input type="text" class="form-control" id="cost" name="cost" value="<?php echo htmlspecialchars($deviceDetails['cost']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="purchaseDate" class="form-label">Date of Purchase</label>
                    <input type="date" class="form-control" id="purchaseDate" name="purchaseDate" value="<?php echo htmlspecialchars($deviceDetails['purchaseDate']); ?>" required>
                </div>
                <button type="submit" class="btn btn-success"><i class="fa fa-wrench" aria-hidden="true"></i> Update</button>
            </form>
            <?php if ($editSuccess): ?>
                <div class="alert alert-success mt-3" role="alert">
                    Device details updated successfully.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-center">Device details not found.</p>
        <?php endif; ?>

        <?php if (!empty($issueDetails)): ?>
            <form method="post" class="mt-5">
                <input type="hidden" name="inventory_id" value="<?php echo htmlspecialchars($issueDetails['inventory_id']); ?>">
                <div class="mb-3">
                    <label for="sender_name" class="form-label">Sender Name</label>
                    <input type="text" class="form-control" id="sender_name" name="sender_name" value="<?php echo htmlspecialchars($issueDetails['sender_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="sender_employee_number" class="form-label">Sender Employee Number</label>
                    <input type="text" class="form-control" id="sender_employee_number" name="sender_employee_number" value="<?php echo htmlspecialchars($issueDetails['sender_employee_number']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="unit" class="form-label">Unit</label>
                    <input type="text" class="form-control" id="unit" name="unit" value="<?php echo htmlspecialchars($issueDetails['unit']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="issue_name" class="form-label">Issue Name</label>
                    <input type="text" class="form-control" id="issue_name" name="issue_name" value="<?php echo htmlspecialchars($issueDetails['issue_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="issue_employee_number" class="form-label">Issue Employee Number</label>
                    <input type="text" class="form-control" id="issue_employee_number" name="issue_employee_number" value="<?php echo htmlspecialchars($issueDetails['issue_employee_number']); ?>" required>
                </div>
                <button type="submit" class="btn btn-success"><i class="fa fa-wrench" aria-hidden="true"></i> Update Issue</button>
            </form>
            <?php if ($editSuccess): ?>
                <div class="alert alert-success mt-3" role="alert">
                    Issue details updated successfully.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-center">Issue details not found.</p>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>
</body>
<script>
        // Show the loading spinner
        function showLoading() {
            document.getElementById('loading').style.display = 'flex';
        }

        // Hide the loading spinner once the page has fully loaded
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loading').style.display = 'none';
            }, 1000); // Hide after 1 second to ensure visibility
        });
    </script>
</html>
