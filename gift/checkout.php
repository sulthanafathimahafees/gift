<?php
session_start();
require_once 'config/Database.php';
require_once 'config/payment_config.php';
require_once 'vendor/autoload.php'; // Make sure to install Razorpay SDK using composer
use Razorpay\Api\Api;

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Calculate total from cart
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    if (!empty($productIds)) {
        $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
        $stmt = $db->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
        $stmt->execute($productIds);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($products as $product) {
            $quantity = intval($_SESSION['cart'][$product['id']]);
            $price = floatval($product['price']);
            $total += $price * $quantity;
        }
    }
}

$tax = $total * 0.07;
$shipping = 5.00;
$final_amount = ($total + $tax + $shipping);
$amount_in_cents = intval(round($final_amount * 100)); // Convert to cents and ensure it's an integer

// Initialize Razorpay API
$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

// Convert USD to INR (approximate conversion rate: 1 USD = 83 INR)
$amount_in_inr = intval(round($final_amount * 83));
$amount_in_paise = $amount_in_inr * 100; // Convert to paise (1 INR = 100 paise)

// Create order
$orderData = [
    'receipt' => 'rcpt_' . time(),
    'amount' => $amount_in_paise,
    'currency' => 'INR',
    'payment_capture' => 1
];

$razorpayOrder = $api->order->create($orderData);
$razorpayOrderId = $razorpayOrder['id'];
$_SESSION['razorpay_order_id'] = $razorpayOrderId;

// Get user details
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Gift Shop</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
    .checkout-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    .checkout-form {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .order-summary {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 2rem;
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

    .btn-pay {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-pay:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eee;
    }

    .price-row:last-child {
        border-bottom: none;
        font-weight: 700;
        font-size: 1.2rem;
        margin-top: 1rem;
    }

    @media (max-width: 768px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="checkout-container">
        <h1>Checkout</h1>
        
        <div class="checkout-grid">
            <div class="checkout-form">
                <h2>Billing Details</h2>
                <form id="checkout-form">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" id="name" value="<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" class="form-control" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" id="address" value="<?php echo htmlspecialchars($user['address']); ?>" required>
                    </div>
                </form>
            </div>

            <div class="order-summary">
                <h2>Order Summary</h2>
                <div class="price-row">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Tax (7%)</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Shipping</span>
                    <span>$<?php echo number_format($shipping, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Total (USD)</span>
                    <span>$<?php echo number_format($final_amount, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Total (INR)</span>
                    <span>₹<?php echo number_format($amount_in_inr, 2); ?></span>
                </div>
                <p style="font-size: 0.8rem; color: #666; margin: 10px 0;">* Amount will be charged in Indian Rupees (INR)</p>
                <button id="pay-button" class="btn-pay">Pay Now</button>
            </div>
        </div>
    </div>

    <script>
    var options = {
        "key": "<?php echo RAZORPAY_KEY_ID; ?>",
        "amount": "<?php echo $amount_in_paise; ?>",
        "currency": "INR",
        "name": "Gift Shop",
        "description": "Order Payment",
        "image": "assets/images/logo.png",
        "order_id": "<?php echo $razorpayOrderId; ?>",
        "handler": function (response){
            // Send payment details to server
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'process-payment.php';

            var fields = {
                'razorpay_payment_id': response.razorpay_payment_id,
                'razorpay_order_id': response.razorpay_order_id,
                'razorpay_signature': response.razorpay_signature
            };

            for(var key in fields) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        },
        "prefill": {
            "name": "<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>",
            "email": "<?php echo htmlspecialchars($user['email']); ?>",
            "contact": "<?php echo htmlspecialchars($user['phone']); ?>"
        },
        "theme": {
            "color": "#e74c3c"
        }
    };
    var rzp = new Razorpay(options);
    document.getElementById('pay-button').onclick = function(e){
        rzp.open();
        e.preventDefault();
    }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
