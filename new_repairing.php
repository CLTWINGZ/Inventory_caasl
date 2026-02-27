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

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Iid'], $_POST['Note'])) {
    $inventory_id = (int) $_POST['Iid'];
    $note = $conn->real_escape_string($_POST['Note']); // Sanitize the input

    // Ensure inventory ID exists in the inventory table
    $inventory_check = $conn->prepare("SELECT * FROM inventory WHERE Iid = ?");
    $inventory_check->bind_param("i", $inventory_id);
    $inventory_check->execute();
    $inventory_result = $inventory_check->get_result();

    if ($inventory_result->num_rows === 0) {
        $error_message = "Error: Inventory ID does not exist.";
    } else {
        $inventory_check->close();

        try {
            // Start transaction
            $conn->begin_transaction();

            // Prepare insert statement for repairing_table
            $stmt = $conn->prepare("INSERT INTO repairing_table (inventory_id, note) VALUES (?, ?)");
            if (!$stmt) {
                throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }

            // Bind parameters
            $stmt->bind_param("is", $inventory_id, $note);

            // Execute insert
            if (!$stmt->execute()) {
                throw new Exception("Error inserting record: " . $stmt->error);
            }

            // Update the status in the inventory table
            $update_stmt = $conn->prepare("UPDATE inventory SET status = 'Repairing' WHERE Iid = ?");
            if (!$update_stmt) {
                throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }
            $update_stmt->bind_param("i", $inventory_id);
            if (!$update_stmt->execute()) {
                throw new Exception("Error updating record: " . $update_stmt->error);
            }

            // Commit transaction
            $conn->commit();

            // Success message
            $success_message = "Repairing note added and status updated successfully.";
        } catch (Exception $e) {
            // Rollback transaction in case of error
            $conn->rollback();
            $error_message = "Error: " . $e->getMessage();
        } finally {
            if (isset($stmt) && $stmt) {
                $stmt->close();
            }
            if (isset($update_stmt) && $update_stmt) {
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
    <title>Move to IT Unit CAASL for Repairing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            background-color: #f4f4f4;
        }
        .container {
            margin-top: 50px;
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
    <div class="container mt-5">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">manufacturing</span> Move to IT Unit CAASL for Repairing</h1>
        <div class="alert alert-warning" role="alert">
            <form method="post">
                <input type="hidden" name="Iid" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">
                <div class="mb-3">
                    <label for="Note" class="form-label">Repairing Note</label>
                    <textarea class="form-control" id="Note" name="Note" placeholder="**Note" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger">Confirm Move to Repairing <span class="material-symbols-outlined">manufacturing</span></button>
            </form>
        </div>
    </div>
    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>

    <?php if ($success_message): ?>
        <script>
            Swal.fire({
                title: 'Success!',
                text: '<?php echo $success_message; ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(function() {
                window.location.href = 'reparing_details.php';
            });
        </script>
    <?php elseif ($error_message): ?>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '<?php echo $error_message; ?>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    <?php endif; ?>

    <script src="https://cdn.tiny.cloud/1/2i6getm639wfnyo158ynf4dxo1s7owh31ud2ft20d3ywyamc/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
   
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
