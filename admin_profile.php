<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Database connection parameters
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
    <title>Admin Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
        }
        .profile-container {
            margin-top: 50px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #00205b; /* CAAS blue */
            color: white;
            font-size: 1.25rem;
        }
        .card-body {
            padding: 20px;
        }
        .footer {
            background-color: #00205b; /* CAAS blue */
            color: #fff; /* White color for text */
            padding: 20px 0; /* Padding top and bottom */
            
            text-align: center; /* Center align text */
            
        }
        .profile-img {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 50px;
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
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="index.php"><i class="fa fa-tachometer" aria-hidden="true"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
            </li>
        </ul>
    </div>
</nav>
            </li>
        </ul>
    </div>
</nav>

<div class="container profile-container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Admin Profile</div>
                <div class="card-body text-center">
                    <?php if (!empty($admin_details)): ?>
                        <?php
                        $default_photo = 'uploads/default.jpg';
                        $profile_photo = !empty($admin_details['profile_photo']) ? 'uploads/' . $admin_details['profile_photo'] : $default_photo;
                        $profile_photo_path = file_exists($profile_photo) ? $profile_photo : $default_photo;

                        // Debugging output
                        echo '<!-- Profile photo path: ' . htmlspecialchars($profile_photo_path) . ' -->';
                        echo '<!-- File exists: ' . (file_exists($profile_photo_path) ? 'Yes' : 'No') . ' -->';
                        ?>
                        <img src="<?php echo htmlspecialchars($profile_photo_path); ?>" alt="Profile Photo" class="profile-img">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($admin_details['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin_details['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($admin_details['phone']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($admin_details['address']); ?></p>
                        <p><strong>Role:</strong> <?php echo htmlspecialchars($admin_details['role']); ?></p>
                        <!-- Add more fields as needed -->
                        <a href="edit_admin_profile.php" class="btn btn-primary"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Profile</a>
                    <?php else: ?>
                        <p>No admin details found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer mt-5">
    <div class="container">
        <p>&copy; 2024 Civil Aviation Authority of Sri Lanka.</p>
    </div>
</footer>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
