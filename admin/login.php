<?php
session_start();
require_once '../config/db.php';          
require_once '../authentication/auth.php';         

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']);  // consider password_hash in future

    $user = getUserByEmail($pdo, $email); // get user from database

    // Check if $user is valid AND is an array (not false or string)
    if (is_array($user) && $user['password'] === $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <?php include('./layouts/head.php'); ?>

<?php include('./layouts/navbar.php'); ?>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>W3Admin Dashboard - Free Dashboard for HTML5/w3css by W3MIX</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
  <link rel="stylesheet" href="./assets/icons/font-awesome-4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="./assets/css/w3pro-4.13.css">
  <link rel="stylesheet" href="./assets/css/w3-theme.css">
  <link rel="stylesheet" href="./assets/css/admin-styles.css">
  <link rel="stylesheet" href="./assets/css/scrollbar.css">
</head>

<body class="w3-light-grey">

<div class="w3-main" style="margin-top:54px">
  <div style="padding:16px 32px">
    <div class="w3-padding-32">
      <div class="w3-auto" style="width:380px">
        <div class="w3-white w3-round w3-margin-bottom w3-border">
          <div class="w3-padding-large">
            <div class="w3-center w3-padding-16">
              <img src="./assets/admin-logo.png" alt="w3mix" class="w3-image">
              <p>Admin SIGN IN</p>
            </div>

            <!-- ✅ Start Form -->
            <form method="POST" action="">
              <div class="w3-margin-bottom">
                <input type="text" name="email" class="w3-input w3-round w3-border" placeholder="Enter Email" required>
              </div>
              <div class="w3-margin-bottom">
                <input type="password" name="password" class="w3-input w3-round w3-border" placeholder="Enter Password" required>
              </div>

              <button type="submit" class="w3-button w3-round w3-margin-bottom w3-primary w3-block">Sign In</button>
            </form>
            <!-- ✅ End Form -->

            <p class="mt-3 w3-center">
              Don't have an account? 
              <a href="../register.php" class="text-decoration-none w3-text-green">Register here</a>
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('./layouts/footer.php'); ?>  
</body>

</html>
