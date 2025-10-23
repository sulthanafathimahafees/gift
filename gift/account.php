<?php
session_start();
include_once 'config/Database.php';
include_once 'models/User.php';
include_once 'models/Order.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create user object and get user details
$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->getUser();

// Create order object and get user's orders
$order = new Order($db);
$orders = $order->getUserOrders($user->id);

// Handle profile update
$success_message = $error_message = '';
if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['update_profile'])) {
        $user->first_name = $_POST['first_name'];
        $user->last_name = $_POST['last_name'];
        $user->phone = $_POST['phone'];
        $user->address = $_POST['address'];
        $user->city = $_POST['city'];
        $user->postal_code = $_POST['postal_code'];
        $user->country = $_POST['country'];
        
        if($user->update()) {
            $success_message = "Profile updated successfully.";
        } else {
            $error_message = "Unable to update profile.";
        }
    } elseif(isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if(password_verify($current_password, $user->password)) {
            if($new_password === $confirm_password) {
                $user->password = $new_password;
                if($user->changePassword()) {
                    $success_message = "Password changed successfully.";
                } else {
                    $error_message = "Unable to change password.";
                }
            } else {
                $error_message = "New passwords do not match.";
            }
        } else {
            $error_message = "Current password is incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Gift Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
/* Account Page Styles */
.account-container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.account-header {
    margin-bottom: 2rem;
    text-align: center;
}

.account-header h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.account-header p {
    color: #666;
    font-size: 1.1rem;
}

.account-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
}

/* Account Navigation */
.account-nav {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    padding: 1.5rem;
}

.account-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.account-nav li:not(:last-child) {
    margin-bottom: 0.5rem;
}

.account-nav a {
    display: flex;
    align-items: center;
    padding: 1rem;
    color: #2c3e50;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
    gap: 0.75rem;
}

.account-nav a:hover,
.account-nav a.active {
    background: #f8f9fa;
    color: #e74c3c;
}

.account-nav i {
    width: 20px;
    text-align: center;
}

/* Account Content */
.account-content {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    padding: 2rem;
}

.content-section {
    display: none;
}

.content-section.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

/* Profile Form */
.profile-form {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
}

.form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    outline: none;
}

/* Order History */
.order-list {
    margin-top: 1rem;
}

.order-item {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1rem;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.order-number {
    font-weight: 600;
    color: #2c3e50;
}

.order-date {
    color: #666;
}

.order-status {
    display: inline-block;
    padding: 0.4rem 0.8rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-processing { background: #cce5ff; color: #004085; }
.status-completed { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #721c24; }

.order-total {
    font-weight: 600;
    color: #e74c3c;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #c0392b, #a93226);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

/* Alerts */
.alert {
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border-radius: 8px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .account-grid {
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .account-grid {
        grid-template-columns: 1fr;
    }
    
    .profile-form {
        grid-template-columns: 1fr;
    }
    
    .account-nav {
        position: sticky;
        top: 1rem;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="account-container">
        <div class="account-header">
            <h1>My Account</h1>
            <p>Welcome back, <?php echo htmlspecialchars($user->first_name . ' ' . $user->last_name); ?>!</p>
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

        <div class="account-grid">
            <nav class="account-nav">
                <ul>
                    <li><a href="#profile" class="active" data-section="profile">
                        <i class="fas fa-user"></i> Profile Information
                    </a></li>
                    <li><a href="#orders" data-section="orders">
                        <i class="fas fa-shopping-bag"></i> Order History
                    </a></li>
                    <li><a href="#security" data-section="security">
                        <i class="fas fa-lock"></i> Security Settings
                    </a></li>
                </ul>
            </nav>

            <div class="account-content">
                <!-- Profile Section -->
                <section id="profile" class="content-section active">
                    <h2>Profile Information</h2>
                    <form class="profile-form" method="post">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" 
                                value="<?php echo htmlspecialchars($user->first_name); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" 
                                value="<?php echo htmlspecialchars($user->last_name); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" class="form-control" 
                                value="<?php echo htmlspecialchars($user->email); ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                value="<?php echo htmlspecialchars($user->phone); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" class="form-control" 
                                value="<?php echo htmlspecialchars($user->address); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" class="form-control" 
                                value="<?php echo htmlspecialchars($user->city); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" 
                                value="<?php echo htmlspecialchars($user->postal_code); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" id="country" name="country" class="form-control" 
                                value="<?php echo htmlspecialchars($user->country); ?>">
                        </div>
                        
                        <div class="form-group" style="grid-column: span 2;">
                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Order History Section -->
                <section id="orders" class="content-section">
                    <h2>Order History</h2>
                    <div class="order-list">
                        <?php if($orders && $orders->rowCount() > 0): ?>
                            <?php while($order_row = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                                <div class="order-item">
                                    <div class="order-header">
                                        <span class="order-number">Order #<?php echo $order_row['id']; ?></span>
                                        <span class="order-date"><?php echo date('M d, Y', strtotime($order_row['created'])); ?></span>
                                    </div>
                                    <div class="order-details">
                                        <span class="order-status status-<?php echo strtolower($order_row['order_status']); ?>">
                                            <?php echo $order_row['order_status']; ?>
                                        </span>
                                        <span class="order-total">$<?php echo number_format($order_row['total_amount'], 2); ?></span>
                                    </div>
                                    <a href="order-details.php?id=<?php echo $order_row['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No orders found.</p>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Security Section -->
                <section id="security" class="content-section">
                    <h2>Security Settings</h2>
                    <form method="post" class="profile-form">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group" style="grid-column: span 2;">
                            <button type="submit" name="change_password" class="btn btn-primary">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // Tab Navigation
    document.querySelectorAll('.account-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active classes
            document.querySelectorAll('.account-nav a').forEach(a => a.classList.remove('active'));
            document.querySelectorAll('.content-section').forEach(section => section.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Show corresponding section
            const sectionId = this.getAttribute('data-section');
            document.getElementById(sectionId).classList.add('active');
        });
    });
    </script>
</body>
</html>