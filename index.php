<?php 
// Start session
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
} 
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta http-equiv="refresh" content="60">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <title>Dashboard</title>
    <style>
        /* Custom CSS for CAAS theme */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #6c757d; /* Light gray background */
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
            border-radius: 25px; /* Rounded corners for glass effect */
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
            color: #fff; /* White text color */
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
    <div>
        <?php include("nav.php"); ?>
    </div>
    <div class="container mt-5">
        <h1 class="mb-4"><i class="fa fa-tachometer" aria-hidden="true"></i> Dashboard</h1>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="indoor_details.php" class="card-link">
                    <div class="card text-bg-primary h-100">
                        <div class="card-header">IN DOOR</div>
                        <div class="card-body">
                            <h1><?php include("indoor.php"); echo $totalIndoor; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">door_front</span></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="outdoor_caasl_details.php" class="card-link">
                    <div class="card text-bg-danger h-100">
                        <div class="card-header">OUT DOOR (Have CAASL)</div>
                        <div class="card-body">
                            <h1><?php include("outdoor_caasl.php"); echo $totalOutdoorCAASL; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">door_open</span></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="outdoor_gatepass_details.php" class="card-link">
                    <div class="card text-bg-danger h-100">
                        <div class="card-header">OUT DOOR (Gate Pass)</div>
                        <div class="card-body">
                            <h1><?php include("outdoor_gatepass.php"); echo $totalOutdoorGatePass; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">gate</span></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="reparing_details.php" class="card-link">
                    <div class="card text-bg-warning h-100">
                        <div class="card-header">Repairing</div>
                        <div class="card-body">
                            <h1><?php include("repairing.php"); echo $totalRepairing; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">manufacturing</span></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="complete_repairing_details.php" class="card-link">
                    <div class="card text-bg-success h-100">
                        <div class="card-header">Complete-Repairing</div>
                        <div class="card-body">
                            <h1><?php include("complete_repairing.php"); echo $totalCompleteRepairing; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">verified</span></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="cannot_use_details.php" class="card-link">
                    <div class="card text-bg-secondary h-100">
                        <div class="card-header">Cannot Use Device</div>
                        <div class="card-body">
                            <h1><?php include("cannot_use.php"); echo $totalCannotUse; ?></h1>
                            <div class="text-center"><span class="material-symbols-outlined">delete_forever</span></div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <?php include("footer.php"); ?>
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
    <script>
    setTimeout(function(){
        location.reload();
    }, 60000); // 60000 milliseconds = 1 minute
</script>

</body>
</html>
