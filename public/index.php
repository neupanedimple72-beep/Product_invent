<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

// require_login(); // Temporarily disabled to debug

// Fetch products
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card fade-in">
    <div class="flex-between" style="margin-bottom: 2rem;">
        <h2>Dashboard</h2>
        <a href="add.php" class="btn btn-primary">Add New Item</a>
    </div>

    <div style="margin-bottom: 2rem;">
        <input type="text" id="searchInput" placeholder="Quick Filter..." onkeyup="filterTable()" style="max-width: 300px;">
    </div>

    <table id="productTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product['id']); ?></td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo htmlspecialchars($product['category']); ?></td>
                <td><?php echo format_price($product['price']); ?></td>
                <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Edit</a>
                    <a href="delete.php?id=<?php echo $product['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if (empty($products)): ?>
        <p class="text-center" style="margin-top: 2rem; color: #94a3b8;">No items found. Add one to get started!</p>
    <?php endif; ?>
</div>

<script>
function filterTable() {
    // Simple client-side filter for the dashboard table
    const input = document.getElementById("searchInput");
    const filter = input.value.toUpperCase();
    const table = document.getElementById("productTable");
    const tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let visible = false;
        const tds = tr[i].getElementsByTagName("td");
        for(let j=0; j<tds.length - 1; j++) {
            if (tds[j] && tds[j].innerText.toUpperCase().indexOf(filter) > -1) {
                visible = true;
            }
        }
        tr[i].style.display = visible ? "" : "none";
    }
}
</script>

<?php include '../includes/footer.php'; ?>
