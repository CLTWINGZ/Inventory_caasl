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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $role = mysqli_real_escape_string($conn, $_POST["role"]);

    // Handle profile photo upload
    if (!empty($_FILES["profile_photo"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_photo"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = getimagesize($_FILES["profile_photo"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file)) {
                $profile_photo = basename($_FILES["profile_photo"]["name"]);
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "File is not an image.";
        }
    } else {
        $profile_photo = $admin_details['profile_photo']; // Retain existing profile photo
    }

    // Update admin details
    $update_sql = "UPDATE admins SET name='$name', email='$email', phone='$phone', address='$address', role='$role', profile_photo='$profile_photo' WHERE id=$admin_id";
    if ($conn->query($update_sql) === TRUE) {
        echo "Record updated successfully";
        // Refresh admin details
        $sql = "SELECT * FROM admins WHERE id = $admin_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $admin_details = $result->fetch_assoc();
        }
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
   <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
        }
        .edit-profile-container {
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
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?php if (!empty($admin_details) && !empty($admin_details['profile_photo'])) : ?>
                        <?php
                        $profile_photo_path = 'uploads/' . $admin_details['profile_photo'];
                        if (file_exists($profile_photo_path)) {
                            echo '<img src="' . $profile_photo_path . '" alt="Profile Photo" class="profile-photo" style="width: 30px; height: 30px; border-radius: 50%;">';
                        } else {
                            echo '<img src="uploads/default.jpg" alt="Default Profile Photo" class="profile-photo" style="width: 30px; height: 30px; border-radius: 50%;">';
                        }
                        ?>
                    <?php else : ?>
                        <img src="uploads/default.jpg" alt="Default Profile Photo" class="profile-photo" style="width: 30px; height: 30px; border-radius: 50%;">
                    <?php endif; ?>
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="admin_profile.php">Profile</a>
                    <a class="dropdown-item" href="logout.php">Logout</a>
                </div>
            </li>
        </ul>
    </div>
</nav>

<div class="container edit-profile-container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Admin Profile</div>
                <div class="card-body">
                    <form action="edit_admin_profile.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($admin_details['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($admin_details['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($admin_details['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($admin_details['address']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <input type="text" class="form-control" id="role" name="role" value="<?php echo htmlspecialchars($admin_details['role']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="profile_photo">Profile Photo</label>
                            <input type="file" class="form-control-file" id="profile_photo" name="profile_photo">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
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
