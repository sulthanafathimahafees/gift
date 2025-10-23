<?php
session_start();
include_once 'config/Database.php';
include_once 'models/Product.php';
include_once 'models/Category.php';

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create product object
$product = new Product($db);

// Get product ID from URL parameter
$product_id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Missing product ID.');

// Set product ID property
$product->id = $product_id;

// Get product details
$product->getProduct();

// If product doesn't exist, redirect to products page
if(!$product->name) {
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product->name; ?> - Gift Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* ========================================
   PRODUCT DETAILS PAGE - GIFT SHOP THEME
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

/* Product Details Section */
.product-details {
    padding: 4rem 0;
    min-height: 100vh;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Product Details Container */
.product-details-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

/* Product Gallery */
.product-gallery {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.product-gallery img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 0.3s ease;
    display: block;
}

.product-gallery:hover img {
    transform: scale(1.02);
}

/* Product Info Details */
.product-info-details h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.category {
    color: #7f8c8d;
    font-size: 1rem;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 500;
}

.price {
    font-size: 2.5rem;
    font-weight: bold;
    color: #e74c3c;
    margin-bottom: 1.5rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
}

/* Stock Status */
.stock-status {
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 2rem;
    display: inline-block;
}

.stock-status.in-stock {
    background: #d4edda;
    color: #155724;
    border: 2px solid #c3e6cb;
}

.stock-status.out-of-stock {
    background: #f8d7da;
    color: #721c24;
    border: 2px solid #f5c6cb;
}

/* Description */
.description {
    margin-bottom: 2.5rem;
}

.description h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    position: relative;
}

.description h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: #e74c3c;
}

.description p {
    color: #666;
    line-height: 1.7;
    font-size: 1rem;
}

/* Add to Cart Section */
.add-to-cart {
    display: flex;
    gap: 2rem;
    align-items: center;
    margin-bottom: 3rem;
    padding: 2rem 0;
    border-top: 1px solid #e9ecef;
    border-bottom: 1px solid #e9ecef;
}

/* Quantity Controls */
.quantity {
    display: flex;
    align-items: center;
    gap: 0;
    background: #f8f9fa;
    border-radius: 25px;
    padding: 0.25rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.decrease-qty,
.increase-qty {
    width: 45px;
    height: 45px;
    border: none;
    background: #e74c3c;
    color: white;
    border-radius: 50%;
    font-size: 1.2rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.decrease-qty:hover,
.increase-qty:hover {
    background: #c0392b;
    transform: scale(1.1);
}

#product-qty {
    width: 70px;
    height: 45px;
    border: none;
    background: white;
    text-align: center;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 10px;
    outline: none;
}

#product-qty:focus {
    box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.2);
}

/* Add to Cart Button */
.btn {
    flex: 1;
    padding: 1.2rem 2rem;
    background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
}

.btn.loading {
    pointer-events: none;
    opacity: 0.8;
}

/* Product Meta */
.product-meta {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.product-meta p {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #666;
    font-size: 0.95rem;
}

.product-meta i {
    color: #e74c3c;
    font-size: 1.1rem;
    width: 20px;
}

/* ========================================
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 1024px) {
    .product-details-container {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 2rem;
    }
    
    .add-to-cart {
        flex-direction: column;
        align-items: stretch;
    }
    
    .quantity {
        justify-content: center;
        margin-bottom: 1rem;
    }
}

@media (max-width: 768px) {
    .product-details {
        padding: 2rem 0;
    }
    
    .container {
        padding: 0 1rem;
    }
    
    .product-details-container {
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .product-gallery img {
        height: 350px;
    }
    
    .product-info-details h2 {
        font-size: 2rem;
    }
    
    .price {
        font-size: 2rem;
    }
    
    .add-to-cart {
        padding: 1.5rem 0;
    }
}

@media (max-width: 480px) {
    .product-gallery img {
        height: 280px;
    }
    
    .product-info-details h2 {
        font-size: 1.7rem;
    }
    
    .price {
        font-size: 1.8rem;
    }
    
    .product-details-container {
        padding: 1rem;
    }
    
    .description p {
        font-size: 0.95rem;
    }
    
    .btn {
        padding: 1rem;
        font-size: 1rem;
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

.product-details-container {
    animation: fadeInUp 0.6s ease forwards;
}

/* Quantity Button Animation */
@keyframes quantityPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.decrease-qty:active,
.increase-qty:active {
    animation: quantityPulse 0.2s ease;
}

/* Add to Cart Success Animation */
@keyframes successBounce {
    0%, 100% { transform: translateY(0); }
    25% { transform: translateY(-5px); }
    50% { transform: translateY(-10px); }
    75% { transform: translateY(-5px); }
}

.btn.success {
    animation: successBounce 0.6s ease;
    background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
}

/* Loading Spinner */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.btn.loading::after {
    content: '';
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 0.5rem;
}

/* ========================================
   UTILITY CLASSES
======================================== */

.hidden { display: none !important; }
.text-center { text-align: center; }

/* ========================================
   ACCESSIBILITY
======================================== */

.product-info-details h2:focus,
.btn:focus,
.decrease-qty:focus,
.increase-qty:focus,
#product-qty:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

.stock-status:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

/* Screen Reader */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* ========================================
   PRINT STYLES
======================================== */

@media print {
    .product-details {
        padding: 0;
    }
    
    .product-details-container {
        box-shadow: none;
        border: 1px solid #ccc;
        grid-template-columns: 1fr;
    }
    
    .add-to-cart,
    .btn,
    .quantity {
        display: none;
    }
    
    .product-gallery img {
        height: auto;
        max-height: 300px;
    }
}
</style>
</head>
<body>
    <!-- Header Section -->
    <?php include_once 'includes/header.php'; ?>
    
    <!-- Product Details Section -->
    <section class="product-details">
        <div class="container">
            <div class="product-details-container">
                <div class="product-gallery">
                    <img src="assets/images/products/<?php echo $product->image; ?>" alt="<?php echo $product->name; ?>">
                </div>
                <div class="product-info-details">
                    <h2><?php echo $product->name; ?></h2>
                    <p class="category">Category: <?php echo $product->category_id; ?></p>
                    <p class="price">$<?php echo $product->price; ?></p>
                    
                    <?php if($product->stock > 0): ?>
                        <p class="stock-status in-stock">In Stock (<?php echo $product->stock; ?> available)</p>
                    <?php else: ?>
                        <p class="stock-status out-of-stock">Out of Stock</p>
                    <?php endif; ?>
                    
                    <div class="description">
                        <h3>Description</h3>
                        <p><?php echo $product->description; ?></p>
                    </div>
                    
                    <?php if($product->stock > 0): ?>
                        <div class="add-to-cart">
                            <div class="quantity">
                                <button class="decrease-qty">-</button>
                                <input type="number" id="product-qty" value="1" min="1" max="<?php echo $product->stock; ?>">
                                <button class="increase-qty">+</button>
                            </div>
                            <button class="btn" id="add-to-cart-btn" data-id="<?php echo $product->id; ?>">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-meta">
                        <p><i class="fas fa-shield-alt"></i> Secure Payment</p>
                        <p><i class="fas fa-truck"></i> Fast Delivery</p>
                        <p><i class="fas fa-undo"></i> Easy Returns</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include_once 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
    <script>
        // Quantity buttons functionality
        document.querySelector('.decrease-qty').addEventListener('click', function() {
            const qtyInput = document.getElementById('product-qty');
            if(parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
            }
        });
        
        document.querySelector('.increase-qty').addEventListener('click', function() {
            const qtyInput = document.getElementById('product-qty');
            const maxQty = parseInt(qtyInput.getAttribute('max'));
            if(parseInt(qtyInput.value) < maxQty) {
                qtyInput.value = parseInt(qtyInput.value) + 1;
            }
        });
        
        // Add to cart functionality
        document.getElementById('add-to-cart-btn').addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantity = document.getElementById('product-qty').value;
            
            // Send AJAX request to add item to cart
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'cart-actions.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if(this.status === 200) {
                    const response = JSON.parse(this.responseText);
                    if(response.success) {
                        // Update cart count in header
                        document.querySelector('.cart-count').textContent = response.cart_count;
                        
                        // Show success message
                        alert('Product added to cart successfully!');
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            };
            xhr.send('action=add&product_id=' + productId + '&quantity=' + quantity);
        });
    </script>
</body>
</html>