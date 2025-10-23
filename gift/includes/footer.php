<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ========================================
   FOOTER - GIFT SHOP THEME
   Consistent with Header & Pages
======================================== */

/* Main Footer */
.main-footer {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 4rem 0 1rem;
    margin-top: 5rem;
}

/* Footer Container */
.main-footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Footer Content Grid */
.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2.5rem;
    margin-bottom: 2rem;
}

/* Footer Section */
.footer-section {
    padding: 1rem 0;
}

.footer-section h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    color: #e74c3c;
    position: relative;
    padding-bottom: 0.5rem;
}

.footer-section h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30px;
    height: 2px;
    background: #e74c3c;
    border-radius: 1px;
}

/* About Section */
.about p {
    color: #bdc3c7;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

/* Contact Info */
.contact {
    margin-bottom: 1.5rem;
}

.contact span {
    display: block;
    margin-bottom: 0.75rem;
    color: #bdc3c7;
    font-size: 0.95rem;
    transition: color 0.3s ease;
}

.contact span:hover {
    color: #e74c3c;
}

.contact i {
    color: #e74c3c;
    width: 20px;
    margin-right: 0.5rem;
}

/* Social Links */
.socials {
    display: flex;
    gap: 1rem;
}

.socials a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.socials a:hover {
    background: #e74c3c;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
}

/* Links Section */
.links ul {
    list-style: none;
    padding: 0;
}

.links li {
    margin-bottom: 0.75rem;
}

.links a {
    color: #bdc3c7;
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    display: block;
    padding: 0.25rem 0;
    position: relative;
}

.links a::before {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 1px;
    background: #e74c3c;
    transition: width 0.3s ease;
}

.links a:hover {
    color: #e74c3c;
    padding-left: 0.5rem;
}

.links a:hover::before {
    width: 100%;
}

/* Categories Section */
.categories ul {
    list-style: none;
    padding: 0;
}

.categories li {
    margin-bottom: 0.5rem;
}

.categories a {
    color: #bdc3c7;
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    display: block;
    padding: 0.25rem 0;
}

.categories a:hover {
    color: #e74c3c;
    padding-left: 0.5rem;
}

/* Payment Methods */
.payment-methods {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.payment-methods i {
    font-size: 2rem;
    color: #e74c3c;
    transition: all 0.3s ease;
    padding: 0.5rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.payment-methods i:hover {
    background: #e74c3c;
    color: white;
    transform: scale(1.1);
}

.payment p {
    color: #bdc3c7;
    font-size: 0.9rem;
    font-style: italic;
}

/* Footer Bottom */
.footer-bottom {
    background: rgba(0, 0, 0, 0.2);
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-bottom .container {
    text-align: center;
}

.footer-bottom p {
    margin: 0;
    color: #bdc3c7;
    font-size: 0.9rem;
}

/* ========================================
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 1024px) {
    .footer-content {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
    }
}

@media (max-width: 768px) {
    .main-footer {
        padding: 3rem 0 1rem;
    }
    
    .footer-content {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }
    
    .socials {
        justify-content: center;
    }
    
    .contact span {
        text-align: center;
    }
    
    .payment-methods {
        justify-content: center;
    }
    
    .footer-section h3 {
        text-align: center;
    }
}

@media (max-width: 480px) {
    .main-footer .container {
        padding: 0 1rem;
    }
    
    .socials {
        gap: 0.75rem;
    }
    
    .socials a {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .payment-methods i {
        font-size: 1.5rem;
        width: 40px;
        height: 40px;
    }
    
    .links ul,
    .categories ul {
        text-align: center;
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

.footer-section {
    animation: fadeInUp 0.6s ease forwards;
}

.footer-section:nth-child(1) { animation-delay: 0.1s; }
.footer-section:nth-child(2) { animation-delay: 0.2s; }
.footer-section:nth-child(3) { animation-delay: 0.3s; }
.footer-section:nth-child(4) { animation-delay: 0.4s; }

/* Social Media Hover Animations */
@keyframes iconBounce {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-5px) scale(1.1); }
}

.socials a:hover {
    animation: iconBounce 0.6s ease;
}

/* ========================================
   ACCESSIBILITY
======================================== */

.footer-section a:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
    background: rgba(231, 76, 60, 0.1);
}

.contact span:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .main-footer {
        background: white;
        color: black;
        padding: 1rem 0;
    }
    
    .socials,
    .payment-methods {
        display: none;
    }
}
    </style>
</head>
<body>
  
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h3>About GiftShop</h3>
                <p>We offer a wide selection of unique and thoughtful gifts for every occasion. Our mission is to help you find the perfect gift for your loved ones.</p>
                <div class="contact">
                    <span><i class="fas fa-phone"></i> &nbsp; 123-456-7890</span>
                    <span><i class="fas fa-envelope"></i> &nbsp; info@giftshop.com</span>
                </div>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-section categories">
                <h3>Categories</h3>
                <ul>
                    <?php
                    $category = new Category($db);
                    $categories = $category->getCategories();
                    $count = 0;
                    while ($row = $categories->fetch(PDO::FETCH_ASSOC)) {
                        if ($count < 6) {
                            echo '<li><a href="products.php?category_id=' . $row['id'] . '">' . $row['name'] . '</a></li>';
                            $count++;
                        } else {
                            break;
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="footer-section payment">
                <h3>Payment Methods</h3>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
                <p>Secure payment processing for your peace of mind.</p>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> GiftShop. All rights reserved.</p>
        </div>
    </div>
</footer>  
</body>
</html>