<?php
require_once '../../config/db.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) > 0) {
    // Basic search by name or category
    $sql = "SELECT id, name, category, price FROM products WHERE name LIKE ? OR category LIKE ? LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $term = "%$query%";
    $stmt->execute([$term, $term]);
    $results = $stmt->fetchAll();
    echo json_encode($results);
} else {
    echo json_encode([]);
}
?>
