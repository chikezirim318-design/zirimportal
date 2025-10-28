<?php
// Start the session
session_start();

// Initialize variables for form data
$name = $email = $phone = $state = $LGA = $gender = $password = $confirm = "";
$error = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $state = htmlspecialchars($_POST['state']);
    $LGA = htmlspecialchars($_POST['LGA']);
    $gender = htmlspecialchars($_POST['gender']);
    $password = htmlspecialchars($_POST['password']);
    $confirm = htmlspecialchars($_POST['confirm']);

    // Form validation
    if (empty($name) || empty($email) || empty($phone) || empty($state) || empty($LGA) || empty($gender) || empty($password) || empty($confirm)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        // If validation is successful, redirect to the dashboard
        $_SESSION['success'] = "Registration successful! Please log in.";
        header("Location: dashboard.php"); // Redirect to the student dashboard
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CFE Portal - Registration</title>
  <link href="css/register.css" rel="stylesheet" />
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
    <a href="#home">Home</a>
    <a href="about.html">About</a>
  </div>

  <div class="container">
    <h2>Student Registration</h2>

    <?php
      if (isset($error) && !empty($error)) {
          echo "<p style='color:red;'>$error</p>";
      }
    ?>

    <form action="register.php" method="POST">
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>

      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" value="<?php echo $phone; ?>" required>

      <label for="state">State of Origin:</label>
      <select id="state" name="state" required>
        <option value="">--Select State--</option>
        <option value="Abia" <?php echo ($state == 'Abia') ? 'selected' : ''; ?>>Abia</option>
        <option value="Adamawa" <?php echo ($state == 'Adamawa') ? 'selected' : ''; ?>>Adamawa</option>
        <!-- Add all other states here -->
      </select>

      <label for="LGA">LGA:</label>
      <input type="text" id="LGA" name="LGA" value="<?php echo $LGA; ?>" required>

      <label for="gender">Gender:</label>
      <select id="gender" name="gender" required>
        <option value="">--Select Gender--</option>
        <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
        <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
      </select>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <label for="confirm">Confirm Password:</label>
      <input type="password" id="confirm" name="confirm" required>

      <button type="submit">Register</button>
    </form>

    <p class="acct-p">Already have an account? <a href="login.php">Login</a></p>
  </div>

  <footer>
    <p>&copy; 2025 CFE Examination Portal | All Rights Reserved</p>
  </footer>

  <script>
    function toggleNavbar() {
      const navbar = document.getElementById("navbar");
      navbar.classList.toggle("active");
    }
  </script>
</body>
</html>