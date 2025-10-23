<?php
session_start();
include_once 'config/Database.php';
include_once 'models/Product.php';
include_once 'models/Category.php';

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create product and category objects
$product = new Product($db);
$category = new Category($db);

// Get category ID from URL parameter
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

// Get search keyword from URL parameter
$search_keyword = isset($_GET['search']) ? $_GET['search'] : null;

// Get products based on category or search
if($search_keyword) {
    $products = $product->search($search_keyword);
    $page_title = "Search Results for: " . $search_keyword;
} elseif($category_id) {
    $products = $product->getProducts($category_id);
    $category->id = $category_id;
    $category->getCategory();
    $page_title = $category->name;
} else {
    $products = $product->getProducts();
    $page_title = "All Products";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Gift Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* ========================================
   PRODUCTS PAGE - GIFT SHOP THEME
   Consistent with All Pages
======================================== */

/* Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
    background-color: #f8f9fa;
}

/* Products Page Section */
.products-page {
    padding: 4rem 0;
    min-height: 100vh;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Products Header */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.products-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.filter-sort select {
    padding: 0.75rem 1.5rem;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    background: white;
    font-size: 1rem;
    font-weight: 500;
    color: #333;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 200px;
}

.filter-sort select:focus {
    outline: none;
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
}

/* Products Container */
.products-container {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 3rem;
}

/* Sidebar */
.sidebar {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    height: fit-content;
    position: sticky;
    top: 100px;
}

.sidebar-section {
    margin-bottom: 2.5rem;
}

.sidebar-section:last-child {
    margin-bottom: 0;
}

.sidebar-section h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    position: relative;
}

.sidebar-section h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30px;
    height: 2px;
    background: #e74c3c;
}

/* Category List */
.category-list {
    list-style: none;
}

.category-list li {
    margin-bottom: 0.75rem;
}

.category-list a {
    display: block;
    padding: 0.75rem 1rem;
    color: #666;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.category-list a:hover,
.category-list a.active {
    background: #e74c3c;
    color: white;
    transform: translateX(5px);
}

/* Price Range */
.price-range {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.price-slider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: #e9ecef;
    outline: none;
    -webkit-appearance: none;
}

.price-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #e74c3c;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(231, 76, 60, 0.3);
}

.price-slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #e74c3c;
    cursor: pointer;
    border: none;
    box-shadow: 0 2px 6px rgba(231, 76, 60, 0.3);
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    justify-content: space-between;
}

.price-inputs input {
    width: 70px;
    padding: 0.5rem;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    text-align: center;
    font-weight: 500;
}

.price-inputs input:focus {
    outline: none;
    border-color: #e74c3c;
}

.price-inputs span {
    color: #666;
    font-weight: 500;
}

.btn-small {
    padding: 0.75rem 1.5rem;
    background: #e74c3c;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-small:hover {
    background: #c0392b;
    transform: translateY(-1px);
}

/* Product Grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
}

/* Product Card */
.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    opacity: 1;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.product-image {
    height: 250px;
    overflow: hidden;
    position: relative;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-info {
    padding: 1.5rem;
}

.product-info h3 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: #2c3e50;
    line-height: 1.3;
}

.category {
    color: #7f8c8d;
    font-size: 0.9rem;
    margin-bottom: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.price {
    font-size: 1.5rem;
    font-weight: bold;
    color: #e74c3c;
    margin-bottom: 1rem;
}

.product-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-cart {
    flex: 1;
    padding: 0.75rem;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-cart:hover {
    background: #229954;
    transform: translateY(-1px);
}

/* No Products */
.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.no-products p {
    font-size: 1.3rem;
    color: #666;
}

/* ========================================
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 1024px) {
    .products-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .sidebar {
        order: 2;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .products-page {
        padding: 2rem 0;
    }
    
    .container {
        padding: 0 1rem;
    }
    
    .products-header {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
    }
    
    .products-header h1 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    .filter-sort select {
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
    }
    
    .sidebar {
        padding: 1.5rem;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.5rem;
    }
    
    .product-image {
        height: 200px;
    }
}

@media (max-width: 480px) {
    .products-header h1 {
        font-size: 1.7rem;
    }
    
    .sidebar {
        padding: 1rem;
    }
    
    .product-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .product-info {
        padding: 1rem;
    }
    
    .product-info h3 {
        font-size: 1.1rem;
    }
}

/* ========================================
   ANIMATIONS
======================================== */

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card {
    animation: fadeInUp 0.6s ease forwards;
}

.product-card:nth-child(1) { animation-delay: 0.1s; }
.product-card:nth-child(2) { animation-delay: 0.2s; }
.product-card:nth-child(3) { animation-delay: 0.3s; }
.product-card:nth-child(4) { animation-delay: 0.4s; }

/* Sort Animation */
.product-card.sorting {
    transition: all 0.5s ease;
}

/* Filter Animation */
.product-card.fade-out {
    animation: fadeOut 0.3s ease forwards;
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; transform: scale(0.9); }
}

/* ========================================
   UTILITY CLASSES
======================================== */

.hidden { display: none !important; }
.visible { display: block !important; }

/* Loading State */
.loading {
    pointer-events: none;
    opacity: 0.7;
}

.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #e74c3c;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ========================================
   ACCESSIBILITY
======================================== */

.sidebar a:focus,
.btn-cart:focus,
.btn-small:focus,
select:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .sidebar,
    .filter-sort,
    .btn-cart,
    .btn-small {
        display: none;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
}
</style>
</head>
<body>
    <!-- Header Section -->
    <?php include_once 'includes/header.php'; ?>
    
    <!-- Products Section -->
    <section class="products-page">
        <div class="container">
            <div class="products-header">
                <h1><?php echo $page_title; ?></h1>
                <div class="filter-sort">
                    <select id="sort-products">
                        <option value="default">Sort by: Default</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name-asc">Name: A to Z</option>
                        <option value="name-desc">Name: Z to A</option>
                    </select>
                </div>
            </div>
            
            <div class="products-container">
                <div class="sidebar">
                    <div class="sidebar-section">
                        <h3>Categories</h3>
                        <ul class="category-list">
                            <li><a href="products.php" class="<?php echo !$category_id ? 'active' : ''; ?>">All Products</a></li>
                            <?php
                            $categories = $category->getCategories();
                            while ($row = $categories->fetch(PDO::FETCH_ASSOC)) {
                                $active_class = ($category_id == $row['id']) ? 'active' : '';
                                echo '<li><a href="products.php?category_id=' . $row['id'] . '" class="' . $active_class . '">' . $row['name'] . '</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                    
                    <div class="sidebar-section">
                        <h3>Price Range</h3>
                        <div class="price-range">
                            <input type="range" min="0" max="100" value="100" class="price-slider" id="price-slider">
                            <div class="price-inputs">
                                <input type="number" value="0" min="0" max="1000" id="min-price">
                                <span>to</span>
                                <input type="number" value="100" min="0" max="1000" id="max-price">
                            </div>
                            <button id="filter-price" class="btn-small">Filter</button>
                        </div>
                    </div>
                </div>
                
                <div class="product-grid">
                    <?php
                    $count = 0;
                    while ($row = $products->fetch(PDO::FETCH_ASSOC)) {
                        $count++;
                        echo '<div class="product-card" data-price="' . $row['price'] . '" data-name="' . $row['name'] . '">';
                        echo '<div class="product-image">';
                        echo '<img src="assets/images/products/' . $row['image'] . '" alt="' . $row['name'] . '">';
                        echo '</div>';
                        echo '<div class="product-info">';
                        echo '<h3>' . $row['name'] . '</h3>';
                        echo '<p class="category">' . $row['category_name'] . '</p>';
                        echo '<p class="price">$' . $row['price'] . '</p>';
                        echo '<div class="product-actions">';
                        echo '<a href="product-details.php?id=' . $row['id'] . '" class="btn-small">View Details</a>';
                        echo '<button class="btn-cart" onclick="addToCart(' . $row['id'] . ')"><i class="fas fa-shopping-cart"></i> Add to Cart</button>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    
                    if($count == 0) {
                        echo '<div class="no-products">';
                        echo '<p>No products found.</p>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include_once 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
    <script>
        // Sort products functionality
        document.getElementById('sort-products').addEventListener('change', function() {
            const sortValue = this.value;
            const productGrid = document.querySelector('.product-grid');
            const products = Array.from(productGrid.querySelectorAll('.product-card'));
            
            products.sort(function(a, b) {
                if(sortValue === 'price-low') {
                    return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                } else if(sortValue === 'price-high') {
                    return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                } else if(sortValue === 'name-asc') {
                    return a.dataset.name.localeCompare(b.dataset.name);
                } else if(sortValue === 'name-desc') {
                    return b.dataset.name.localeCompare(a.dataset.name);
                }
                return 0;
            });
            
            products.forEach(function(product) {
                productGrid.appendChild(product);
            });
        });
        
        // Price filter functionality
        document.getElementById('filter-price').addEventListener('click', function() {
            const minPrice = parseFloat(document.getElementById('min-price').value);
            const maxPrice = parseFloat(document.getElementById('max-price').value);
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(function(product) {
                const price = parseFloat(product.dataset.price);
                if(price >= minPrice && price <= maxPrice) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
        
        // Update price slider
        document.getElementById('price-slider').addEventListener('input', function() {
            document.getElementById('max-price').value = this.value;
        });
    </script>
</body>
</html>