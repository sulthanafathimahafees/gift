<?php
session_start();
include_once 'config/Database.php';
include_once 'models/Product.php';

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Redirect to login if not authenticated for checkout
if (isset($_GET['checkout']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Handle quantity update or removal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        $productId = intval($_POST['product_id']);
        $qty = intval($_POST['quantity']);
        if ($qty > 0) {
            $_SESSION['cart'][$productId] = $qty;
        }
    } elseif (isset($_POST['remove'])) {
        $productId = intval($_POST['product_id']);
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
    }
}

// Fetch cart items from session
$cartItems = [];
if (!empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
    
    $stmt = $db->prepare("
        SELECT id, name, price, image 
        FROM products 
        WHERE id IN ($placeholders)
    ");
    $stmt->execute($productIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        $cartItems[] = [
            'id' => $product['id'],
            'product_id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $_SESSION['cart'][$product['id']]
        ];
    }
}

// Calculate totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += floatval($item['price']) * intval($item['quantity']);
}
$tax      = $subtotal * 0.07;
$shipping = 5.00;
$total    = $subtotal + $tax + $shipping;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
<style>
    /* ========================================
   CART PAGE - GIFT SHOP THEME
   Consistent with Homepage Design
======================================== */

/* Reset and Base Styles */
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

/* Header (Consistent with Homepage) */
header {
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
}

.logo {
    font-size: 1.8rem;
    font-weight: bold;
    color: #e74c3c;
    text-decoration: none;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.nav-links a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-links a:hover {
    color: #e74c3c;
}

/* Main Cart Container */
.cart-container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 2rem;
    min-height: 70vh;
}

/* Page Title */
.cart-container h1 {
    text-align: center;
    margin-bottom: 2rem;
    color: #2c3e50;
    font-size: 2.5rem;
    font-weight: 700;
}

/* Empty Cart Message */
.cart-container p {
    text-align: center;
    font-size: 1.5rem;
    color: #666;
    margin: 3rem 0;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.cart-container a {
    color: #e74c3c;
    text-decoration: none;
    font-weight: 600;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.cart-container a:hover {
    border-bottom-color: #e74c3c;
}

/* Cart Form */
.cart-form {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 2rem;
}

/* Cart Table */
.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th,
.cart-table td {
    padding: 1.5rem;
    text-align: left;
    border-bottom: 1px solid #f1f1f1;
}

.cart-table th {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 1px;
}

.cart-table td {
    vertical-align: middle;
    background: #fff;
}

/* Table Cells */
.cart-table img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    object-fit: cover;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.cart-table img:hover {
    transform: scale(1.05);
}

.cart-table .product-name {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
}

.cart-table .price,
.cart-table .subtotal {
    font-weight: 700;
    color: #e74c3c;
    font-size: 1.1rem;
}

/* Quantity Input */
.cart-table input[type="number"] {
    width: 70px;
    padding: 0.75rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-align: center;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.cart-table input[type="number"]:focus {
    outline: none;
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
}

/* Cart Buttons */
.btn-update,
.btn-remove {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    margin: 0 0.25rem;
}

.btn-update {
    background: #3498db;
    color: white;
}

.btn-update:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.btn-remove {
    background: #e74c3c;
    color: white;
}

.btn-remove:hover {
    background: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
}

/* Cart Summary */
.cart-summary {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 2.5rem;
    max-width: 400px;
    margin: 0 auto;
}

.cart-summary h2 {
    margin-bottom: 2rem;
    color: #2c3e50;
    text-align: center;
    font-size: 1.8rem;
    font-weight: 700;
    position: relative;
}

.cart-summary h2::after {
    content: '';
    display: block;
    width: 50px;
    height: 3px;
    background: #e74c3c;
    margin: 0.5rem auto 0;
    border-radius: 2px;
}

.cart-summary p {
    margin-bottom: 1.2rem;
    display: flex;
    justify-content: space-between;
    font-size: 1.1rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f1f1f1;
}

.cart-summary p:last-child {
    border-bottom: none;
    font-size: 1.3rem;
    padding-top: 1rem;
}

.cart-summary p strong {
    color: #e74c3c;
    font-size: 1.2rem;
}

/* Checkout Button */
.btn-checkout {
    display: block;
    width: 100%;
    padding: 1.2rem;
    background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
    color: white;
    text-decoration: none;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 10px;
    margin-top: 1.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
}

.btn-checkout:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
    text-decoration: none;
    color: white;
}

/* Footer (Consistent with Homepage) */
footer {
    background: #2c3e50;
    color: white;
    text-align: center;
    padding: 3rem 0 1rem;
    margin-top: 3rem;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Success/Error Messages */
.message {
    padding: 1rem 2rem;
    margin: 1rem 0;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
}

.message.success {
    background: #d4edda;
    color: #155724;
    border: 2px solid #c3e6cb;
}

.message.error {
    background: #f8d7da;
    color: #721c24;
    border: 2px solid #f5c6cb;
}

/* Loading Animation */
.loading {
    display: inline-block;
    width: 16px;
    height: 16px;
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
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 768px) {
    .cart-container {
        padding: 0 1rem;
        margin: 1rem;
    }

    .cart-container h1 {
        font-size: 2rem;
    }

    /* Mobile Table - Card Layout */
    .cart-table {
        display: block;
        width: 100%;
    }

    .cart-table thead {
        display: none;
    }

    .cart-table tr {
        display: block;
        background: white;
        margin-bottom: 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 1rem;
    }

    .cart-table td {
        display: block;
        text-align: center;
        padding: 0.75rem 0;
        border: none;
        position: relative;
        padding-left: 50%;
    }

    .cart-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 6px;
        width: 45%;
        font-weight: 600;
        color: #2c3e50;
    }

    .cart-table td img {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 60px;
        height: 60px;
    }

    .cart-table td[data-label="Product"] {
        padding-left: 1rem;
        text-align: left;
    }

    .cart-table td[data-label="Product"]::before {
        display: none;
    }

    /* Mobile Buttons */
    .cart-table td:last-child {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding-left: 0;
    }

    .btn-update,
    .btn-remove {
        width: 100%;
        margin: 0;
    }

    /* Summary */
    .cart-summary {
        max-width: 100%;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .btn-checkout {
        padding: 1rem;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .cart-container h1 {
        font-size: 1.8rem;
    }

    .cart-table td {
        padding: 0.5rem 0;
        font-size: 0.95rem;
    }

    .cart-table img {
        width: 50px;
        height: 50px;
    }

    .cart-summary {
        padding: 1rem;
    }

    .cart-summary p {
        font-size: 1rem;
    }
}

/* Animations */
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

.cart-table tr {
    animation: fadeInUp 0.5s ease forwards;
}

.cart-table tr:nth-child(1) { animation-delay: 0.1s; }
.cart-table tr:nth-child(2) { animation-delay: 0.2s; }
.cart-table tr:nth-child(3) { animation-delay: 0.3s; }
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="cart-container">
    <h1>Shopping Cart</h1>

    <?php if (!$cartItems): ?>
        <p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
    <?php else: ?>
        <form method="post" class="cart-form">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="80"></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td>
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" required>
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                            </td>
                            <td>$<?= number_format(floatval($item['price']) * intval($item['quantity']), 2) ?></td>
                            <td>
                                <button type="submit" name="update" class="btn-update">Update</button>
                                <button type="submit" name="remove" class="btn-remove">Remove</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </form>

        <div class="cart-summary">
            <h2>Order Summary</h2>
            <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
            <p>Tax (7%): $<?= number_format($tax, 2) ?></p>
            <p>Shipping: $<?= number_format($shipping, 2) ?></p>
            <p><strong>Total: $<?= number_format($total, 2) ?></strong></p>
            <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
