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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Iid'], $_POST['action'])) {
    $inventory_id = (int) $_POST['Iid'];
    $action_type = $conn->real_escape_string($_POST['action']); // Sanitize the action type

    // Handle checkbox status
    $checkboxes = [
        'charging_working' => isset($_POST['chargingWorking']) ? 1 : 0,
        'hdmi_working' => isset($_POST['hdmiWorking']) ? 1 : 0,
        'speaker_working' => isset($_POST['speakerWorking']) ? 1 : 0,
        'keyboard_working' => isset($_POST['keyboardWorking']) ? 1 : 0,
        'mic_working' => isset($_POST['micWorking']) ? 1 : 0,
        'usb_ports_working' => isset($_POST['usbPortsWorking']) ? 1 : 0,
    ];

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

            // Prepare insert statement for inventory_movement table
            $stmt = $conn->prepare("INSERT INTO inventory_movement (Iid, part_name, remove_device_name, action_type, charging_working, hdmi_working, speaker_working, keyboard_working, mic_working, usb_ports_working)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            }

            // Bind parameters and execute insert for each part
            foreach ($_POST['addPart'] as $index => $part_name) {
                $remove_device_name = isset($_POST['removeDevice'][$index]) ? $_POST['removeDevice'][$index] : '';

                // Execute insert for each part
                $stmt->bind_param("issiiiiiii", $inventory_id, $part_name, $remove_device_name, $action_type, 
                    $checkboxes['charging_working'], $checkboxes['hdmi_working'], $checkboxes['speaker_working'], 
                    $checkboxes['keyboard_working'], $checkboxes['mic_working'], $checkboxes['usb_ports_working']);
                if (!$stmt->execute()) {
                    throw new Exception("Error inserting record: " . $stmt->error);
                }
            }

            // Update the status in the inventory table
            $update_stmt = $conn->prepare("UPDATE inventory SET status = 'Complete-Repairing' WHERE Iid = ?");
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
            $success_message = "Complete-Repairing note added and status updated successfully.";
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
    <title>Move to IT Unit CAASL for Complete-Repairing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            font-size: 3rem;
        }

        /* Spinner styling */
        .loading-spinner {
            border: 6px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 6px solid #007bff;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }

        /* Spinner animation */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Overlay styling */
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
        }

        /* Logo styling */
        .loading-logo img {
            width: 100px;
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
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .btn-add-field {
            margin-top: 10px;
        }

        /* Custom checkbox styling */
        .custom-checkbox .custom-control-input:checked ~ .custom-control-label::before {
            background-color: #007bff;
            border-color: #007bff;
        }

        .custom-checkbox .custom-control-label::before {
            border: 1px solid #007bff;
        }

        .custom-checkbox .custom-control-input:focus ~ .custom-control-label::before {
            box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.25);
        }

        .custom-checkbox .custom-control-label::before {
            border-radius: 0.25rem;
            width: 1.5em;
            height: 1.5em;
        }

        .custom-checkbox .custom-control-label::after {
            border: 0.15em solid white;
            width: 0.75em;
            height: 0.75em;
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

    <div class="container mt-5">
        <div class="text-left back-button">
            <button onclick="history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">verified</span> Move to IT Unit CAASL for Complete-Repairing</h1>
        <div class="alert alert-warning" role="alert">
            <form method="post">
                <input type="hidden" name="Iid" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">
                <input type="hidden" name="action" id="actionType" value="">
                <div class="input-group mb-3">
                    <button type="button" class="btn btn-outline-secondary">Action</button>
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu" id="dropdownMenu">
                        <li><a class="dropdown-item" href="#" data-action="replaceForDevice">Replace for device</a></li>
                        <li><a class="dropdown-item" href="#" data-action="newPart">New part</a></li>
                    </ul>
                </div>

                <!-- Hidden input fields -->
                <div id="additionalFields" style="display: none;">
                    <div id="fieldContainer">
                        <!-- Fields will be dynamically added here -->
                    </div>
                    <button type="button" class="btn btn-info btn-add-field" id="addFieldButton"><i class="fa-solid fa-circle-plus"></i></button>
                </div>

                <div class="mt-4">
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="chargingWorking" name="chargingWorking">
                        <label class="custom-control-label" for="chargingWorking">Charging Working</label>
                    </div>
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="hdmiWorking" name="hdmiWorking">
                        <label class="custom-control-label" for="hdmiWorking">HDMI Working</label>
                    </div>
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="speakerWorking" name="speakerWorking">
                        <label class="custom-control-label" for="speakerWorking">Speaker Working</label>
                    </div>
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="keyboardWorking" name="keyboardWorking">
                        <label class="custom-control-label" for="keyboardWorking">Keyboard Working</label>
                    </div>
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="micWorking" name="micWorking">
                        <label class="custom-control-label" for="micWorking">MIC Working</label>
                    </div>
                    <div class="custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" value="1" id="usbPortsWorking" name="usbPortsWorking">
                        <label class="custom-control-label" for="usbPortsWorking">USB ports Working</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Confirm Move to Complete-Repairing <span class="material-symbols-outlined">verified</span></button>
            </form>
        </div>
    </div>

    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        $(document).ready(function() {
            let fieldCount = 0;
            let currentAction = '';

            $('#dropdownMenu a').click(function(e) {
                e.preventDefault();
                currentAction = $(this).data('action');
                $('#actionType').val(currentAction);
                $('#additionalFields').show();
                $('#fieldContainer').empty();
                fieldCount = 0;

                addField(currentAction);
            });

            $('#addFieldButton').click(function() {
                addField(currentAction);
            });

            function addField(action) {
                fieldCount++;
                let fieldHtml = '';

                if (action === 'replaceForDevice') {
                    fieldHtml = `
                        <div class="mb-3">
                            <label for="addPart${fieldCount}" class="form-label">Add Part ${fieldCount}</label>
                            <input type="text" class="form-control" id="addPart${fieldCount}" name="addPart[]" placeholder="Enter part name">
                        </div>
                        <div class="mb-3">
                            <label for="removeDevice${fieldCount}" class="form-label">Remove Device from Inventory ${fieldCount}</label>
                            <input type="text" class="form-control" id="removeDevice${fieldCount}" name="removeDevice[]" placeholder="Enter device name">
                        </div>`;
                } else if (action === 'newPart') {
                    fieldHtml = `
                        <div class="mb-3">
                            <label for="addPart${fieldCount}" class="form-label">Add Part ${fieldCount}</label>
                            <input type="text" class="form-control" id="addPart${fieldCount}" name="addPart[]" placeholder="Enter part name">
                        </div>`;
                }

                $('#fieldContainer').append(fieldHtml);
            }
        });

        <?php if ($success_message): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?php echo $success_message; ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(function() {
                window.location.href = 'reparing_details.php';
            });
        <?php elseif ($error_message): ?>
            Swal.fire({
                title: 'Error!',
                text: '<?php echo $error_message; ?>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>
    </script>
</body>
</html>
