<?php
session_start();

$sex = $surname = $firstname = $othername = $state = $lga = $bio = $password = $confirm_password = $email = $phone = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sex = htmlspecialchars($_POST['sex']);
    $surname = htmlspecialchars($_POST['surname']);
    $firstname = htmlspecialchars($_POST['firstname']);
    $othername = htmlspecialchars($_POST['othername']);
    $state = htmlspecialchars($_POST['state']);
    $lga = htmlspecialchars($_POST['lga']);
    $bio = htmlspecialchars($_POST['bio']);
    $password = htmlspecialchars($_POST['password']);
    $confirm_password = htmlspecialchars($_POST['confirm']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);

    // Validate that all fields are filled
    if (empty($sex) || empty($surname) || empty($firstname) || empty($state) || empty($lga) || empty($bio) || empty($password) || empty($confirm_password) || empty($email) || empty($phone)) {
        $error = "All fields are required!";
    } else {
        // Check if the passwords match
        if ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Assuming the admin is unique, redirect after registration
            // Here you can store user data in the session or database if needed
            $_SESSION['admin_logged_in'] = true;  // To simulate an admin login
            header("Location: dashboard.html");  // Redirect to the dashboard
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CFA_Admin Registration</title>
  <link rel="stylesheet" href="css/register.css">
</head>
<body>

<header>
  <div class="hamburger" onclick="toggleNavbar()">
    <div></div>
    <div></div>
    <div></div>
  </div>
  <img src="image/logo.jpg" alt="CFE Logo">
</header>

<div id="navbar">
  <a href="../index.html">Home</a>
  <a href="about.html">About</a>
</div>

<div class="container">
  <h2>Register New Admin</h2>
  
  <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

  <form action="register.php" method="POST" enctype="multipart/form-data">
    <div>
      <label for="sex">Sex:</label>
      <select id="sex" name="sex" required>
        <option value="">-- Select Sex --</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </div>

    <div>
      <label for="surname">Surname:</label>
      <input type="text" id="surname" name="surname" required>
    </div>

    <div>
      <label for="firstname">First Name:</label>
      <input type="text" id="firstname" name="firstname" required>
    </div>

    <div>
      <label for="othername">Other Name:</label>
      <input type="text" id="othername" name="othername">
    </div>

    <div>
      <label for="state">State:</label>
      <select id="state" name="state" required>
        <option value="">-- Select State --</option>
        <option value="Abia">Abia</option>
        <option value="Lagos">Lagos</option>
        <option value="Enugu">Enugu</option>
        <option value="Kano">Kano</option>
        <option value="Others">Others</option>
      </select>
    </div>

    <div>
      <label for="lga">Local Government Area:</label>
      <input type="text" id="lga" name="lga" required>
    </div>

    <div>
      <label for="bio">Biography:</label>
      <textarea id="bio" name="bio" required></textarea>
    </div>

    <div>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div>
      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" required>
    </div>

    <!-- Removed passport upload field -->
    
    <div>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
    </div>

    <div>
      <label for="confirm">Confirm Password:</label>
      <input type="password" id="confirm" name="confirm" required>
    </div>

    <button type="submit">Register Admin</button>
  </form>

  <h4 style="margin-top:20px; align-text:center; margin-left:70px;">
    Already an admin? <a href="login.php" style="text-decoration: none; color: 003366;">Login</a>
  </h4>
</div>

<footer>
  &copy; 2025 CFE Examination Portal. Admin System.
</footer>

<script>
  function toggleNavbar() {
    document.getElementById("navbar").classList.toggle("active");
  }
</script>

</body>
</html>