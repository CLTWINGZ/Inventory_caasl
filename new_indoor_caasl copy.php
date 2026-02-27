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
// Check if the form was submitted and all required fields are present
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Iid'], $_POST['senderName'], $_POST['senderEmployeeNumber'], $_POST['senderLocation'])) {
    

    // Validate and sanitize sender details
    $senderName = htmlspecialchars($_POST['senderName']);
    $senderEmployeeNumber = htmlspecialchars($_POST['senderEmployeeNumber']);
    $senderLocation = htmlspecialchars($_POST['senderLocation']);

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

    // Prepare update statement to change status to 'OUT DOOR(Have CAASL)' and update sender details
    $stmt = $conn->prepare("UPDATE inventory SET status = 'IN DOOR', senderName = ?, senderEmployeeNumber = ?, senderLocation = ? WHERE Iid = ?");
    $stmt->bind_param("sssi", $senderName, $senderEmployeeNumber, $senderLocation, $id);

    // Execute update
    if ($stmt->execute()) {
        // Redirect back to the indoor details page or any other appropriate page
        header("Location: indoor_details.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Move to IT Unit CAASL</title>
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
<?php include("nav.php");?>
<body onload="showLoading()">


  <div class="overlay" id="loading">
    <div class="loading-logo">
            <img src="favicon .ico" alt="Your Logo">
        </div>
        <div class="loading-spinner"></div>
        <div class="loading-text">Loading, please wait...</div>
    </div>
</div>
    <div class="container">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <h1 class="text-center mb-4">Move Device to IT Unit CAASL</h1>
        <div class="alert alert-warning" role="alert">
            <form method="post">
                <input type="hidden" name="Iid" value="<?php echo htmlspecialchars($_POST['Iid'] ?? ''); ?>">

                <div class="mb-3">
                    <label for="senderName" class="form-label">IT unit Sender Name</label>
                    <input type="text" class="form-control" id="senderName" name="senderName" required value="<?php echo htmlspecialchars($_POST['senderName'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="senderEmployeeNumber" class="form-label">It unit Sender Employee Number</label>
                    <input type="text" class="form-control" id="senderEmployeeNumber" name="senderEmployeeNumber" required value="<?php echo htmlspecialchars($_POST['senderEmployeeNumber'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="senderLocation" class="form-label">Sender Location</label>
                    <input type="text" class="form-control" id="senderLocation" name="senderLocation" required value="<?php echo htmlspecialchars($_POST['senderLocation'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn btn-danger">Confirm Move to IT Unit CAASL</button>
            </form>
        </div>
    </div>
</body>
<div class="mt-5">
    <?php include("footer.php");?>
</div>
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
