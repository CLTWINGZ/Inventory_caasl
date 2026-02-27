<?php


$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "aviation_inventory";
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   $check_query="SELECT * FROM admins WHERE email='$email'";
   $result = mysqli_query($conn, $check_query);
   if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('User with this email already exists. Please use a different email address.');</script>";
} else {
    $sql = "INSERT INTO admins (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: ". $sql. "<br>". mysqli_error($conn);
    }
}}

mysqli_close($conn);
?>