<!-- submit_announcement.php (Admin Folder) -->
<?php
$message="";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcementText = trim($_POST['announcementText']);

    if (!empty($announcementText)) {
        $file = 'announcement.txt';
        file_put_contents($file, $announcementText);
       $message= "Announcement posted!";
    } else {
        $message= "Please write an announcement!";
    }
}
?>