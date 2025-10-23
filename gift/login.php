<?php
session_start();
include_once 'config/Database.php';
include_once 'models/User.php';

// Check if user is already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$email = $password = "";
$email_err = $password_err = $login_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Create user object
    $user = new User($db);
    
    // Validate email
    if(empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    // Validate password
    if(empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }
    
    // Check input errors before authenticating
    if(empty($email_err) && empty($password_err)) {
        // Set user properties
        $user->email = $email;
        $user->password = $password;
        
        // Attempt to login
        if($user->login()) {
            // Store data in session variables
            $_SESSION["user_id"] = $user->id;
            $_SESSION["user_name"] = $user->first_name . " " . $user->last_name;
            $_SESSION["user_role"] = $user->role;
            
            // Redirect user based on role
            if($user->role == "admin") {
                header("location: admin/index.php");
            } else {
                header("location: index.php");
            }
            exit();
        } else {
            // Login failed
            $login_err = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gift Shop</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* ========================================
   LOGIN PAGE - GIFT SHOP THEME
   Consistent with Header, Footer & Pages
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
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

/* Auth Container */
.auth-container {
    max-width: 450px;
    margin: 4rem auto;
    padding: 3rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    position: relative;
    overflow: hidden;
}

/* Decorative Background */
.auth-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #e74c3c, #c0392b, #e74c3c);
    background-size: 200% 100%;
    animation: gradientShift 3s ease infinite;
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

/* Page Title */
.auth-container h2 {
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 2rem;
    position: relative;
}

.auth-container h2::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #e74c3c;
    margin: 0.5rem auto 0;
    border-radius: 2px;
}

/* Alert Messages */
.alert {
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
    border: 1px solid transparent;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

/* Form */
.auth-container form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* Form Groups */
.form-group {
    position: relative;
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

/* Input Fields */
.form-group input {
    padding: 1rem 1.2rem;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-group input:focus {
    outline: none;
    border-color: #e74c3c;
    background: white;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    transform: translateY(-1px);
}

/* Invalid Feedback */
.is-invalid {
    border-color: #e74c3c !important;
    background: #fdf2f2;
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 0.85rem;
    margin-top: 0.25rem;
    display: block;
}

/* Submit Button */
.btn {
    padding: 1.2rem;
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231, 76, 60, 0.3);
    background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
}

.btn:active {
    transform: translateY(0);
}

/* Auth Links */
.auth-links {
    text-align: center;
    margin-top: 1.5rem;
}

.auth-links p {
    margin-bottom: 0.75rem;
    color: #666;
    font-size: 0.95rem;
}

.auth-links a {
    color: #e74c3c;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
}

.auth-links a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -2px;
    left: 50%;
    background: #e74c3c;
    transition: all 0.3s ease;
}

.auth-links a:hover::after {
    width: 100%;
    left: 0;
}

.auth-links a:hover {
    color: #c0392b;
}

/* Loading State */
.btn.loading {
    pointer-events: none;
    opacity: 0.8;
}

.btn.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid transparent;
    border-top-color: white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* ========================================
   RESPONSIVE DESIGN
======================================== */

@media (max-width: 768px) {
    .auth-container {
        margin: 2rem 1rem;
        padding: 2rem;
        border-radius: 15px;
    }
    
    .auth-container h2 {
        font-size: 1.7rem;
    }
}

@media (max-width: 480px) {
    .auth-container {
        margin: 1rem;
        padding: 1.5rem;
    }
    
    .auth-container h2 {
        font-size: 1.5rem;
    }
    
    .form-group input {
        padding: 0.9rem 1rem;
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

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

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

.auth-container {
    animation: fadeInUp 0.6s ease forwards;
}

/* Input Focus Animation */
@keyframes inputFocus {
    0% {
        transform: translateY(0);
        box-shadow: none;
    }
    100% {
        transform: translateY(-1px);
        box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    }
}

.form-group input:focus {
    animation: inputFocus 0.3s ease;
}

/* ========================================
   HEADER & FOOTER OVERRIDES
======================================== */

/* Ensure header/footer don't interfere */
.main-header {
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
}

.main-footer {
    margin-top: 3rem;
}

/* Mobile Header Adjustment */
@media (max-width: 768px) {
    .main-header {
        position: relative;
    }
}

/* ========================================
   ACCESSIBILITY
======================================== */

.form-group label:focus,
.btn:focus,
.auth-links a:focus {
    outline: 2px solid #e74c3c;
    outline-offset: 2px;
}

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

/* Screen Reader Only */
.form-group input::before {
    content: attr(aria-label);
    position: absolute;
    clip: rect(0, 0, 0, 0);
}

/* ========================================
   UTILITY CLASSES
======================================== */

.text-center { text-align: center; }
.mb-1 { margin-bottom: 0.5rem; }
.mb-2 { margin-bottom: 1rem; }
.mt-2 { margin-top: 1rem; }

/* Print Styles */
@media print {
    .auth-container {
        box-shadow: none;
        border: 1px solid #ccc;
    }
    
    .btn {
        background: #000 !important;
        color: #fff !important;
    }
}
</style>
</head>
<body>
    <!-- Header Section -->
    <?php include_once 'includes/header.php'; ?>
    
    <!-- Login Section -->
    <section class="auth-container">
        <h2>Login to Your Account</h2>
        
        <?php if(!empty($login_err)): ?>
            <div class="alert alert-danger"><?php echo $login_err; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $email; ?>" class="<?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $email_err; ?></span>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="<?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">Login</button>
            </div>
            <div class="auth-links">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p><a href="forgot-password.php">Forgot Password?</a></p>
            </div>
        </form>
    </section>
    
    <!-- Footer -->
    <?php include_once 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>