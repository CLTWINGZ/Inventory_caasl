<?php

// Start session and output buffering
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection parameters
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "aviation_inventory";

// Establish database connection
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the request method is POST (i.e., form submission)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // Validation
    $isValid = true;
    if (empty($username) || empty($password)) {
        echo '<span class="error">Username and password are required</span>';
        $isValid = false;
    }

    if ($isValid) {
        // Query to check user credentials
        $sql = "SELECT * FROM admins WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        // Check if the query was executed successfully
        if ($result) {
            // Check if a user with the given username exists
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                // Verify the password
                if (password_verify($password, $row["password"])) {
                    // Set session variables
                    $_SESSION['logged_in'] = true;
                    $_SESSION['username'] = $username;
                    $_SESSION['admin_id'] = $row['id']; // Store the admin ID in the session
                    // Redirect to index.php after successful login
                    header("Location: index.php");
                    exit; // Exit to prevent further execution
                } else {
                    echo '<span class="error">Invalid password</span>';
                }
            } else {
                echo '<span class="error">User not found</span>';
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Close database connection
mysqli_close($conn);


?>
