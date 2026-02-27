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

// Set the number of results per page
$results_per_page = 15;

// Get the search term from the request
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query based on the search term
$searchQuery = "";
if (!empty($searchTerm)) {
    $searchTerm = $conn->real_escape_string($searchTerm);
    $searchQuery = " AND (itemType LIKE '%$searchTerm%' OR model LIKE '%$searchTerm%' OR serialNo LIKE '%$searchTerm%' OR inventoryNo LIKE '%$searchTerm%')";
}

// Find out the number of results stored in database
$sql = "SELECT COUNT(*) AS total FROM inventory WHERE status = 'IN DOOR' $searchQuery";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_results = $row['total'];

// Determine number of total pages available
$total_pages = ceil($total_results / $results_per_page);

// Determine which page number visitor is currently on
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Determine the SQL LIMIT starting number for the results on the displaying page
$this_page_first_result = ($page - 1) * $results_per_page;

// Retrieve selected results from database and display them on page
$sql = "SELECT Iid, itemType, brand, model, description, serialNo, inventoryNo, warrantyDate, cost, purchaseDate FROM inventory WHERE status = 'IN DOOR' $searchQuery LIMIT $this_page_first_result, $results_per_page";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
$IndoorDevices = [];
$totalIndoorDevices = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $IndoorDevices[] = $row;
    }
    // Count total pending bookings
    $totalIndoorDevices = $result->num_rows;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indoor Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

   <style>
        body {
            background-color: #f4f4f4;
        }

        .container {
            margin-top: 30px;
        }

        .content-wrapper {
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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

        .table th,
        .table td {
            text-align: center;
        }

        .back-button {
            margin-bottom: 20px;
        }

        .btn.btn-blueviolet {
            background-color: blueviolet;
            color: #f4f4f4;
        }

        .btn.btn-blueviolet:hover {
            background-color: mediumslateblue;
        }

        .text-center .material-symbols-outlined {
            color: #00205b;
            font-size: 3rem;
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
.small-button {
    font-size: 0.4em; /* Reduces the button's text size */
    padding: 2px 4px; /* Adjusts padding to make the button smaller */
    line-height: 0.6em; /* Adjusts the line height for better alignment */
}

.small-button .small-icon {
    font-size: 1em; /* Keeps icon size proportional to the text */
    vertical-align: middle; /* Aligns icon vertically with text */
    margin-right: 2px; /* Adds space between the icon and the text */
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
        <h1 class="text-center mb-4"><span class="material-symbols-outlined">door_front</span> Indoor Details</h1>
        <div class="container1">
            <form method="get" action="" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by Item Type, Model, Serial No, or Inventory No" value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </form>

            <?php if ($result->num_rows > 0) : ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-primary">
                            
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
                                
                                <th>Action</th>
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
                                   
                                    <td>
                                        <button type="button" class="btn btn-info" onclick="window.location.href='view_device_details.php?id=<?php echo $inventory['Iid']; ?>'"><i class="fa fa-eye" aria-hidden="true"></i> View</button>
                                        <button type="button" class="btn btn-blueviolet" onclick="window.location.href='edit_device.php?id=<?php echo $inventory['Iid']; ?>'"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</button>

                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-tasks"></i> Actions
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <form method="post" action="delete_device.php" onsubmit="return confirm('Are you sure you want to Move to BIN this device?');" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $inventory['Iid']; ?>">
                                                    <button type="submit" class="dropdown-item"><i class="fa fa-trash" aria-hidden="true"></i> Move To BIN</button>
                                                </form>
                                                <li><a class="dropdown-item" href="new_outdoor_caasl.php?id=<?php echo $inventory['Iid']; ?>"><i class="fa-solid fa-door-open"></i> OUTDOOR(CAASL)</a></li>
                                                <!-- <li><a class="dropdown-item" href="new_outdoor_caasl_gatepass.php?id=<?php echo $inventory['Iid']; ?>"><span class="material-symbols-outlined">gate</span> OUTDOOR(CAASL) GATE</a></li> -->
                                                <li><a class="dropdown-item" href="new_repairing.php?id=<?php echo $inventory['Iid']; ?>"><span class="material-symbols-outlined small-icon">manufacturing</span> Repairing</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
        
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-start">
                <li class="page-item <?php if ($page <= 1) {
                                            echo 'disabled';
                                        } ?>">
                    <a class="page-link" href="?page=<?php echo ($page - 1) <= 1 ? 1 : ($page - 1); ?>&search=<?php echo htmlspecialchars($searchTerm); ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                    <li class="page-item <?php if ($page == $i) {
                                                echo 'active';
                                            } ?>">
                        <a class="page-link" href="?page=<?= $i; ?>&search=<?php echo htmlspecialchars($searchTerm); ?>"> <?= $i; ?> </a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php if ($page >= $total_pages) {
                                            echo 'disabled';
                                        } ?>">
                    <a class="page-link" href="?page=<?php echo ($page + 1) >= $total_pages ? $total_pages : ($page + 1); ?>&search=<?php echo htmlspecialchars($searchTerm); ?>">Next</a>
                </li>
            </ul>
        </nav>
    <?php else : ?>
        <p class="text-center">No indoor devices found.</p>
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