<?php
// Start the session
session_start();

// Check if the user is logged in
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

// Get the search term from the request
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$limit = 20; // Number of entries to show in a page.
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Validate the page number to ensure it's positive and within the range
if ($page <= 0) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

// Ensure offset is not negative (it should be zero if the page is invalid)
$offset = max(0, $offset);

// Modify the SQL query based on the search term
$searchQuery = "";
if (!empty($searchTerm)) {
    $searchQuery = " AND (inventory.itemType LIKE '%$searchTerm%' OR inventory.model LIKE '%$searchTerm%' OR inventory.serialNo LIKE '%$searchTerm%' OR inventory.inventoryNo LIKE '%$searchTerm%')";
}

// Fetch the total number of records
$totalRecordsSql = "
    SELECT COUNT(*) AS total
    FROM inventory
    LEFT JOIN issue_details ON inventory.iid = issue_details.inventory_id
    LEFT JOIN repairing_table ON inventory.iid = repairing_table.inventory_id
    LEFT JOIN inventory_movement ON inventory.iid = inventory_movement.Iid
    WHERE 1=1 $searchQuery
";
$totalRecordsResult = $conn->query($totalRecordsSql);
$totalRecords = $totalRecordsResult->fetch_assoc()['total'];
$total_pages = ceil($totalRecords / $limit);

// Fetch the combined data from the database
$sql = "
   SELECT 
    inventory.iid AS inventory_id,
    inventory.itemType,
    inventory.brand,
    inventory.model,
    inventory.description,
    inventory.serialNo,
    inventory.inventoryNo,
    inventory.warrantyDate,
    inventory.cost,
    inventory.purchaseDate,
    inventory.status,
    inventory.created_at,
    inventory.senderName AS Receiver_Name,
    inventory.senderEmployeeNumber AS Receiver_EmployeeNumber,
    inventory.senderLocation,
    issue_details.issue_name,
    issue_details.issue_employee_number,
    issue_details.sender_name,
    issue_details.sender_employee_number,
    issue_details.unit,
    repairing_table.note AS repair_note,
    repairing_table.date AS repair_date,
    inventory_movement.part_name,
    inventory_movement.remove_device_name,
    inventory_movement.charging_working,
    inventory_movement.hdmi_working,
    inventory_movement.speaker_working,
    inventory_movement.keyboard_working,
    inventory_movement.mic_working,
    inventory_movement.usb_ports_working,
    inventory_movement.currunt_time
FROM 
    inventory
LEFT JOIN 
    issue_details ON inventory.iid = issue_details.inventory_id
LEFT JOIN 
    repairing_table ON inventory.iid = repairing_table.inventory_id
LEFT JOIN 
    inventory_movement ON inventory.iid = inventory_movement.Iid
WHERE 
    1=1 $searchQuery
LIMIT 
    $limit OFFSET $offset;
";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

// Check if export is requested
$isExport = isset($_GET['export']) && $_GET['export'] == '1';
if ($isExport) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=inventory_report.csv");

    $output = fopen("php://output", "w");

    // Output the column headers
    fputcsv($output, [
        'ID',
        'Item Type',
        'Brand',
        'Model',
        'Description',
        'Serial No',
        'Inventory No',
        'Warranty Date',
        'Cost',
        'Purchase Date',
        'Status',
        'Created At',
        'Receiver Name',
        'Receiver Employee Number',
        'Location',
        'Issuer Name',
        'Issuer Employee Number',
        'Sender Name',
        'Sender Employee Number',
        'Unit',
        'Repair Note',
        'Repair Date',
        'Part Name',
        'Remove Device Name',
        'Charging Working',
        'HDMI Working',
        'Speaker Working',
        'Keyboard Working',
        'Mic Working',
        'USB Ports Working',
        'Current Time'
    ]);

    // Modify the SQL query to fetch all data without pagination
    $sql = "
        SELECT 
            inventory.iid AS inventory_id,
            inventory.itemType,
            inventory.brand,
            inventory.model,
            inventory.description,
            inventory.serialNo,
            inventory.inventoryNo,
            inventory.warrantyDate,
            inventory.cost,
            inventory.purchaseDate,
            inventory.status,
            inventory.created_at,
            inventory.senderName AS Receiver_Name,
            inventory.senderEmployeeNumber AS Receiver_EmployeeNumber,
            inventory.senderLocation,
            issue_details.issue_name,
            issue_details.issue_employee_number,
            issue_details.sender_name,
            issue_details.sender_employee_number,
            issue_details.unit,
            repairing_table.note AS repair_note,
            repairing_table.date AS repair_date,
            inventory_movement.part_name,
            inventory_movement.remove_device_name,
            inventory_movement.charging_working,
            inventory_movement.hdmi_working,
            inventory_movement.speaker_working,
            inventory_movement.keyboard_working,
            inventory_movement.mic_working,
            inventory_movement.usb_ports_working,
            inventory_movement.currunt_time
        FROM 
            inventory
        LEFT JOIN 
            issue_details ON inventory.iid = issue_details.inventory_id
        LEFT JOIN 
            repairing_table ON inventory.iid = repairing_table.inventory_id
        LEFT JOIN 
            inventory_movement ON inventory.iid = inventory_movement.Iid
        WHERE 
            1=1 $searchQuery
    ";

    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['inventory_id'],
                $row['itemType'],
                $row['brand'],
                $row['model'],
                $row['description'],
                $row['serialNo'],
                $row['inventoryNo'],
                $row['warrantyDate'],
                $row['cost'],
                $row['purchaseDate'],
                $row['status'],
                $row['created_at'],
                $row['Receiver_Name'],
                $row['Receiver_EmployeeNumber'],
                $row['senderLocation'],
                $row['issue_name'],
                $row['issue_employee_number'],
                $row['sender_name'],
                $row['sender_employee_number'],
                $row['unit'],
                $row['repair_note'],
                $row['repair_date'],
                $row['part_name'],
                $row['remove_device_name'],
                $row['charging_working'] == 1 ? 'Yes' : 'No',
                $row['hdmi_working'] == 1 ? 'Yes' : 'No',
                $row['speaker_working'] == 1 ? 'Yes' : 'No',
                $row['keyboard_working'] == 1 ? 'Yes' : 'No',
                $row['mic_working'] == 1 ? 'Yes' : 'No',
                $row['usb_ports_working'] == 1 ? 'Yes' : 'No',
                $row['currunt_time']
            ]);
        }
    }

    fclose($output);
    exit;
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Inventory Report</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        .table th,
        .table td {
            text-align: center;
        }

        .back-button {
            margin-bottom: 20px;
        }

        .btn.btn-secondary {
            background-color: blueviolet;
            color: #f4f4f4;
        }

        .btn.btn-secondary:hover {
            background-color: mediumslateblue;
        }

        .container1 {
            border: 1px solid #6c757d;
            padding: 15px;
            margin: 15px;
            border-radius: 15px;
            background-color: #EEEEEE;
            /* Optional: Add a background color */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        .form-control {
            border-radius: 0.25rem;
            padding: 0.5rem 1rem;
            font-size: 1rem;
        }

        .input-group {
            max-width: 520px;
        }

        .input-group .btn {
            border-radius: 0.25rem;
            font-size: 1rem;
        }

        .input-group-append .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .input-group-append .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .input-group .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }

        .input-group .form-control {
            border-right: 0;
        }

        .input-group-append .btn {
            border-left: 0;
        }

        /* Spinner styling */
        /* Spinner styling */
        .loading-spinner {
            border: 6px solid rgba(0, 0, 0, 0.1);
            /* Light border */
            border-radius: 50%;
            border-top: 6px solid #007bff;
            /* Blue color */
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
            /* Semi-transparent white background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            display: none;
            /* Hidden by default */
            flex-direction: column;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            /* Rounded corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* Soft shadow */
            animation: fadeIn 0.5s ease-in-out;
            /* Fade-in animation */
            backdrop-filter: blur(15px);
            /* Apply blur effect to the background */
            -webkit-backdrop-filter: blur(15px);
            /* For Safari */
        }

        /* Logo styling */
        .loading-logo img {
            width: 100px;
            /* Adjust as needed */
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
            <button onclick="history.back()" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </button>
        </div>



        <h1 class="text-center mb-4"><i class="fa fa-book" aria-hidden="true"></i> Full Inventory Report</h1>
        <div class="container1">
            <!-- Search Form -->
            <form method="get" action="" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by Item Type, Model, Serial No, or Inventory No" value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </form>
            <!-- Excel Export Button -->
            <form method="get" action="">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" name="export" value="1" class="btn btn-success mb-3">
                Export to Excel <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                </button>
            </form>

            <?php if (count($items) > 0) : ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Item Type</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Description</th>
                                <th>Serial No</th>
                                <th>Inventory No</th>
                                <th>Warranty Date</th>
                                <th>Cost</th>
                                <th>Purchase Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Receiver Name </th>
                                <th>Receiver EmployeeNumber</th>
                                <th>Location</th>
                                <th>Issuer Name</th>
                                <th>Issuer Employee Number</th>
                                <th>Sender Name</th>
                                <th>Sender EmployeeNumber</th>
                                <th>Sender Unit</th>
                                <th>Repair Note</th>
                                <th>Repair Date</th>
                                <th>ADD Part Name</th>
                                <th>ADD_Part_Remove_device_inventory</th>
                                <th>charging_working</th>
                                <th>hdmi_working</th>
                                <th>speaker_working</th>
                                <th>keyboard_working</th>
                                <th>mic_working</th>
                                <th>usb_ports_working</th>
                                <th>Complete repair_date</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['inventory_id']); ?></td>
                                    <td><?php echo htmlspecialchars($item['itemType']); ?></td>
                                    <td><?php echo htmlspecialchars($item['brand']); ?></td>
                                    <td><?php echo htmlspecialchars($item['model']); ?></td>
                                    <td><?php echo htmlspecialchars($item['description']); ?></td>
                                    <td><?php echo htmlspecialchars($item['serialNo']); ?></td>
                                    <td><?php echo htmlspecialchars($item['inventoryNo']); ?></td>
                                    <td><?php echo htmlspecialchars($item['warrantyDate']); ?></td>
                                    <td><?php echo htmlspecialchars($item['cost']); ?></td>
                                    <td><?php echo htmlspecialchars($item['purchaseDate']); ?></td>
                                    <td><?php echo htmlspecialchars($item['status']); ?></td>
                                    <td><?php echo htmlspecialchars($item['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars($item['Receiver_Name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['Receiver_EmployeeNumber']); ?></td>
                                    <td><?php echo htmlspecialchars($item['senderLocation']); ?></td>
                                    <td><?php echo htmlspecialchars($item['issue_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['issue_employee_number']); ?></td>
                                    <td><?php echo htmlspecialchars($item['sender_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['sender_employee_number']); ?></td>
                                    <td><?php echo htmlspecialchars($item['unit']); ?></td>
                                    <td><?php echo htmlspecialchars($item['repair_note']); ?></td>
                                    <td><?php echo htmlspecialchars($item['repair_date']); ?></td>
                                    <td><?php echo htmlspecialchars($item['part_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['remove_device_name']); ?></td>
                                    <td><?php echo $item['charging_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo $item['hdmi_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo $item['speaker_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo $item['keyboard_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo $item['mic_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo $item['usb_ports_working'] == 1 ? '✔️' : '✖️'; ?></td>
                                    <td><?php echo htmlspecialchars($item['currunt_time']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-start">
                            <li class="page-item <?php if ($page <= 1) {
                                                        echo 'disabled';
                                                    } ?>">
                                <a class="page-link" href="<?php if ($page <= 1) {
                                                                echo '#';
                                                            } else {
                                                                echo '?page=' . ($page - 1) . '&search=' . urlencode($searchTerm);
                                                            } ?>">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php if ($page == $i) {
                                                            echo 'active';
                                                        } ?>">
                                    <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($searchTerm); ?>"> <?= $i; ?> </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php if ($page >= $total_pages) {
                                                        echo 'disabled';
                                                    } ?>">
                                <a class="page-link" href="<?php if ($page >= $total_pages) {
                                                                echo '#';
                                                            } else {
                                                                echo '?page=' . ($page + 1) . '&search=' . urlencode($searchTerm);
                                                            } ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php else : ?>
                <p class="text-center">No items found.</p>
            <?php endif; ?>
        </div>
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