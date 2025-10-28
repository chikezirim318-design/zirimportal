<?php
$file = 'announcement.txt';

if (file_exists($file)) {
    $announcements = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach (array_reverse($announcements) as $announcement) {
        echo "<li>" . htmlspecialchars($announcement) . "</li>";
    }
} else {
    echo "<li>No announcements available.</li>";
}
?>
