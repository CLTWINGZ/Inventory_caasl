<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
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

// Fetch admin details using session admin_id
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admins WHERE id = $admin_id";
$result = $conn->query($sql);

// Fetch the admin's details
$admin_details = [];
if ($result->num_rows > 0) {
    $admin_details = $result->fetch_assoc();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Google Fonts - Roboto and Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
    <style>
/* Custom CSS for CAAS theme */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f3f4f6; /* Light gray background */
    padding-left: 80px; /* Adjust based on the sidebar width */
    transition: padding-left 0.3s ease;
}

.navbar {
    background-color: #00205b; /* CAAS blue */
    z-index: 1001; /* Ensure it stays on top */
    position: fixed;
    width: calc(100% - 80px); /* Adjust width based on the sidebar */
    top: 0;
    left: 80px; /* Adjust position based on the sidebar */
    transition: left 0.3s ease, width 0.3s ease;
}

.navbar-brand img {
    max-height: 60px; /* Adjust logo height */
}

.navbar-toggler-icon {
    background-color: #fff; /* White color for toggler icon */
}

.nav-link {
    color: #fff !important; /* White color for nav links */
}

.nav-link:hover {
    color: #f2f2f2 !important; /* Lighter color on hover */
}

.dropdown-menu {
            background-color: #00205b; /* CAAS blue */
        }
        .dropdown-menu .dropdown-divider {
            border-top-color: #7a7a7a; /* Dark gray divider color */
        }
        .dropdown-item {
            color: #fff; /* White color for dropdown items */
        }
        .dropdown-item:hover {
            background-color: #003c7b; /* Darker blue color on hover */
        }

.container {
    margin-top: 70px; /* Space below the fixed navbar */
    padding-left: 20px; /* Adjust based on design */
}

footer {
    background-color: #00205b; /* CAAS blue */
    color: #fff; /* White color for text */
    padding: 20px 0; /* Padding top and bottom */
    text-align: center; /* Center align text */
}

.profile-photo {
    width: 40px; /* Set width */
    height: 40px; /* Set height */
    border-radius: 50%; /* Make it round */
    object-fit: cover; /* Ensure the photo covers the entire area */
    margin-right: 5px; /* Add margin to separate from the icon */
}
 /* Custom CSS for CAAS theme */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
        }
        .navbar {
            background-color: #00205b; /* CAAS blue */
        }
        .navbar-brand img {
            max-height: 60px; /* Adjust logo height */
        }
        .navbar-toggler-icon {
            background-color: #fff; /* White color for toggler icon */
        }
        .nav-link {
            color: #fff !important; /* White color for nav links */
        }
        .nav-link:hover {
            color: #f2f2f2 !important; /* Lighter color on hover */
        }
        .dropdown-menu {
            background-color: #00205b; /* CAAS blue */
        }
        .dropdown-menu .dropdown-divider {
            border-top-color: #7a7a7a; /* Dark gray divider color */
        }
        .dropdown-item {
            color: #fff; /* White color for dropdown items */
        }
        .dropdown-item:hover {
            background-color: #003c7b; /* Darker blue color on hover */
        }
        .container {
            margin-top: 20px; /* Add space above the content */
        }
        footer {
            background-color: #00205b; /* CAAS blue */
            color: #fff; /* White color for text */
            padding: 20px 0; /* Padding top and bottom */
            text-align: center; /* Center align text */
        }
        .profile-photo {
            width: 40px; /* Set width */
            height: 40px; /* Set height */
            border-radius: 50%; /* Make it round */
            object-fit: cover; /* Ensure the photo covers the entire area */
            margin-right: 5px; /* Add margin to separate from the icon */
        }
        .offcanvas {
            width: 250px;
        }
        .offcanvas-header {
            display: flex;
            justify-content: flex-end;
        }
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 800,
                'GRAD' 0,
                'opsz' 24;
            vertical-align: middle;
            font-size: 3rem;
            color: #fff;
        }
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
.sidebar {
    width: 80px;
    height: 100vh;
    background-color: #003366;
    position: fixed;
    top: 0;
    left: 0;
    transition: width 0.3s ease;
    overflow: hidden;
    white-space: nowrap;
    z-index: 1000;
}

.sidebar:hover {
    width: 250px;
}

.sidebar:hover ~ .navbar {
    width: calc(100% - 250px); /* Adjust navbar width when sidebar is hovered */
    left: 250px; /* Adjust navbar position when sidebar is hovered */
}

.sidebar .list-group-item {
    background-color: transparent;
    border: none;
    color: #ffffff;
    text-align: center;
    padding: 20px 10px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.sidebar .list-group-item:hover {
    background-color: #00509e;
}

.sidebar .material-symbols-outlined {
    font-variation-settings:
        'FILL' 0,
        'wght' 600,
        'GRAD' 0,
        'opsz' 24;
    font-size: 2rem;
    margin-bottom: 5px;
}

.sidebar a {
    color: #ffffff;
    text-decoration: none;
    display: block;
}

.sidebar a span {
    display: block;
}

.sidebar .list-group-item div {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.sidebar .brand {
            text-align: center;
            margin: 20px 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .brand img {
            opacity: 1;
        }

        .sidebar .brand img {
            width: 50px;
            height: 50px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar:hover .brand img {
            width: 150px;
            height: 125px;
            opacity: 1;
        }
.sidebar span.text {
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sidebar:hover span.text {
    display: block;
    opacity: 1;
}

/* Adjust the body padding based on the sidebar width */
.sidebar:hover ~ body {
    padding-left: 250px;
}

    </style>
</head>
<body>
    

    <div class="sidebar">
        <div class="brand">
            <img src="favicon .ico" alt="Brand Logo">
        </div>
        <div class="list-group list-group-flush">
           
            <a href="device.php" class="list-group-item"><div><span class="material-symbols-outlined">desktop_windows</span><span class="text">Device</span></div></a>
            <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <a href="indoor_details.php">
                    <div>
                        <span class="material-symbols-outlined">door_front</span>
                        <span class="text">Indoor</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="outdoor_caasl_details.php">
                    <div>
                        <span class="material-symbols-outlined">door_open</span>
                        <span class="text">Outdoor</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="outdoor_gatepass_details.php">
                    <div>
                        <span class="material-symbols-outlined">gate</span>
                        <span class="text">Gate Pass</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="reparing_details.php">
                    <div>
                        <span class="material-symbols-outlined">manufacturing</span>
                        <span class="text">Repairing</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="complete_repairing_details.php">
                    <div>
                        <span class="material-symbols-outlined">verified</span>
                        <span class="text">Complete Repairing</span>
                    </div>
                </a>
            </li>
            <li class="list-group-item">
                <a href="cannot_use_details.php">
                    <div>
                        <span class="material-symbols-outlined">delete_forever</span>
                        <span class="text">Cannot Use</span>
                    </div>
                </a>
            </li>
        </ul>
        </div>
    </div>

    <div class="container">
        <h1><Br></h1>
        <p>Welcome to the CAASL-IT Inventory System</p>
        <!-- Dashboard content goes here -->
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <!-- <button class="btn menu-button m-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <span class="material-symbols-outlined">menu</span>
            </button> -->
            <a class="navbar-brand" href="#">
                <img src="logo.png" alt="Your Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa fa-tachometer" aria-hidden="true"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="device.php"><i class="fa fa-desktop" aria-hidden="true"></i> Device</a></li>
                    <li class="nav-item"><a class="nav-link" href="report.php"><i class="fa fa-book" aria-hidden="true"></i> Reports</a></li>
                    <!-- Other menu items -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php if (!empty($admin_details) && !empty($admin_details['profile_photo'])) : ?>
                                <?php
                                $profile_photo_path = 'uploads/' . $admin_details['profile_photo'];
                                if (file_exists($profile_photo_path)) {
                                    echo '<img src="' . $profile_photo_path . '" alt="Profile Photo" class="profile-photo">';
                                } else {
                                    echo '<img src="uploads/default.jpg" alt="Default Profile Photo" class="profile-photo">';
                                }
                                ?>
                            <?php else : ?>
                                <img src="uploads/default.jpg" alt="Default Profile Photo" class="profile-photo">
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <hr class="dropdown-divider">
                            <li><a class="dropdown-item" href="admin_profile.php"><i class="fa fa-user" aria-hidden="true"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i>  Logout</a></li>
                        </ul>
                    </li>
                </ul>
     
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
