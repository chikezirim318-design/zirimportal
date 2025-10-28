<!DOCTYPE html>
<html lang="en">
  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="css/dashboard.css">
<head>
  

 
    
</head>
<body>

  <header>
    <div class="hamburger" onclick="toggleSidebar()">
      <div></div>
      <div></div>
      <div></div>
    </div>

    <h1>Welcome to your Dashboard, Student!</h1>


  </header>

  <div class="left-sidebar" id="leftSidebar">
    <a href="javascript:void(0);" onclick="toggleSection('searchSection')" data-lang="profile">Search</a>
    <div class="search-bar" id="searchSection">
      <input type="text" placeholder="Search..." />
      <button>🔍</button>
    </div>
    <a href="javascript:void(0);" onclick="toggleSettings()" data-lang="settings">Settings ⚙️</a>
    <a href="javascript:void(0);" onclick="toggleSection('logoutSection')" data-lang="logout">Log Out</a>
  </div>
  <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

  <div class="settings-modal" id="settingsModal">
    <div class="settings-content">
      <h3 data-lang="settings">Settings</h3>
      
     <div class="setting-item" id="darkModeSetting" onclick="toggleSettingOptions('darkModeOptions')">
  <span>Mode</span>
  <span>🔽</span>
</div>
<div class="setting-options" id="darkModeOptions">
  <select id="modeSelect" onchange="changeMode()">
    <option value="light">Light Mode</option>
    <option value="dark">Dark Mode</option>
  </select>
</div>
      <div class="setting-item" onclick="toggleSettingOptions('passwordOptions')">
        <span data-lang="change-password">Change Password</span>
        <span>🔽</span>
      </div>
      <div class="setting-options" id="passwordOptions">
        <input type="password" placeholder="Old Password" />
        <input type="password" placeholder="New Password" />
        <input type="password"placeholder="Confirm Password "
        <button>Change Password</button>
      </div>

      <!-- Language Change Option -->
 
   
    <div class="setting-item" onclick="toggleSettingOptions('languageOptions')">
  <span>Language</span>
  <span>🔽</span>
</div>
<div class="setting-options" id="languageOptions">
  <label for="languageSelect">Choose Language:</label>
  <select id="languageSelect" name="language">
    <option value="en">English</option>
    <option value="fr">French</option>
    <option value="ig">Igbo</option>
    <option value="yo">Yoruba</option>
    <option value="ha">Hausa</option>
  </select>
</div>
  <div class="setting-item" onclick="toggleSettingOptions('Add-profile')">
        <span>Upload profile</span>
        <span>🔽</span>
      </div>
      <div class="setting-options" id="Add-profile">
 <h2>Profile Settings</h2>
    <h5 style="Color:
      red;
      ">Make sure your profile suits your Registration info</h5>
      <form>
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" placeholder="Enter name">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" placeholder="Enter email">
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <input type="tel" placeholder="Enter phone number">
        </div>
        <div class="form-group">
          <label> Password</label>
          <input type="password" placeholder="password">
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" placeholder="Confirm password">
        </div>
        <div class="form-group">
          <label>Add profile  Image</label>
          <input type="file" accept="image/*">
        </div>
        <button type="submit">Add profile</button>
   
      </form>
      </div>


      <button onclick="toggleSettings()"class="chikezirim-btn">Go BACK</button>
  </div>
   </div>

  <nav>
    <ul>
      <li><a href="javascript:void(0);" onclick="toggleSection('profileInfo')" data-lang="profile">Profile</a></li>
      <li><a href="javascript:void(0);" onclick="toggleSection('gradesSection')" data-lang="grades">Grades</a></li>
      <li><a href="javascript:void(0);" onclick="toggleSection('assignmentsSection')" data-lang="assignments">Assignments</a></li>
      <li><a href="javascript:void(0);" onclick="toggleSection('messagesSection')" data-lang="messages">Messages</a></li>
      <li><a href="javascript:void(0);" onclick="toggleSection('notificationsSection')" data-lang="notifications">Notifications</a></li>
    </ul>
  </nav>

  <div class="container">
    <div class="profile-info" id="profileInfo">
      <img src="image/student_profile.jpg" alt="Profile Picture">
      <h2>Student Information</h2>
      <p><strong>ID:</strong> 12345678</p>
      <p><strong>Email:</strong> student@example.com</p>
      <p><strong>Gender:</strong> Male</p>
      <p><strong>DOB:</strong> 2000-01-01</p>
    </div>

    <div class="section" id="gradesSection">
      <h3>Your Grades</h3>
      <table class="grades-table">
        <thead>
          <tr>
            <th>Subject</th>
            <th>Grade</th>
            <th>Comments</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Math</td>
            <td>A</td>
            <td>Excellent</td>
          </tr>
          <tr>
            <td>English</td>
            <td>B+</td>
            <td>Good work</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
<!-- student_dashboard.html (Student Folder) -->
<div class="section" id="messagesSection">
  <h3>Messages</h3>
  <ul id="messagesList">
    <?php include('display_announcement.php'); ?>
  </ul>
</div>
  <footer>
    <p>&copy; 2025 Student Dashboard. All rights reserved.</p>
  </footer>
   <script src="script.js">script.js</script>

</body>
</html>
