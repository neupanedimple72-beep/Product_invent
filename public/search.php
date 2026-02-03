<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$results = [];
$search_performed = false;

// Handle Advanced Search (POST or GET)
if ($_GET) {
    $name = $_GET['name'] ?? '';
    $category = $_GET['category'] ?? '';
    $min_price = $_GET['min_price'] ?? '';
    $max_price = $_GET['max_price'] ?? '';

    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if (!empty($name)) {
        $sql .= " AND name LIKE ?";
        $params[] = "%$name%";
    }
    if (!empty($category)) {
        $sql .= " AND category LIKE ?";
        $params[] = "%$category%";
    }
    if (!empty($min_price)) {
        $sql .= " AND price >= ?";
        $params[] = $min_price;
    }
    if (!empty($max_price)) {
        $sql .= " AND price <= ?";
        $params[] = $max_price;
    }

    $sql .= " ORDER BY created_at DESC";
    
    // Only search if at least one criterion is set
    if (!empty($params) || isset($_GET['search'])) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        $search_performed = true;
    }
}

include '../includes/header.php';
?>

<div class="card fade-in">
    <h2 style="margin-bottom: 1.5rem;">Advanced Search</h2>
    
    <form method="GET" action="" style="margin-bottom: 2rem;">
        <input type="hidden" name="search" value="1">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            <div class="form-group" style="position: relative;">
                <label>Name (Ajax Autocomplete)</label>
                <input type="text" name="name" id="searchName" autocomplete="off" value="<?php echo htmlspecialchars($name ?? ''); ?>">
                <div id="autocomplete-list" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 10; display: none; margin-top: 0.5rem;"></div>
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" value="<?php echo htmlspecialchars($category ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label>Min Price</label>
                <input type="number" name="min_price" value="<?php echo htmlspecialchars($min_price ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label>Max Price</label>
                <input type="number" name="max_price" value="<?php echo htmlspecialchars($max_price ?? ''); ?>">
            </div>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="search.php" class="btn" style="background: white; border: 1px solid #cbd5e1; color: #64748b;">Clear</a>
        </div>
    </form>

    <?php if ($search_performed): ?>
        <h3 style="margin-bottom: 1rem;">Results (<?php echo count($results); ?>)</h3>
        <?php if (!empty($results)): ?>
            <table id="productTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td><?php echo format_price($product['price']); ?></td>
                        <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center" style="color: #64748b;">No results found.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
const searchInput = document.getElementById('searchName');
const autocompleteList = document.getElementById('autocomplete-list');

searchInput.addEventListener('input', function() {
    const val = this.value;
    if (!val) {
        autocompleteList.style.display = 'none';
        return;
    }
    
    fetch(`api/search.php?q=${encodeURIComponent(val)}`)
        .then(response => response.json())
        .then(data => {
            autocompleteList.innerHTML = '';
            if (data.length > 0) {
                autocompleteList.style.display = 'block';
                data.forEach(item => {
                    const div = document.createElement('div');
                    div.style.padding = '0.75rem';
                    div.style.cursor = 'pointer';
                    div.style.borderBottom = '1px solid #f1f5f9';
                    div.style.color = '#475569';
                    div.innerText = `${item.name} (${item.category})`;
                    
                    div.addEventListener('click', function() {
                        searchInput.value = item.name;
                        autocompleteList.style.display = 'none';
                    });
                    
                    div.addEventListener('mouseover', function() {
                        this.style.background = '#f8fafc';
                        this.style.color = '#89CFF0';
                    });
                    
                    div.addEventListener('mouseout', function() {
                        this.style.background = 'transparent';
                        this.style.color = '#475569';
                    });
                    
                    autocompleteList.appendChild(div);
                });
            } else {
                autocompleteList.style.display = 'none';
            }
        });
});

document.addEventListener('click', function(e) {
    if (e.target !== searchInput) {
        autocompleteList.style.display = 'none';
    }
});
</script>

<?php include '../includes/footer.php'; ?>
