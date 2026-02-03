<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Error deleting item.");
    }
}

redirect('index.php');
?>
