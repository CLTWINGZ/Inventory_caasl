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

// Initialize device details variable
$deviceDetails = [];
$IssueDetails = [];

// Check if device ID is provided in the URL
if (isset($_GET['id'])) {
    $device_id = $_GET['id'];

    // Prepare SQL statement to fetch device details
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
}

// Check if inventory ID is provided in the URL
if (isset($_GET['id'])) {
    $inventry_id = $_GET['id'];

    // Prepare SQL statement to fetch the latest issue details
    $stmt = $conn->prepare("SELECT * FROM repairing_table WHERE inventory_id = ? ORDER BY id DESC LIMIT 1");
    
    // Bind parameters
    $stmt->bind_param("i", $inventry_id);

    // Execute query
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        // Fetch issue details
        if ($result->num_rows > 0) {
            $IssueDetails = $result->fetch_assoc();
        } else {
            echo "Issue details not found.";
        }
    } else {
        echo "Error executing query: " . $stmt->error;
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
    <title>Device Details</title>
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
        .card {
            position: relative; /* Set relative positioning for the card */
            overflow: hidden; /* Ensure the watermark does not overflow */
        }
        .card-watermark {
    position: absolute;
    top: 50%; /* Center vertically */
    left: 50%; /* Center horizontally */
    transform: translate(-50%, -50%); /* Adjust for centering */
    width: 100%; /* Adjust width to fit the card */
    height: 100%; /* Adjust height to fit the card */
    background: url('./favicon .ico') no-repeat center center;
    background-size: contain; /* Ensure the watermark scales properly */
    opacity: 0.1; /* Adjust the opacity of the watermark */
    z-index: 0; /* Place the watermark behind the card content */
}
        .card-content {
            position: relative;
            z-index: 1; /* Ensure the card content is above the watermark */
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

    <div>
        <?php include("nav.php"); ?>
    </div>
    <div class="container">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <h1 class="text-center mb-4"><i class="fa fa-desktop" aria-hidden="true"></i> Device Details</h1>
        <?php if (!empty($deviceDetails)): ?>
            <div class="card">
            <div class="card-watermark"></div>
                <div class="card-body">
                    <h5 class="card-title">Device ID: <?php echo htmlspecialchars($deviceDetails['Iid']); ?></h5>
                    <p class="card-text"><strong>Item Type:</strong> <?php echo htmlspecialchars($deviceDetails['itemType']); ?></p>
                    <p class="card-text"><strong>Brand:</strong> <?php echo htmlspecialchars($deviceDetails['brand']); ?></p>
                    <p class="card-text"><strong>Model:</strong> <?php echo htmlspecialchars($deviceDetails['model']); ?></p>
                    <p class="card-text"><strong>Description:</strong> <?php echo htmlspecialchars($deviceDetails['description']); ?></p>
                    <p class="card-text"><strong>Serial No:</strong> <?php echo htmlspecialchars($deviceDetails['serialNo']); ?></p>
                    <p class="card-text"><strong>Inventory No:</strong> <?php echo htmlspecialchars($deviceDetails['inventoryNo']); ?></p>
                    <p class="card-text"><strong>Warranty Expiry Date:</strong> <?php echo htmlspecialchars($deviceDetails['warrantyDate']); ?></p>
                    <p class="card-text"><strong>Cost:</strong> <?php echo htmlspecialchars($deviceDetails['cost']); ?></p>
                    <p class="card-text"><strong>Date of Purchase:</strong> <?php echo htmlspecialchars($deviceDetails['purchaseDate']); ?></p>
                </div>
                <?php if (!empty($IssueDetails)): ?>
                    <div class="card-body">
                        <h5 class="card-title">Latest Repairing Details</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Inventory ID</th>
                                    <th>Note</th>
                                    <th>Repairing Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo htmlspecialchars($IssueDetails['inventory_id']); ?></td>
                                    <td><?php echo htmlspecialchars($IssueDetails['note']); ?></td>
                                    <td><?php echo htmlspecialchars($IssueDetails['date']); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">Issue details not found.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p class="text-center">Device details not found.</p>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>

    <script>
        // Show the loading spinner
        function showLoading() {
            document.getElementById('loading').style.display = 'flex';

            // Simulate a delay before hiding the loading spinner (replace this with actual data loading)
            setTimeout(function() {
                document.getElementById('loading').style.display = 'none';
            }, 2000); // Adjust the delay time as needed
        }
    </script>
</body>

</html>
