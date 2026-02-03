<?php
// Function to recursively set permissions
function fix_permissions($dir) {
    // Standard web permissions: 0755 for folders, 0644 for files
    $dir_perm = 0755;
    $file_perm = 0644;

    if (!is_dir($dir)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    // Change permission of the root directory
    chmod($dir, $dir_perm);
    echo "Fixed directory: $dir (755)<br>";

    foreach ($iterator as $item) {
        // Fix permissions
        if ($item->isDir()) {
            chmod($item->getPathname(), $dir_perm);
            echo "Fixed directory: " . $item->getPathname() . " (755)<br>";
        } else {
            chmod($item->getPathname(), $file_perm);
            echo "Fixed file: " . $item->getPathname() . " (644)<br>";
        }
    }
}

echo "<h2>Starting Permission Fix...</h2>";
echo "<pre>";

try {
    fix_permissions(__DIR__);
    echo "</pre>";
    echo "<h2 style='color:green'>Permissions Fixed! You can now try accessing the site.</h2>";
    echo "<p>Please delete this file (fix_permissions.php) from your server after use for security.</p>";
} catch (Exception $e) {
    echo "</pre>";
    echo "<h2 style='color:red'>Error: " . $e->getMessage() . "</h2>";
}
?>
