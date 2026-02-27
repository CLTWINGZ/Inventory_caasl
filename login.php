<?php
// Include the login logic at the very beginning
include('./log_db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
  <style>
  body {
  background-color: #00205b; /* Aviation blue */
  color: #ffffff; /* White text */
  background-image: url('background.jpg'); /* Replace with your background image */
  background-position: center center; /* Center the image */
  background-repeat: no-repeat; /* Avoid repeating the image */
  background-size: cover; /* Cover the entire viewport */
  background-attachment: fixed; /* Fix the background so it doesn’t scroll */
  font-family: 'Arial', sans-serif; /* Font for better readability */
}

.login-form {
  max-width: 400px;
  margin: 0 auto;
  padding: 30px;
  background: rgba(255, 255, 255, 0.1); /* Semi-transparent white background */
  border-radius: 12px; /* Rounded corners */
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Subtle shadow for depth */
  backdrop-filter: blur(10px); /* Frosted glass effect */
  border: 1px solid rgba(255, 255, 255, 0.2); /* Light border matching the form background */
}

.navbar-brand img {
  filter: brightness(0) invert(1); /* Invert the logo colors */
  height: 50px; /* Consistent logo height */
}

.login-form h2 {
  color: #ffffff; /* White text */
  margin-bottom: 20px; /* Space below heading */
  font-size: 24px; /* Larger heading font size */
}

.form-label {
  color: #e0e0e0; /* Lighter white for labels */
}

.form-control {
  background-color: rgba(255, 255, 255, 0.2); /* Slightly transparent white background */
  color: #ffffff; /* White text */
  border-radius: 5px; /* Rounded corners for input fields */
  border: 1px solid rgba(255, 255, 255, 0.4); /* Light border for input fields */
  transition: border-color 0.3s ease; /* Smooth transition for border color */
}

.form-control:focus {
  border-color: #ffa500; /* Highlight border color on focus */
  box-shadow: 0 0 5px rgba(255, 165, 0, 0.5); /* Light shadow on focus */
}

.btn-primary {
  background-color: #ffa500; /* Aviation orange */
  border-color: #ffa500; /* Aviation orange */
  border-radius: 5px; /* Rounded corners for buttons */
  padding: 10px 20px; /* Comfortable padding */
  font-size: 16px; /* Larger text for better readability */
  transition: background-color 0.3s ease, border-color 0.3s ease; /* Smooth transition for hover effect */
}

.btn-primary:hover {
  background-color: #ff8c00; /* Darker shade of aviation orange on hover */
  border-color: #ff8c00; /* Darker shade of aviation orange on hover */
}

.error {
  color: #ff4d4d; /* Red for error messages */
  font-size: 14px; /* Slightly larger font for readability */
}

.text-center a {
  color: #ffa500; /* Aviation orange for links */
  text-decoration: none; /* Remove underline */
  transition: color 0.3s ease; /* Smooth color transition on hover */
}

.text-center a:hover {
  color: #ff8c00; /* Darker shade of aviation orange on hover */
  text-decoration: underline; /* Underline on hover for better UX */
}

  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="login-form my-5">
          <a class="navbar-brand" href="#">
            <img src="logo.png" width="280" height="70" class="d-inline-block align-top" alt="">
            <h2 class="text-center mb-4">Login</h2>
          </a>
          <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" id="username" name="username" class="form-control" required>
            </div>
            
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>
            <?php include("./log_db.php");?>
            
            <div class="text-center mt-3">
              <a href="./registration.php">Don't have an account? Register here</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS and jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
