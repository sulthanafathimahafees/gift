<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ========================================
   HEADER - GIFT SHOP THEME
   Consistent with Homepage & Cart
======================================== */

/* Main Header */
.main-header {
    background: #fff;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 0.5rem 0;
}

/* Container */
.main-header .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

/* Logo */
.logo h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
}

.logo h1 a {
    text-decoration: none;
    color: inherit;
}

.logo h1 span {
    color: #e74c3c;
}

/* Main Navigation */
.main-nav ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 2.5rem;
}

.main-nav a {
    text-decoration: none;
    color: #2c3e50;
    font-weight: 500;
    font-size: 1rem;
    padding: 0.5rem 0;
    position: relative;
    transition: all 0.3s ease;
}

.main-nav a:hover,
.main-nav a.active {
    color: #e74c3c;
}

.main-nav a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -5px;
    left: 50%;
    background: #e74c3c;
    transition: all 0.3s ease;
}

.main-nav a:hover::after,
.main-nav a.active::after {
    width: 100%;
    left: 0;
}

/* Header Actions */
.header-actions {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

/* Search Box */
.search-box {
    position: relative;
    max-width: 250px;
}

.search-box form {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border-radius: 25px;
    padding: 0.5rem;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.search-box form:hover,
.search-box form:focus-within {
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
}

.search-box input[type="text"] {
    border: none;
    background: transparent;
    outline: none;
    padding: 0.5rem 1rem;
    font-size: 0.95rem;
    width: 100%;
    color: #333;
}

.search-box input::placeholder {
    color: #999;
}

.search-box button {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.3s ease;
}

.search-box button:hover {
    color: #e74c3c;
}

/* User Actions */
.user-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-actions a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    border-radius: 20px;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.user-actions a:hover {
    color: #e74c3c;
    background: #f8f9fa;
}

.login-link,
.register-link {
    color: #e74c3c;
    font-weight: 600;
}

.account-link,
.logout-link {
    background: #f8f9fa;
    color: #2c3e50;
}

/* Cart Link */
.cart-link {
    position: relative;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 50%;
    color: #333;
    text-decoration: none;
    transition: all 0.3s ease;
}

.cart-link:hover {
    background: #e74c3c;
    color: white;
    transform: scale(1.1);
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #e74c3c;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: bold;
    min-width: 20px;
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    flex-direction: column;
    cursor: pointer;
    padding: 0.5rem;
}

.mobile-menu-toggle i {
    font-size: 1.5rem;
    color: #333;
}

/* ========================================
   MOBILE RESPONSIVE
======================================== */

@media (max-width: 1024px) {
    .main-header .container {
        padding: 0 1rem;
    }
    
    .main-nav ul {
        gap: 1.5rem;
    }
    
    .search-box {
        max-width: 200px;
    }
}

@media (max-width: 768px) {
    .main-header .container {
        padding: 0.75rem 1rem;
    }
    
    /* Mobile Menu */
    .main-nav {
        position: fixed;
        top: 0;
        right: -100%;
        width: 280px;
        height: 100vh;
        background: #fff;
        box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
        transition: right 0.3s ease;
        z-index: 1001;
        padding: 5rem 1.5rem 1.5rem;
    }
    
    .main-nav.active {
        right: 0;
    }
    
    .main-nav ul {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .main-nav a {
        padding: 1rem;
        border-bottom: 1px solid #f1f1f1;
        font-size: 1.1rem;
    }
    
    /* Mobile Header Layout */
    .header-actions {
        gap: 1rem;
    }
    
    .search-box {
        max-width: 150px;
    }
    
    .user-actions {
        gap: 0.5rem;
    }
    
    .user-actions a {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
    
    /* Show Mobile Toggle */
    .mobile-menu-toggle {
        display: flex;
    }
    
    /* Hide Desktop Nav */
    .main-nav {
        order: 3;
    }
    
    .header-actions {
        order: 2;
    }
}

@media (max-width: 480px) {
    .logo h1 {
        font-size: 1.5rem;
    }
    
    .search-box {
        max-width: 120px;
    }
    
    .search-box input {
        font-size: 0.85rem;
    }
    
    .user-actions a {
        font-size: 0.8rem;
        padding: 0.4rem;
    }
    
    .cart-link {
        padding: 0.5rem;
    }
    
    .cart-count {
        width: 18px;
        height: 18px;
        font-size: 0.7rem;
    }
}

/* Mobile Menu Overlay */
.mobile-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.mobile-menu-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* ========================================
   ANIMATIONS
======================================== */

@keyframes slideInRight {
    from {
        right: -100%;
    }
    to {
        right: 0;
    }
}

.main-nav.active {
    animation: slideInRight 0.3s ease forwards;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.main-header .container > * {
    animation: fadeInDown 0.5s ease forwards;
}

/* Cart Count Animation */
.cart-count {
    animation: bounce 0.6s ease;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-5px); }
    60% { transform: translateY(-3px); }
}

/* Focus States for Accessibility */
.main-nav a:focus,
.user-actions a:focus,
.search-box input:focus,
.btn:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

/* Font Awesome Icons */
.main-header i {
    font-size: 1rem;
    transition: color 0.3s ease;
}
    </style>
</head>
<body>
   
<header class="main-header">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <h1>Gift<span>Shop</span></h1>
            </a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <div class="search-box">
                <form action="products.php" method="GET">
                    <input type="text" name="search" placeholder="Search gifts...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="user-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="account.php" class="account-link"><i class="fas fa-user"></i> My Account</a>
                    <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="login-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="register-link"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
                <a href="cart.php" class="cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                </a>
            </div>
        </div>
        <div class="mobile-menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header> 
</body>
</html>