<?php
require_once 'db.php';

try {
    $sql = file_get_contents('../database/inventory.sql');
    $pdo->exec($sql);
    echo "Database setup successfully.";
} catch (PDOException $e) {
    echo "Error setting up database: " . $e->getMessage();
}
?>
