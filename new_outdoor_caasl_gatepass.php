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

// Check if the id is provided in the GET request
if (!isset($_GET['id'])) {
    die("Error: ID not provided.");
}

$id = (int) $_GET['id'];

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

// Check if the form was submitted and all required fields are present
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inventory_id'], $_POST['sender_company_name'], $_POST['company_address'], $_POST['issue_name'], $_POST['issue_employee_number'])) {
    // Sanitize input
    $inventory_id = htmlspecialchars($_POST['inventory_id']);
    $sender_company = htmlspecialchars($_POST['sender_company_name']);
    $company_address = htmlspecialchars($_POST['company_address']);
    $issue_name = htmlspecialchars($_POST['issue_name']);
    $issue_employee_number = htmlspecialchars($_POST['issue_employee_number']);

    // Ensure inventory ID exists in the inventory table
    $inventory_check = $conn->prepare("SELECT * FROM inventory WHERE Iid = ?");
    $inventory_check->bind_param("i", $id);
    $inventory_check->execute();
    $inventory_result = $inventory_check->get_result();

    if ($inventory_result->num_rows === 0) {
        echo "Error: Inventory ID does not exist.";
        exit;
    }

    $inventory_check->close();

    try {
        // Begin transaction
        $conn->begin_transaction();

        // Prepare insert statement for issue_details
        $stmt = $conn->prepare("INSERT INTO issue_details (inventory_id, sender_name, sender_employee_number, issue_name, issue_employee_number) VALUES (?, ?, ?, ?, ?)");

        // Check if the prepare statement was successful
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }

        // Bind parameters
        $stmt->bind_param("issss", $inventory_id, $sender_company, $company_address, $issue_name, $issue_employee_number);

        // Execute insert
        if (!$stmt->execute()) {
            throw new Exception("Error inserting record: " . $stmt->error);
        }

        // Prepare update statement for inventory table
        $update_stmt = $conn->prepare("UPDATE inventory SET status = 'OUT DOOR(Gate Pass)' WHERE Iid = ?");

        // Check if the prepare statement was successful
        if (!$update_stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }

        // Bind parameters
        $update_stmt->bind_param("i", $id);

        // Execute update
        if (!$update_stmt->execute()) {
            throw new Exception("Error updating inventory: " . $update_stmt->error);
        }

        // Commit transaction
        $conn->commit();

        // Redirect to a success page or display a success message
        header("Location: success_page.php");
        exit;
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($update_stmt)) {
            $update_stmt->close();
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Details</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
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
        .text-center .material-symbols-outlined {
    color: #00205b;
    font-size: 3rem; /* Adjust the size as needed */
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
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <div class="alert alert-warning" role="alert">
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">gate</span> Add Issue Details Gate Pass</h1>
        <form method="post">
            <div class="mb-3">
                <label for="inventory_id" class="form-label">Inventory ID</label>
                <input type="number" class="form-control" id="inventory_id" name="inventory_id" value="<?php echo htmlspecialchars($id); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="sender_company_name" class="form-label">Sender Company Name</label>
                <input type="text" class="form-control" id="sender_company_name" name="sender_company_name" required>
            </div>
            <div class="mb-3">
                <label for="company_address" class="form-label">Company Address</label>
                <input type="text" class="form-control" id="company_address" name="company_address" required>
            </div>
            <div class="mb-3">
                <label for="issue_name" class="form-label">Issue Name</label>
                <input type="text" class="form-control" id="issue_name" name="issue_name" required>
            </div>
            <div class="mb-3">
                <label for="issue_employee_number" class="form-label">Issue Employee Number</label>
                <input type="text" class="form-control" id="issue_employee_number" name="issue_employee_number" required>
            </div>
            <button type="submit" class="btn btn-danger">Move to OUTDOOR GATE PASS <span class="material-symbols-outlined">gate</span></button>
        </form>
    </div>
    </div>
    <div class="mt-5">
        <?php include('footer.php'); ?>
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
