// Live search functionality
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    
    if (query.length > 2) {
        // Show loading indicator
        searchResults.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Searching...</div>';
        
        searchTimeout = setTimeout(() => {
            fetch(`/search?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(product => {
                            const price = new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(product.price);
                            
                            searchResults.innerHTML += `
                                <div class="search-item border-bottom py-2">
                                    <a href="/product/${product.slug}" class="text-decoration-none text-dark">
                                        <div class="d-flex align-items-center">
                                            <img src="/${product.image}" alt="${product.name}" 
                                                 class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                            <div class="ms-3 flex-grow-1">
                                                <div class="fw-semibold">${product.name}</div>
                                                <div class="text-muted small">${product.category.charAt(0).toUpperCase() + product.category.slice(1)}</div>
                                                <div class="text-dark fw-bold">${price}</div>
                                            </div>
                                            ${product.stock > 0 ? 
                                                '<span class="badge bg-success">In Stock</span>' : 
                                                '<span class="badge bg-danger">Out of Stock</span>'}
                                        </div>
                                    </a>
                                </div>
                            `;
                        });
                        searchResults.innerHTML += `<div class="text-center mt-2"><small class="text-muted">${data.length} product(s) found</small></div>`;
                    } else {
                        searchResults.innerHTML = `
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
                                <p>No products found for "${query}"</p>
                                <small>Try searching with different keywords</small>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    searchResults.innerHTML = `
                        <div class="text-center text-danger py-3">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <p>Error searching products</p>
                            <small>Please try again</small>
                        </div>
                    `;
                });
        }, 300);
    } else if (query.length > 0) {
        searchResults.innerHTML = '<div class="text-center text-muted"><small>Type at least 3 characters to search</small></div>';
    } else {
        searchResults.innerHTML = '';
    }
});

// Clear search when modal is closed
document.getElementById('searchModal').addEventListener('hidden.bs.modal', function () {
    searchInput.value = '';
    searchResults.innerHTML = '';
});

// Focus on search input when modal opens
document.getElementById('searchModal').addEventListener('shown.bs.modal', function () {
    searchInput.focus();
});
