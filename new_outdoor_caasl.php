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

// Initialize message variable
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inventory_id'], $_POST['sender_name'], $_POST['sender_employee_number'], $_POST['unit'], $_POST['issue_name'], $_POST['issue_employee_number'])) {
    // Sanitize input
    $inventory_id = htmlspecialchars($_POST['inventory_id']);
    $sender_name = htmlspecialchars($_POST['sender_name']);
    $sender_employee_number = htmlspecialchars($_POST['sender_employee_number']);
    $unit = htmlspecialchars($_POST['unit']);
    $issue_name = htmlspecialchars($_POST['issue_name']);
    $issue_employee_number = htmlspecialchars($_POST['issue_employee_number']);

    // Ensure inventory ID exists in the inventory table
    $inventory_check = $conn->prepare("SELECT * FROM inventory WHERE Iid = ?");
    $inventory_check->bind_param("i", $id);
    $inventory_check->execute();
    $inventory_result = $inventory_check->get_result();

    if ($inventory_result->num_rows === 0) {
        $message = "Error: Inventory ID does not exist.";
    } else {
        $inventory_check->close();

        try {
            // Begin transaction
            $conn->begin_transaction();

            // Prepare insert statement for issue_details
            $stmt = $conn->prepare("INSERT INTO issue_details (inventory_id, sender_name, sender_employee_number, unit, issue_name, issue_employee_number) VALUES (?, ?, ?, ?, ?, ?)");

            // Check if the prepare statement was successful
            if (!$stmt) {
                throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }

            // Bind parameters
            $stmt->bind_param("isssss", $inventory_id, $sender_name, $sender_employee_number, $unit, $issue_name, $issue_employee_number);

            // Execute insert
            if (!$stmt->execute()) {
                throw new Exception("Error inserting record: " . $stmt->error);
            }

            // Prepare update statement for inventory table
            $update_stmt = $conn->prepare("UPDATE inventory SET status = 'OUT DOOR(Have CAASL)' WHERE Iid = ?");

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

            $message = "Success: Details have been recorded.";
        } catch (Exception $e) {
            // Rollback transaction
            $conn->rollback();
            $message = "Error: " . $e->getMessage();
        } finally {
            if ($stmt) {
                $stmt->close();
            }
            if ($update_stmt) {
                $update_stmt->close();
            }
            $conn->close();
        }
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
    <link rel="shortcut icon" type="image/x-icon" href="./favicon.ico">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            font-size: 3rem;
        }
        .loading-spinner {
            border: 6px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 6px solid #007bff;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            display: none;
            flex-direction: column;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.5s ease-in-out;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }
        .loading-logo img {
            width: 100px;
            margin-bottom: 15px;
        }
        .loading-text {
            font-size: 1.25rem;
            color: #333;
            font-weight: bold;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .small-button {
    font-size: 0.8em; /* Reduces the button's text size */
    padding: 4px 8px; /* Adjusts padding to make the button smaller */
    line-height: 1.2em; /* Adjusts the line height for better alignment */
}

.small-button .small-icon {
    font-size: 1em; /* Keeps icon size proportional to the text */
    vertical-align: middle; /* Aligns icon vertically with text */
    margin-right: 4px; /* Adds space between the icon and the text */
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

<div>
    <?php include("nav.php"); ?>
</div>
<div class="container">
    <div class="text-left back-button">
        <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
    </div>
    <div class="alert alert-warning" role="alert">
    <h1 class="text-center mb-4"><span class="material-symbols-outlined">door_open</span> Add Issue Details Outdoor</h1>
    <form method="post">
        <div class="mb-3">
            <label for="inventory_id" class="form-label">Inventory ID</label>
            <input type="number" class="form-control" id="inventory_id" name="inventory_id" value="<?php echo htmlspecialchars($id); ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="sender_name" class="form-label">Sender Name</label>
            <input type="text" class="form-control" id="sender_name" name="sender_name">
        </div>
        <div class="mb-3">
            <label for="sender_employee_number" class="form-label">Sender Employee Number</label>
            <input type="text" class="form-control" id="sender_employee_number" name="sender_employee_number" required>
        </div>
        <div class="mb-3">
            <label for="unit" class="form-label">Unit</label>
            <select class="form-control" id="unit" name="unit" required>
                <option value="">Select Unit</option>
                <option value="DG office">DG office</option>
                <option value="Chairman office">Chairman office</option>
                <option value="Media unit">Media unit</option>
                <option value="Legal">Legal</option>
                <option value="Aerodromes">Aerodromes</option>
                <option value="Air Navigation Service(ANS)">Air Navigation Service (ANS)</option>
                <option value="HR">HR</option>
                <option value="Aviation Security">Aviation Security</option>
                <option value="ER&P">ER&P</option>
                <option value="Finance & Revenue Management(FM)">Finance & Revenue Management (FM)</option>
                <option value="Airworthiness">Airworthiness</option>
                <option value="PEL">PEL</option>
                <option value="Audit">Audit</option>
                <option value="Operations">Operations</option>
                <option value="ATR">ATR</option>
                <option value="ADG office">ADG office</option>
                <option value="DDG/CM">DDG/CM</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="issue_name" class="form-label">Issue Name</label>
            <input type="text" class="form-control" id="issue_name" name="issue_name" required>
        </div>
        <div class="mb-3">
            <label for="issue_employee_number" class="form-label">Issue Employee Number</label>
            <input type="text" class="form-control" id="issue_employee_number" name="issue_employee_number" required>
        </div>
        <button type="submit" class="btn btn-danger">Move to OUTDOOR <span class="material-symbols-outlined small-icon">door_open</span></button>
    </form>
</div>
</div>
<div class="mt-5">
    <?php include('footer.php'); ?>
</div>

<?php if (!empty($message)): ?>
<script>
    Swal.fire({
        title: '<?php echo ($message == "Success: Details have been recorded.") ? "Success!" : "Error!"; ?>',
        text: '<?php echo $message; ?>',
        icon: '<?php echo ($message == "Success: Details have been recorded.") ? "success" : "error"; ?>',
        confirmButtonText: 'OK'
    });
</script>
<?php endif; ?>

<script>
    // Show the loading spinner
    function showLoading() {
        document.getElementById('loading').style.display = 'flex';
    }

    // Hide the loading spinner once the page has fully loaded
    window.addEventListener('load', function() {
        setTimeout(() => {
            document.getElementById('loading').style.display = 'none';
        }, 1000);
    });
</script>
</body>
</html>
