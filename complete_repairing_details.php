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

// Get the current page number from the request
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$items_per_page = 10; // Number of items per page
$offset = ($page - 1) * $items_per_page;

// Get the search term from the request
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Modify the SQL query based on the search term
$searchQuery = "";
if (!empty($searchTerm)) {
    $searchQuery = " AND (itemType LIKE '%$searchTerm%' OR model LIKE '%$searchTerm%' OR serialNo LIKE '%$searchTerm%' OR inventoryNo LIKE '%$searchTerm%')";
}

// Fetch details from the database with search filter and pagination
$sql = "SELECT Iid, itemType, brand, model, description, serialNo, inventoryNo, warrantyDate, cost, purchaseDate 
        FROM inventory 
        WHERE status = 'Complete-Repairing' $searchQuery
        LIMIT $offset, $items_per_page";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$CompleteRepaireDevices = [];
$totalCompleteRepaireDevices = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $CompleteRepaireDevices[] = $row;
    }
    // Count total complete repairing devices
    $countSql = "SELECT COUNT(*) as total FROM inventory WHERE status = 'Complete-Repairing' $searchQuery";
    $countResult = $conn->query($countSql);
    $totalCompleteRepaireDevices = $countResult->fetch_assoc()['total'];
}

$conn->close();

// Calculate total pages
$total_pages = ceil($totalCompleteRepaireDevices / $items_per_page);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Repair Devices Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            background-color: #f4f4f4;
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

        .text-center .material-symbols-outlined {
            color: #00205b;
            font-size: 3rem;
            /* Adjust the size as needed */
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

        .container1 {
            border: 1px solid #6c757d;
            padding: 15px;
            margin: 15px;
            border-radius: 15px;
            background-color: #EEEEEE;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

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

        .text-center .material-symbols-outlined {
            color: #00205b;
            font-size: 1rem;
            /* Reduced from 3rem to 2rem */

            width: fit-content;
        }
    /* Button styles */
.btn-info, .btn-warning, .btn-danger {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
    font-weight: bold;
    padding: 0.25rem 0.5rem; /* Adjust padding for smaller buttons */
    font-size: 0.875rem; /* Smaller font size */
    line-height: 1.2; /* Adjust line height */
    transition: background-color 0.3s ease;
}

.btn-info:hover {
    background-color: #138496;
    border-color: #117a8b;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: black;
    transition: background-color 0.3s ease;
}

.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
    transition: background-color 0.3s ease;
}

.btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

/* Icon size adjustment */
.btn .material-symbols-outlined {
    font-size: 0.875rem; /* Match font size of buttons */
    vertical-align: middle; /* Align icon with text */
}
body {
            background-color: #f4f4f4;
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

        .text-center .material-symbols-outlined {
            color: #00205b;
            font-size: 3rem; /* Adjust the size as needed */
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
        .container1 {
            border: 1px solid #6c757d;
            padding: 15px;
            margin: 15px;
            border-radius: 15px;
            background-color: #EEEEEE;
            /* Optional: Add a background color */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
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
            <button onclick="history.back()" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </button>
        </div>
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">verified</span> Complete-Repaire Devices Details</h1>

        <div class="container1">
            <form method="get" action="" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by Item Type, Model, Serial No, or Inventory No" value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </form>
            <?php if (count($CompleteRepaireDevices) > 0): ?>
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
                            <th>Warranty Expiry Date</th>
                            <th>Cost</th>
                            <th>Date of Purchase</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($CompleteRepaireDevices as $inventory) : ?>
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
                                <td>
                                    <button type="button" class="btn btn-info" onclick="window.location.href='view_device_details_complete_repairing.php?id=<?php echo htmlspecialchars($inventory['Iid']); ?>'"><i class="fa-solid fa-eye"></i> View</button>
                                    <button type="button" class="btn btn-warning" onclick="window.location.href='edit_device.php?id=<?php echo htmlspecialchars($inventory['Iid']); ?>'"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</button>
                                    <button type="button" class="btn btn-danger" onclick="window.location.href='new_outdoor_caasl.php?id=<?php echo htmlspecialchars($inventory['Iid']); ?>'">
                                        <i class="fa-solid fa-door-open"></i> OUTDOOR(CAASL)
                                    </button>

                                </td>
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
            <?php else: ?>
                <p class="text-center">No Complete-Repaire devices found.</p>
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