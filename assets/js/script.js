function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}

function searchProducts() {
    const input = document.getElementById('searchInput');
    const filter = input.value;
    const resultsDiv = document.getElementById('searchResults');
    const tableBody = document.querySelector('#productTable tbody');
    
    // If empty clear search results div but maybe we want to reload full table?
    // For this simple implementation, let's keep the table as is when empty or just hide results suggestions.
    if (filter.length === 0) {
        resultsDiv.innerHTML = '';
        resultsDiv.style.display = 'none';
        // Reload page or re-fetch all? For simplicity in this requirement, let's just leave it. 
        // Or better, let's re-fetch the original list if we want to filter the TABLE.
        // Wait, the requirement says "Ajax Search: Autocomplete search" OR "Live form validation".
        // Let's do a live table filter + autocomplete suggestions.
        
        // Actually, let's just do a live table update for "Live Search" feeling.
        fetch('api/search.php?q=' + encodeURIComponent(filter))
            .then(response => response.json())
            .then(data => {
                // If query is empty, this specific API implementation might return empty. 
                // We should probably handle the "show all" case in frontend or modify backend.
                // Let's just modify the frontend to filter properly.
            });
            
        // simpler approach: Just autocomplete dropdown
        return;
    }

    fetch('api/search.php?q=' + encodeURIComponent(filter))
        .then(response => response.json())
        .then(data => {
            // Live Update the Table
            if (data.length > 0) {
                let html = '';
                data.forEach(product => {
                    html += `
                        <tr>
                            <td>${product.id}</td>
                            <td>${product.name}</td>
                            <td>${product.category}</td>
                            <td>$${product.price}</td>
                            <td>
                                <a href="edit_product.php?id=${product.id}" class="btn btn-primary" style="background-color: #f39c12; font-size: 0.9rem;">Edit</a>
                                <a href="delete_product.php?id=${product.id}" class="btn btn-danger" style="font-size: 0.9rem;" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    `;
                });
                tableBody.innerHTML = html;
            } else {
                tableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No products found</td></tr>';
            }
        })
        .catch(error => console.log(error));
}

// Reload table when search is cleared
const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        if (e.target.value === '') {
            location.reload(); 
        }
    });
}
