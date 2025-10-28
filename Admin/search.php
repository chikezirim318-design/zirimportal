<?php
// search.php
$data = ['John Doe', 'Jane Smith', 'Alice Johnson', 'Chinedu David', 'Peter Obi'];

$results = [];
$search = '';

if (isset($_GET['query'])) {
    $search = trim($_GET['query']);
    if (!empty($search)) {
        foreach ($data as $item) {
            if (stripos($item, $search) !== false) {
                $results[] = $item;
            }
        }
    }
}
?>

<?php if ($search): ?>
    <h4>Search Results for "<?php echo htmlspecialchars($search); ?>"</h4>
    <ul class="search-results">
        <?php foreach ($results as $result): ?>
            <li class="student-entry">
                <span class="student-name"><?php echo htmlspecialchars($result); ?></span>
                <div class="menu-dots" onclick="toggleMenu(this)">⋮</div>

                <div class="student-menu">
                    <button onclick="uploadFor('<?php echo addslashes($result); ?>')">Upload Results</button>
                    <button onclick="notifyStudent('<?php echo addslashes($result); ?>')">Send Notification</button>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
