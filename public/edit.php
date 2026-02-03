<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$id = $_GET['id'] ?? null;
if (!$id) {
    redirect('index.php');
}

$error = '';
$success = '';

// Fetch existing product
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token'] ?? '');
    
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $quantity = $_POST['quantity'] ?? 0;

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        try {
            $sql = "UPDATE products SET name = ?, description = ?, price = ?, category = ?, quantity = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $description, $price, $category, $quantity, $id]);
            $success = "Item updated successfully!";
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = "Error updating item: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="card fade-in" style="max-width: 600px; margin: 0 auto;">
    <h2>Edit Item</h2>
    
    <?php if ($error): ?>
        <div class="text-danger" style="margin-bottom: 1rem;"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="color: #4ade80; margin-bottom: 1rem;"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>">
        </div>
        
        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?php echo htmlspecialchars($product['quantity']); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        
        <div class="flex-between">
            <a href="index.php" class="btn" style="background: #475569; color: white;">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Item</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
