<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['password'])) {
    $_SESSION['password'] = 'password123';
}

if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_new_password'];

    if ($current !== $_SESSION['password']) {
        echo "<script>alert('Current password is incorrect.');</script>";
    } elseif ($new !== $confirm) {
        echo "<script>alert('New passwords do not match.');</script>";
    } elseif (strlen($new) < 6) {
        echo "<script>alert('Password must be at least 6 characters.');</script>";
    } else {
        $_SESSION['password'] = $new;
        echo "<script>alert('Password changed successfully.');</script>";
    }
}

if (isset($_POST['upload_profile'])) {
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $targetDir = "uploads/";
        $fileName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", basename($_FILES["profile_image"]["name"]));
        $targetFile = $targetDir . time() . "_" . $fileName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
                $_SESSION['profile_image'] = $targetFile;
            } else {
                echo "<script>alert('Failed to upload image.');</script>";
            }
        } else {
            echo "<script>alert('Only JPG, JPEG, PNG & GIF files are allowed.');</script>";
        }
    }
}

// Language and Mode
if (!isset($_SESSION['lang'])) $_SESSION['lang'] = 'en';
if (isset($_POST['language'])) $_SESSION['lang'] = $_POST['language'];
$lang = $_SESSION['lang'];

$texts = [
    'en' => ['welcome' => 'Welcome Back', 'settings' => 'Settings'],
    'fr' => ['welcome' => 'Bienvenue', 'settings' => 'Paramètres'],
    'ig' => ['welcome' => 'Nnọọ', 'settings' => 'Ntọala'],
    'yo' => ['welcome' => 'Kaabo', 'settings' => 'Eto'],
    'ha' => ['welcome' => 'Barka da zuwa', 'settings' => 'Saituna'],
];





?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Exam Portal</title>
  <link rel="stylesheet" href="dashboard.css">
  <style>
      
    * {  
      box-sizing: border-box;  
      margin: 0;  
      padding: 0;  
    }  body {  
  font-family: 'Segoe UI', sans-serif;  
  background: #f0f2f5;  
  min-height: 100vh;  
}  
body.light {
  background-color: #f0f2f5;
  color: #000;
}

body.dark {
  background-color: #222;
  color: #fff;
}

.sidebar a, header, .content-section, .form-group input, textarea {
  transition: all 0.3s ease;
}

/* Sidebar */  
.sidebar {  
  position: fixed;  
  top: 0;  
  left: 0;  
  width: 250px;  
  height: 100%;  
  background: #002244;  
  color: white;  
  padding: 20px;  
  transform: translateX(-100%);  
  transition: transform 0.3s ease;  
  z-index: 995;  
}  

.sidebar.active {  
  transform: translateX(0);  
}  

.sidebar h2 {  
  text-align: center;  
  margin-bottom: 30px;  
}  

.sidebar a {  
  display: block;  
  padding: 12px;  
  color: white;  
  text-decoration: none;  
  margin: 10px 0;  
  border-radius: 5px;  
  cursor: pointer;  
  transition: background 0.2s ease;  
}  

.sidebar a:hover,  
.sidebar a.active-link {  
  background: #004488;  
}  

/* Header */  
header {  
  position: static;  
  top: 0;  
  left: 0;  
  right: 0;  
  background: yellow;  
  display: flex;  
  justify-content: space-between;  
  align-items: center;  
  padding: 15px 20px;  
  z-index: 800;  
  box-shadow: 0 0 5px rgba(0,0,0,0.1);  
}  

.hamburger {  
  font-size: 24px;  
  cursor: pointer; 
  z-index: 1000; 
}  

.profile {  
  display: flex;  
  align-items: center;  
  
}  

.profile img {  
  width: 70px;  
  height: 70px;  
  margin-right: 10px;  
  top:0;
  cursor:pointer;
  
}  
.profile img :hover {  
  background: #004488;  
}  
/* Content */  
.content-section {  
  display: none;  
  background: #fff;  
  padding: 20px;  
  border-radius: 10px;  
  box-shadow: 0 0 5px rgba(0,0,0,0.1);  
  margin-top: 80px;  
  margin-left: 20px;  
  margin-right: 20px;  
}  

.content-section.active {  
  display: block;  
}  

/* Cards */  
.card-grid {  
  display: grid;  
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));  
  gap: 20px;  
  margin-top: 20px;  
}  

.card {  
  background: #ffffff;  
  padding: 20px;  
  border-radius: 10px;  
  text-align: center;  
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);  
  transition: transform 0.3s ease;  
}  

.card:hover {  
  transform: translateY(-5px);  
}  

.card h4 {  
  margin-bottom: 10px;  
  color: #004488;  
}  

.card p {  
  font-size: 1.5rem;  
  font-weight: bold;  
}  
/* Admin Info Section */
.admin-info {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

/* Admin Info Card */
.admin-card {
  background: #ffffff;
  padding: 20px;
  border-radius: 10px;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.admin-card h4 {
  color: #004488;
  margin-bottom: 10px;
  font-size: 1.2rem;
}

.admin-card p {
  font-size: 1.2rem;
  font-weight: bold;
  color: #333;
}

/* Profile Settings */  
.profile-settings-container {  
  max-width: 800px;  
  margin: auto;  
  font-family: Arial, sans-serif;  
}  

.profile-settings-container h2 {  
  margin-bottom: 1rem;  
  border-bottom: 1px solid #ccc;  
  padding-bottom: 0.5rem;  
}  

.form-group {  
  margin-bottom: 1rem;  
}  

label {  
  display: block;  
  font-weight: bold;  
  margin-bottom: 5px;  
}  

input, select {  
  width: 100%;  
  padding: 10px;  
  font-size: 1rem;  
  border-radius: 5px;  
  border: 1px solid #ccc;  
}  

img.profile-img {  
  width: 100px;  
  height: 100px;  
  object-fit: cover;  
  border-radius: 50%;  
  margin-bottom: 10px;  
}  

button {  
  padding: 10px 20px;  
  font-size: 1rem;  
  background: #004488;  
  color: white;  
  border: none;  
  border-radius: 5px;  
  cursor: pointer;  
}  

button[type="reset"] {  
  background: #999;  
}  

/* Settings section */  
.setting-item {  
  display: flex;  
  justify-content: space-between;  
  align-items: center;  
  background: #eee;  
  padding: 10px;  
  border-radius: 5px;  
  cursor: pointer;  
  margin: 10px 0;  
}
.setting-item a {  
    text-decoration:none;
    color:blue;

}
.setting-item  a:hover,  
.setting-item  a.active-link {  
  background: red;  
}  
.setting-options {  
  display: none;  
  margin: 10px 0 20px 0;  
  padding: 10px;  
  background: #f9f9f9;  
  border-left: 3px solid #004488;  
  border-radius: 5px;  
}  
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0;
  right: 0; bottom: 0;
  background-color: #ccc;
  transition: 0.4s;
  border-radius: 24px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px; width: 18px;
  left: 4px; bottom: 3px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: #004488;
}

input:checked + .slider:before {
  transform: translateX(26px);
}


/* Responsive */  
@media (min-width: 768px) {  
  .sidebar {  
    transform: translateX(0);  
  }  

  header {  
    left: 250px;  
    width: calc(100% - 250px);  
  }  

  .content-section {  
    margin-left: 270px;  
    margin-top: 90px;  
    width: calc(100% - 300px);  
  }  

  .hamburger {  
    display: none;  
  }  
}

/* DARK MODE  */
body.dark {
  background-color: #121212;
  color: #e0e0e0;
}

body.dark .sidebar {
  background: #1a1a2e;
  color: #fff;
}

body.dark .sidebar a {
  color: #ccc;
}

body.dark .sidebar a:hover,
body.dark .sidebar a.active-link {
  background: #333b55;
}

body.dark header {
  background: #1a1a1a;
  color: #fff;
}

body.dark .content-section {
  background: #1e1e1e;
  color: #e0e0e0;
  box-shadow: 0 0 10px rgba(255,255,255,0.05);
}

body.dark .card,
body.dark .admin-card {
  background: #2a2a2a;
  color: #fff;
  box-shadow: 0 2px 5px rgba(255,255,255,0.1);
}

body.dark .card h4,
body.dark .admin-card h4 {
  color: #66b2ff;
}

body.dark .card p,
body.dark .admin-card p {
  color: #ddd;
}

body.dark input,
body.dark select,
body.dark textarea {
  background: #333;
  color: #fff;
  border: 1px solid #555;
}

body.dark .setting-item {
  background: #2b2b2b;
  color: #fff;
}

body.dark .setting-options {
  background: #222;
  border-left-color: #66b2ff;
}

body.dark button {
  background: #004488;
  color: #fff;
}

body.dark button[type="reset"] {
  background: #555;
}
/**logout**/
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}

.modal-box {
  background: #fff;
  padding: 30px;
  border-radius: 10px;
  text-align: center;
  max-width: 300px;
  width: 90%;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
}

.modal-box h3 {
  margin-bottom: 15px;
}

.modal-buttons {
  display: flex;
  justify-content: space-around;
  gap: 10px;
  margin-top: 20px;
}

.modal-buttons button {
  padding: 10px 15px;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
}

.modal-buttons button:first-child {
  background: #d9534f;
  color: white;
}

.modal-buttons button:last-child {
  background: #6c757d;
  color: white;
}
/*for simple students stuff*/
.student-entry {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px;
  border-bottom: 1px solid #ccc;
  position: relative;
}

.menu-dots {
  cursor: pointer;
  font-size: 20px;
  padding: 0 10px;
}
.student-menu {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: background 0.3s;
}

.student-menu button {
  background: transparent;
  color: #222;
  border: none;
  padding: 10px 16px;
  margin: 5px 0;
  width: 100%;
  text-align: left;
  font-weight: 500;
  border-radius: 6px;
  transition: all 0.2s;
  cursor: pointer;
}

.student-menu button:hover {
  background-color: #f2f2f2;
}




</style>
</head>
<body class="<?php echo $mode === 'dark' ? 'dark' : 'light'; ?>">
  <div class="sidebar" id="sidebar">
    <h2>Admin Panel</h2>
    <a onclick="showContent('dashboard')">Dashboard</a>
   
    
    <a onclick="showContent('view')">Search Candidates</a>
    <a onclick="showContent('announcements')">Announcements</a>
    <a onclick="showContent('logs')">User Logs</a>
    <a onclick="showContent('profile')">Admin Profile</a>
    <a onclick="showContent('settings')">Settings</a>
<a href="#" onclick="showLogoutModal()">Logout</a>
  </div>
<header>
  <span class="hamburger" onclick="toggleSidebar()">☰</span>
  <h3><?php echo $texts[$lang]['welcome']; ?></h3>
  <div class="profile">
    <?php if (isset($_SESSION['profile_image'])): ?>
     <a onclick="showContent('profile')"> <img src="<?php echo $_SESSION['profile_image']; ?>" alt="Profile">
    <?php else: ?>
      <img src="" alt="Add Profile">
    <?php endif; ?></a>
    <span>logged in </span>
  </div>
</header>



<?php include 'dashboard_logic.php'; ?>
<div id="dashboard" class="content-section active">
  <h3>Dashboard Overview</h3>
  <div class="notification-box">
    <p><?php echo $dashboardNotification; ?></p>
  </div>
  <div class="admin-info">
    <div class="admin-card">
      <h4>Admin Name</h4>
      <p><?php echo $adminName; ?></p>
    </div>
    <div class="admin-card">
      <h4>Role</h4>
      <p><?php echo $adminRole; ?></p>
    </div>
    <div class="admin-card">
      <h4>Email</h4>
      <p><?php echo $adminEmail; ?></p>
    </div>
    <div class="admin-card">
      <h4>Last Login</h4>
      <p><?php echo $lastLogin; ?></p>
    </div>
  </div>
</div>

<div id="upload" class="content-section">
  <h3>Upload Results</h3>
  <form action="upload_result.php" method="POST" enctype="multipart/form-data">
    <label for="resultFile">Select Result File:</label>
    <input type="file" name="resultFile" id="resultFile" required>
    <button type="submit" name="upload">Upload</button>
  </form>
</div>



<div id="announcements" class="content-section">
  <form action="submit_announcement.php" method="POST">
    <textarea name="announcementText" placeholder="Write the announcement..."></textarea>
    <button type="submit">Post Announcement</button>
   <?php
      if (isset($message) && !empty($message)) {
          echo "<p style='color:red;'>$message</p>";
      }
    ?>
  </form>
</div>
<div id="view" class="content-section">
  <h2>Search Candidates</h2>

  <!-- Form is optional with AJAX; prevent default if used -->
  <form onsubmit="return false;">
    <input type="text" id="searchBox" placeholder="Search student..." onkeyup="performSearch()" />
  </form>

  <!-- Results will be loaded here -->
  <div id="searchResults"></div>
</div>


<div id="logs" class="content-section"><h3>Student Logs</h3></div>

<div id="profile" class="content-section">
  
    <h2>Profile Settings</h2>
  <form method="POST" enctype="multipart/form-data" >
  <div class="form-group">
    <label for="profile_image">Upload Profile Image:</label><br>
    <input type="file" name="profile_image" accept="image/*" required>
  </div>

  <button type="submit" name="upload_profile">Upload</button>
</form>


 <h2>Change Password</h2>
<form method="POST" class="change-password-form">
  <div class="form-group">
    <label>Current Password</label>
    <input type="password" name="current_password" required>
  </div>

  <div class="form-group">
    <label>New Password</label>
    <input type="password" name="new_password" required>
  </div>

  <div class="form-group">
    <label>Confirm New Password</label>
    <input type="password" name="confirm_new_password" required>
  </div>

  <button type="submit" name="change_password">Change Password</button>
</form> 
</div>


<div id="settings" class="content-section">
  <h3><?php echo $texts[$lang]['settings']; ?></h3>

  
  <!-- Theme Mode Selection -->
 <label class="switch">
  <input type="checkbox" id="mode-toggle" <?php if ($mode === 'dark') echo 'checked'; ?>>
  <span class="slider"></span>
</label>


  <!-- Language Selection -->
  <form method="POST" style="margin-bottom: 20px;">
    <div class="setting-item">
      <label for="language">Choose Language:</label>
      <select name="language" onchange="this.form.submit()">
        <option value="en" <?php if($lang=='en') echo 'selected'; ?>>English</option>
        <option value="fr" <?php if($lang=='fr') echo 'selected'; ?>>French</option>
        <option value="ig" <?php if($lang=='ig') echo 'selected'; ?>>Igbo</option>
        <option value="yo" <?php if($lang=='yo') echo 'selected'; ?>>Yoruba</option>
        <option value="ha" <?php if($lang=='ha') echo 'selected'; ?>>Hausa</option>
      </select>
    </div>
  </form>


  <!-- Notifications -->
  <div class="setting-item">
    <span>Email Notifications</span>
    <label class="switch">
      <input type="checkbox" checked>
      <span class="slider round"></span>
    </label>
  </div>


  <!-- Account Settings -->
  <div class="setting-item">
    <a onclick="showContent('profile')">Profile</a>
    <a href="#" onclick="showLogoutModal()">Logout</a>
  </div>
</div>

<!--logout with js-->
<div id="logoutModal" class="modal-overlay">
  <div class="modal-box">
    <h3>Confirm Logout</h3>
    <p>Are you sure you want to log out?</p>
    <div class="modal-buttons">
      <button onclick="proceedLogout()">Yes, Logout</button>
      <button onclick="closeLogoutModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
//for sidebar
  
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
  }

  function showContent(id) {
    document.querySelectorAll('.content-section').forEach(section => {
      section.classList.remove('active');
      if (section.id === id) section.classList.add('active');
    });
    document.getElementById('sidebar').classList.remove('active');
  }
  function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
  }

  function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
  }

  function proceedLogout() {
    window.location.href = 'logout.php';
  }

  document.addEventListener('DOMContentLoaded', () => {
    showContent('dashboard');
  });
 

function performSearch() {
    const query = document.getElementById('searchBox').value;

    // Create AJAX request
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'search.php?query=' + encodeURIComponent(query), true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById('searchResults').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

// Dummy functions for menu actions
function uploadFor(name) {
    alert("Uploading results for " + name);
}

function notifyStudent(name) {
    alert("Sending notification to " + name);
}

// Dummy toggle for menu (add your real toggle logic)
function toggleMenu(elem) {
    const menu = elem.nextElementSibling;
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

  



</script>


</body>
</html>