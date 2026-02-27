<?php
// Start session
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page after logout
header("location: login.php");
exit;
?>
<?php
// Start session
session_start();

// If logout request is received, redirect to logout.php
if(isset($_GET['logout'])) {
    include('logout.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Your head content goes here -->
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <!-- Your navbar content goes here -->
        <!-- Logout link -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="?logout=true">Logout</a>
            </li>
        </ul>
    </nav>
    <!-- Your body content goes here -->
</body>
</html>
