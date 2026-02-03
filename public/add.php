<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$error = '';
$success = '';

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
            $sql = "INSERT INTO products (name, description, price, category, quantity) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $description, $price, $category, $quantity]);
            $success = "Item added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding item: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="card fade-in" style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Item</h2>
    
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
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category">
        </div>
        
        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <label>Price</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" value="0">
            </div>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <div class="flex-between">
            <a href="index.php" class="btn" style="background: #475569; color: white;">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Item</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
