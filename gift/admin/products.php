<?php
session_start();
include_once '../config/Database.php';
include_once '../models/Product.php';
include_once '../models/Category.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create product object
$product = new Product($db);

// Create category object
$category = new Category($db);
$categories = $category->getCategories();

// Handle product deletion
if(isset($_GET['delete']) && !empty($_GET['delete'])) {
    $product->id = $_GET['delete'];
    if($product->delete()) {
        $success_message = "Product deleted successfully.";
    } else {
        $error_message = "Unable to delete product.";
    }
}

// Get all products
$stmt = $product->getProducts();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Gift Shop Admin</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* ========================================
   ADMIN PRODUCTS MANAGEMENT - GIFT SHOP THEME
   Professional Products Table
======================================== */

/* Admin Body & Container (Already defined, but ensuring consistency) */
.admin-body {
    background: #f1f3f4;
}

.admin-container {
    display: grid;
    grid-template-columns: 250px 1fr;
    min-height: 100vh;
}

.admin-main {
    padding: 2rem;
    background: #f1f3f4;
}

/* Admin Header */
.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #e9ecef;
    flex-wrap: wrap;
    gap: 1rem;
}

.admin-header h1 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.btn-small {
    padding: 0.9rem 1.8rem;
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(231, 76, 60, 0.2);
}

.btn-small:hover {
    background: linear-gradient(135deg, #c0392b, #a93226);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

/* Alert Messages */
.alert {
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
    border-radius: 10px;
    border: 1px solid transparent;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}

/* Table Responsive */
.table-responsive {
    overflow-x: auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

/* Admin Table */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.admin-table th,
.admin-table td {
    padding: 1.2rem 1rem;
    text-align: left;
    border-bottom: 1px solid #f1f3f4;
}

.admin-table th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: sticky;
    top: 0;
    z-index: 10;
}

.admin-table td {
    color: #666;
    font-size: 0.95rem;
}

.admin-table tr:hover {
    background: #f8f9fa;
}

/* Product Image in Table */
.admin-table img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.admin-table tr:hover img {
    transform: scale(1.05);
}

/* Price Formatting */
.admin-table .price {
    font-weight: 600;
    color: #e74c3c;
}

/* Stock Status */
.stock-low {
    color: #e67e22;
    font-weight: 600;
}

.stock-out {
    color: #e74c3c;
    font-weight: 600;
}

/* Status Badges */
.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-completed {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Action Buttons */
.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    margin: 0 0.25rem;
    border-radius: 50%;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-icon.edit {
    background: #3498db;
    color: white;
}

.btn-icon.delete {
    background: #e74c3c;
    color: white;
}

.btn-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-icon.edit:hover {
    background: #2980b9;
}

.btn-icon.delete:hover {
    background: #c0392b;
}

/* Text Center */
.text-center {
    text-align: center;
}

/* No Products Message */
.text-center {
    color: #7f8c8d;
    font-style: italic;
}

/* ========================================
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 1024px) {
    .admin-main {
        padding: 1.5rem;
    }
    
    .admin-header {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
    }
    
    .admin-header h1 {
        font-size: 1.8rem;
    }
}

@media (max-width: 768px) {
    .admin-main {
        padding: 1rem;
    }
    
    .admin-header h1 {
        font-size: 1.6rem;
    }
    
    .admin-table {
        font-size: 0.85rem;
    }
    
    .admin-table th,
    .admin-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .admin-table img {
        width: 40px;
        height: 40px;
    }
    
    /* Mobile Table Cards */
    .admin-table {
        border: 0;
    }
    
    .admin-table thead {
        display: none;
    }
    
    .admin-table tr {
        display: block;
        background: white;
        margin-bottom: 1rem;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        padding: 1rem;
        border: 1px solid #e9ecef;
    }
    
    .admin-table td {
        display: block;
        text-align: right;
        padding: 0.75rem 0;
        position: relative;
        padding-left: 50%;
        border: none;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .admin-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 6px;
        width: 45%;
        font-weight: 600;
        color: #2c3e50;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    
    .admin-table td:last-child {
        padding-left: 0;
        text-align: center;
        border-bottom: none;
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    /* Hide ID column on mobile */
    .admin-table td:first-child {
        display: none;
    }
}

@media (max-width: 480px) {
    .btn-small {
        width: 100%;
        justify-content: center;
    }
    
    .admin-table td {
        font-size: 0.8rem;
    }
}

/* ========================================
   ANIMATIONS
======================================== */

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.admin-table tr {
    animation: fadeInUp 0.4s ease forwards;
}

.admin-table tr:nth-child(1) { animation-delay: 0.1s; }
.admin-table tr:nth-child(2) { animation-delay: 0.2s; }
.admin-table tr:nth-child(3) { animation-delay: 0.3s; }

/* Button Hover Animation */
@keyframes buttonPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.btn-icon:hover {
    animation: buttonPulse 0.2s ease;
}

/* Success Alert Animation */
@keyframes alertSlide {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.alert {
    animation: alertSlide 0.4s ease;
}

/* ========================================
   UTILITY CLASSES
======================================== */

.hidden { display: none !important; }
.mb-1 { margin-bottom: 0.5rem; }
.mb-2 { margin-bottom: 1rem; }

/* Loading State */
.loading {
    pointer-events: none;
    opacity: 0.7;
}

.loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #e74c3c;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* ========================================
   ACCESSIBILITY
======================================== */

.admin-table th:focus,
.admin-table td:focus,
.btn-small:focus,
.btn-icon:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
    background: #e3f2fd;
}

.status-badge:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

/* High contrast mode */
@media (prefers-contrast: high) {
    .admin-table th {
        background: #000;
        color: #fff;
    }
}

/* ========================================
   PRINT STYLES
======================================== */

@media print {
    .admin-container {
        grid-template-columns: 1fr;
    }
    
    .btn-small,
    .btn-icon.delete {
        display: none;
    }
    
    .admin-table {
        font-size: 12px;
    }
    
    .admin-table img {
        width: 30px;
        height: 30px;
    }
}
</style>
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <header class="admin-header">
    <div class="logo">
        <a href="../index.php" target="_blank">
            <h1>Gift<span>Shop</span> Admin</h1>
        </a>
    </div>
    <div class="header-actions">
        <div class="dropdown">
            <button class="dropdown-toggle">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['user_name']; ?></span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-menu">
                <a href="../profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header>
    
    <div class="admin-container">
        <!-- Admin Sidebar -->
       <aside class="admin-sidebar">
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li>
                <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>
            </li>
            <li>
                <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="customers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li>
                <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Manage Products</h1>
                <a href="product-form.php" class="btn-small">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            </div>
            
            <?php if(isset($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error_message)): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($products)): ?>
                            <tr>
                                <td colspan="8" class="text-center">No products found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($products as $item): ?>
                                <tr>
                                    <td><?php echo $item['id']; ?></td>
                                    <td>
                                        <img src="../assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="50">
                                    </td>
                                    <td><?php echo $item['name']; ?></td>
                                    <td>
                                        <?php 
                                            // Safely handle missing category_id
                                            $catId = isset($item['category_id']) ? $item['category_id'] : null;
                                            if ($catId) {
                                                $category->id = $catId;
                                                if ($category->getCategory()) {
                                                    echo htmlspecialchars($category->name);
                                                } else {
                                                    echo 'Unknown';
                                                }
                                            } else {
                                                echo 'Uncategorized';
                                            }
                                        ?>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['stock']; ?></td>
                                    <td>
                                        <?php if(!empty($item['is_featured'])): ?>
                                            <span class="status-badge status-completed">Yes</span>
                                        <?php else: ?>
                                            <span class="status-badge status-cancelled">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="product-form.php?id=<?php echo $item['id']; ?>" class="btn-icon" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="products.php?delete=<?php echo $item['id']; ?>" class="btn-icon" title="Delete" onclick="return confirm('Are you sure you want to delete this product?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>