<?php include("reg_db.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Page</title>
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/x-icon" href="./favicon .ico">
  <style>
    body {
      background-color:  #00205b; /* Aviation blue */
      color: #ffffff; /* White text */
    }
    .registration-form {
      max-width: 400px;
      margin: 0 auto;
      padding: 20px;
      background-color: #0056b3; /* Aviation blue variant */
      border-radius: 10px;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand img {
      filter: brightness(0) invert(1); /* Invert the logo colors */
    }
    .registration-form h2 {
      color: #ffffff; /* White text */
    }
    .form-label {
      color: #ffffff; /* White text */
    }
    .form-control {
      background-color: #ffffff; /* White background */
      color: #000000; /* Black text */
    }
    .btn-primary {
      background-color: #ffa500; /* Aviation orange */
      border-color: #ffa500; /* Aviation orange */
    }
    .btn-primary:hover {
      background-color: #ff8c00; /* Darker shade of aviation orange on hover */
      border-color: #ff8c00; /* Darker shade of aviation orange on hover */
    }
    .error {
      color: red;
    }
    .text-center a {
      color: #ffa500; /* White text */
      text-decoration: none; /* Remove underline */
    }
    .text-center a:hover {
      color: #ffa500; /* Aviation orange on hover */
      text-decoration: underline;
    }
  </style>
</head>
<body>
  
  <div class="container my-4">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="registration-form">
          <a class="navbar-brand" href="#">
            <img src="logo.png" width="280" height="70" class="d-inline-block align-top" alt="">
            <h2 class="text-center mb-4">Register</h2>
          </a>
          <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" id="username" name="username" class="form-control" required>
              <?php if(isset($usernameError)) echo '<span class="error">' . $usernameError . '</span>'; ?>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" class="form-control" required>
              <?php if(isset($emailError)) echo '<span class="error">' . $emailError . '</span>'; ?>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-control" required>
              <?php if(isset($passwordError)) echo '<span class="error">' . $passwordError . '</span>'; ?>
            </div>
            <div class="mb-3">
              <label for="confirm-password" class="form-label">Confirm Password</label>
              <input type="password" id="confirm-password" name="confirm-password" class="form-control" required>
              <?php if(isset($confirmPasswordError)) echo '<span class="error">' . $confirmPasswordError . '</span>'; ?>
            </div>
            <div class="mb-3">
              <button type="submit" class="btn btn-primary w-100">Register</button>
            </div>
            <div class="text-center">
              <a href="./login.php">Already have an account? Login here</a>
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
