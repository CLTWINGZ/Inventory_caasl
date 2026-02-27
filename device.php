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

// Initialize variables
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$warrantyDate = isset($_GET['warranty_date']) ? $conn->real_escape_string($_GET['warranty_date']) : '';
$records_per_page = 20; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Get today's date
$today = date('Y-m-d');

// Build base query
$sql = "SELECT * FROM inventory";

// Apply search term filter
$filters = [];
if (!empty($searchTerm)) {
    $filters[] = "itemType LIKE '%$searchTerm%' OR 
                  model LIKE '%$searchTerm%' OR 
                  serialNo LIKE '%$searchTerm%' OR 
                  inventoryNo LIKE '%$searchTerm%'";
}

// Apply warranty date filter (show items where warranty is not expired)
if (!empty($warrantyDate)) {
    // Ensure that warrantyDate is in correct format
    if (DateTime::createFromFormat('Y-m-d', $warrantyDate) !== FALSE) {
        $filters[] = "warrantyDate >= '$warrantyDate'";
    } else {
        echo "Invalid date format. Please use YYYY-MM-DD.";
        exit;
    }
}

// Combine filters
if (count($filters) > 0) {
    $sql .= " WHERE " . implode(' AND ', $filters);
}

// Handle pagination
$sql .= " LIMIT $offset, $records_per_page";

// Execute the main query
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Pagination count query
$count_sql = "SELECT COUNT(*) as total FROM inventory";
if (count($filters) > 0) {
    $count_sql .= " WHERE " . implode(' AND ', $filters);
}

// Execute the count query
$count_result = $conn->query($count_sql);

if (!$count_result) {
    die("Count query failed: " . $conn->error);
}

$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

$IndoorDevices = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $IndoorDevices[] = $row;
    }
}
$statusBadges = [
    'IN DOOR' => 'badge rounded-pill text-bg-primary',
    'Cannot Use Device' => 'badge rounded-pill text-bg-secondary',
    'Complete-Repairing' => 'badge rounded-pill text-bg-success',
    'OUT DOOR(Have CAASL)' => 'badge rounded-pill text-bg-danger',
    'OUT DOOR(Gate Pass)' => 'badge rounded-pill text-bg-danger',
    'Repairing' => 'badge rounded-pill text-bg-warning'
];
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="path/to/your/style.css">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
</head>
<style>
    /* Custom CSS for CAAS theme */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f3f4f6; /* Light gray background */
}

/* Navbar styling */
.navbar {
    background: rgba(0, 32, 91, 0.8); /* Semi-transparent CAAS blue */
    backdrop-filter: blur(10px); /* Frosted glass effect */
    border-bottom: 1px solid rgba(255, 255, 255, 0.2); /* Light border */
}

/* Navbar brand logo */
.navbar-brand img {
    max-height: 60px; /* Adjust logo height */
}

/* Navbar toggler icon */
.navbar-toggler-icon {
    background-color: #fff; /* White color for toggler icon */
}

/* Navbar links */
.nav-link {
    color: #fff !important; /* White color for nav links */
}

.nav-link:hover {
    color: #f2f2f2 !important; /* Lighter color on hover */
}

/* Dropdown menu */
.dropdown-menu {
    background: rgba(0, 32, 91, 0.8); /* Semi-transparent CAAS blue */
    backdrop-filter: blur(10px); /* Frosted glass effect */
}

.dropdown-menu .dropdown-divider {
    border-top-color: #7a7a7a; /* Dark gray divider color */
}

.dropdown-item {
    color: #fff; /* White color for dropdown items */
}

.dropdown-item:hover {
    background-color: rgba(0, 60, 123, 0.6); /* Slightly transparent darker blue on hover */
}

/* Container spacing */
.container {
    margin-top: 20px; /* Add space above the content */
}
.container1 {
    border: 1px solid #6c757d;
    padding: 15px;
    margin: 15px;
    border-radius: 15px;
    background-color: #EEEEEE; /* Optional: Add a background color */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
}
.table {
    margin: 20px 0; /* Adjust the margin as needed */
    width: 100%; /* Ensure the table takes full width of the container */
     /* Ensure borders are collapsed */
}

.table th,
.table td {
   
    padding: 10px;
    text-align: left;
}

.table th {
    background-color: #f8f9fa; /* Optional: Add background color to the header */
    font-weight: bold;
}
/* Footer styling */
footer {
    background-color: #00205b; /* CAAS blue */
    color: #fff; /* White color for text */
    padding: 20px 0; /* Padding top and bottom */
    text-align: center; /* Center align text */
}

/* Profile photo */
.profile-photo {
    width: 40px; /* Set width */
    height: 40px; /* Set height */
    border-radius: 50%; /* Make it round */
    object-fit: cover; /* Ensure the photo covers the entire area */
    margin-right: 5px; /* Add margin to separate from the icon */
}

/* Offcanvas menu */
.offcanvas {
    width: 250px;
}

.offcanvas-header {
    display: flex;
    justify-content: flex-end;
}

/* Icon styling */
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 800, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
    font-size: 3rem;
    color: #fff;
}

/* Menu button styling */
.menu-button {
    border: none;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.menu-button:hover {
    transform: scale(1.05); /* Slightly enlarge the button */
}

.menu-button:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.5);
}

/* Real-world card style with glass effect */
.card {
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Frosted glass effect */
    border-radius: 12px; /* Rounded corners for glass effect */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow */
    border: 1px solid rgba(255, 255, 255, 0.3); /* Light border for glass effect */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Card hover effects */
.card:hover {
    transform: translateY(-8px); /* Slight lift on hover */
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Deeper shadow on hover */
}

/* Card header */
.card-header {
    font-size: 1.25em;
    font-weight: bold;
    text-align: center;
    padding: 15px;
    color: #495057; /* White text color */
}

/* Card body */
.card-body {
    text-align: center;
    padding: 20px;
}

/* Card body heading */
.card-body h1 {
    margin: 20px 0;
    font-size: 2.5em;
    color: #333; /* Dark text color for headings */
}

/* Icon styling within card */
.card .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 800, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
    font-size: 3rem;
    color: #fff; /* White color for icons */
}

/* Card link styling */
.card-link {
    text-decoration: none;
    color: inherit;
}

/* Color themes */
.text-bg-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.text-bg-danger {
    background: linear-gradient(135deg, #dc3545 0%, #b21f2d 100%);
}

.text-bg-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
}

.text-bg-success {
    background: linear-gradient(135deg, #28a745 0%, #1c7430 100%);
}

.text-bg-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

/* Icon container in card */
.card .icon {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px; /* Adjust the height of the icon container */
}

.text-bg-primary .material-symbols-outlined,
.text-bg-danger .material-symbols-outlined,
.text-bg-warning .material-symbols-outlined,
.text-bg-success .material-symbols-outlined,
.text-bg-secondary .material-symbols-outlined {
    color: #fff; /* Ensure icon color contrasts well */
}
.btn.btn-secondary {
            background-color: chocolate;
            color: #f4f4f4;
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
<body onload="showLoading()">
<div class="overlay" id="loading">
    <div class="loading-logo">
            <img src="favicon .ico" alt="Your Logo">
        </div>
        <div class="loading-spinner"></div>
        <div class="loading-text">Loading, please wait...</div>
    </div>
    <div>
    <!-- Navigation bar -->
    <div>
        <?php include("nav.php"); ?>
    </div>

    <div class="container mt-4">
        <!-- Back button -->
        <div class="text-left mb-3">
            <button onclick="history.back()" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </button>
        </div>
        <h1 class="text-center mb-4"><i class="fa fa-desktop" aria-hidden="true"></i> Device</h1>
        <div class="container1">
        <!-- Main content -->
        
        <button type="button" class="btn btn-success mb-3" onclick="window.location.href='add_device.php'">
        <i class="fa-solid fa-circle-plus"></i> Add Device <i class="fa fa-desktop" aria-hidden="true"></i>
        </button>

        <!-- Search form -->
        <form method="get" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by Item Type, Model, Serial No, or Inventory No" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                </div>
            </div>
            <div class="input-group mt-3">
                <input type="date" name="warranty_date" class="form-control" placeholder="Filter by Warranty Date" value="<?php echo htmlspecialchars($warrantyDate); ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-secondary"><i class="fa fa-calendar"></i> Filter by Warranty Date</button>
                </div>
            </div>
        </form>

      
        <!-- Device Status Table -->
        <h1 class="text-center mb-4"><i class="fa fa-desktop" aria-hidden="true"></i> Device Details</h1>
        <?php if (count($IndoorDevices) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped ">
                    <thead class="table-info">
                        <tr>
                            <th>ID</th>
                            <th>Item Type</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Serial No</th>
                            <th>Inventory No</th>
                            <th>Warranty Expiry Date</th>
                            <th>Status</th>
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
                                <td><?php echo htmlspecialchars($inventory['serialNo']); ?></td>
                                <td><?php echo htmlspecialchars($inventory['inventoryNo']); ?></td>
                                <td><?php echo htmlspecialchars($inventory['warrantyDate']); ?></td>
                                <td>
                                    <?php
                                    $status = htmlspecialchars($inventory['status']);
                                    $badgeClass = isset($statusBadges[$status]) ? $statusBadges[$status] : 'badge rounded-pill text-bg-secondary';
                                    ?>
                                    <span class="<?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-info" onclick="window.location.href='view_device_details.php?id=<?php echo $inventory['Iid']; ?>'"><i class="fa fa-eye" aria-hidden="true"></i> View</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center">No devices found.</p>
        <?php endif; ?>
        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-start">
                <li class="page-item <?php if($page <= 1){ echo 'disabled'; } ?>">
                    <a class="page-link" href="<?php if($page <= 1){ echo '#'; } else { echo '?page='.($page - 1).'&search='.htmlspecialchars($searchTerm).'&warranty_date='.htmlspecialchars($warrantyDate); } ?>">Previous</a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if($page == $i) {echo 'active'; } ?>">
                        <a class="page-link" href="?page=<?= $i; ?>&search=<?= htmlspecialchars($searchTerm); ?>&warranty_date=<?= htmlspecialchars($warrantyDate); ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php if($page >= $total_pages) { echo 'disabled'; } ?>">
                    <a class="page-link" href="<?php if($page >= $total_pages){ echo '#'; } else { echo '?page='.($page + 1).'&search='.htmlspecialchars($searchTerm).'&warranty_date='.htmlspecialchars($warrantyDate); } ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
    </div>
    <!-- Footer -->
    <div class="mt-5">
        <?php include("footer.php"); ?>
    </div>

    <!-- Include Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
