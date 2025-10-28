<?php
session_start();

// login email and password
$login_email = "chikezirim318@gmail.com";
$login_password = "password123";

$error = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? "";
    $password = $_POST['password'] ?? "";

    
    if ($email === $login_email && $password === $login_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CFE Portal - Admin Login</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>

  <header>
    <img src="image/logo.jpg" alt="Logo">
    <div class="hamburger" onclick="toggleNavbar()">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </header>
  <div id="navbar">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
  </div>

  <div class="container">
    <h2>Admin Login</h2>

    <?php
      if (!empty($error)) {
          echo "<p style='color:red; text-align:center;'>$error</p>";
      }
    ?>

    <form action="login.php" method="POST">
      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>
    </form>

    <h5 style="text-align:center; margin-top:20px;">
      Forgot your password? 
      <a href="forgot.html" style="color:#003366; font-weight:bold; text-decoration:none;">Reset it</a>
    </h5>

    <h5 style="text-align:center; margin-top:10px;">
      Want to be an Admin? 
      <a href="register.php" style="color:#003366; font-weight:bold; text-decoration:none;">Register</a>
    </h5>
  </div>

  <script>
    function toggleNavbar() {
      const navbar = document.getElementById("navbar");
      navbar.classList.toggle("active");
    }
  </script>
</body>
</html>
