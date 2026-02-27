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
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Move to IT Unit CAASL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon.ico">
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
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

    <?php include("nav.php"); ?>

    <div class="container">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">door_front</span> Move Device to IT Unit CAASL</h1>
        <div class="alert alert-warning" role="alert">
            <form id="moveForm" method="post">
                <input type="hidden" name="Iid" value="<?php echo htmlspecialchars($_GET['id']); ?>">

                <div class="mb-3">
                    <label for="senderName" class="form-label">IT unit Sender Name</label>
                    <input type="text" class="form-control" id="senderName" name="senderName" required>
                </div>

                <div class="mb-3">
                    <label for="senderEmployeeNumber" class="form-label">IT unit Sender Employee Number</label>
                    <input type="text" class="form-control" id="senderEmployeeNumber" name="senderEmployeeNumber" required>
                </div>

                <div class="mb-3">
                    <label for="senderLocation" class="form-label">Sender Location</label>
                    <input type="text" class="form-control" id="senderLocation" name="senderLocation" required>
                </div>

                <button type="submit" class="btn btn-danger">Confirm Move to IT Unit CAASL</button>
            </form>
        </div>
    </div>

    <?php include("footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        function showLoading() {
            document.getElementById('loading').style.display = 'flex';
        }

        window.addEventListener('load', function () {
            setTimeout(() => {
                document.getElementById('loading').style.display = 'none';
            }, 1000);
        });

        document.getElementById('moveForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent the default form submission

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to move this device to the IT Unit CAASL?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, move it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit the form programmatically
                    this.submit();
                }
            });
        });
    </script>
</body>

</html>
