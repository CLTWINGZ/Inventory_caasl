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

// Fetch indoor details from the database
$sql = "SELECT * FROM inventory";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$IndoorDevices = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $IndoorDevices[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="path/to/your/style.css">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon.ico">
    <style>
        .watermark {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('./favicon.ico') no-repeat center center;
            background-size: contain;
            opacity: 0.1; /* Adjust the opacity of the watermark */
            z-index: -1;
        }
        .container {
            position: relative;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9); /* Slightly transparent white background for better readability */
            border-radius: 10px;
        }
    </style>
</head>
<body onload="showLoading()">

  <div class="overlay" id="loading">
    <div class="loading-logo">
        <img src="favicon.ico" alt="Your Logo">
    </div>
    <div class="loading-spinner"></div>
    <div class="loading-text">Loading, please wait...</div>
  </div>

    <!-- Navigation bar -->
    <div>
        <?php include("nav.php"); ?>
    </div>

    <div class="container mt-4">
        <!-- Watermark Background -->
        <div class="watermark"></div>
        
        <!-- Back button -->
        <div class="text-left mb-3">
            <button onclick="history.back()" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </button>
        </div>

        <!-- Main content -->
        <h1 class="mb-4">Device</h1>
        <button type="button" class="btn btn-primary mb-3" onclick="window.location.href='add_device.php'">
            <i class="fa fa-plus"></i> Add Device
        </button>

        <!-- Device Status Table -->
        <h1 class="text-center mb-4">Device Details</h1>
        <?php if (count($IndoorDevices) > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Type</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Description</th>
                        <th>Serial No</th>
                        <th>Inventory No</th>
                        <th>Warranty Expiry Date</th>
                        <th>Cost</th>
                        <th>Date of Purchase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($IndoorDevices as $inventory) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($inventory['Iid']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['itemType']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['brand']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['model']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['description']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['serialNo']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['inventoryNo']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['warrantyDate']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['cost']); ?></td>
                            <td><?php echo htmlspecialchars($inventory['purchaseDate']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">No indoor devices found.</p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>

    <!-- Include Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
</body>
</html>
