<?php
session_start();
require_once 'config/Database.php';
require_once 'config/payment_config.php';
require_once 'vendor/autoload.php';
require_once 'models/Order.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = false;
$error = null;

if (!empty($_POST['razorpay_payment_id']) && !empty($_POST['razorpay_order_id']) && !empty($_POST['razorpay_signature'])) {
    $api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

    try {
        $attributes = array(
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_order_id' => $_POST['razorpay_order_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);

        // Create database instance
        $database = new Database();
        $db = $database->getConnection();

        // Create new order
        $order = new Order($db);
        $order->user_id = $_SESSION['user_id'];
        
        // Calculate totals from cart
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

        $tax = floatval($total) * 0.07;
        $shipping = 5.00;
        $final_amount = floatval($total) + floatval($tax) + floatval($shipping);
        
        // Convert to INR for database storage
        $amount_in_inr = $final_amount * 83;  // Using the same conversion rate as checkout

        // Get user details for shipping
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Set order details
        $order->total_amount = floatval($amount_in_inr);
        $order->order_status = 'processing';
        $order->payment_status = 'paid';
        $order->shipping_address = json_encode([
            'address' => $user['address'],
            'city' => $user['city'],
            'postal_code' => $user['postal_code'],
            'country' => $user['country']
        ]);
        $order->billing_address = $order->shipping_address;

        // Create the order
        $order_id = $order->create();

        if ($order_id) {
            // Add order items
            foreach ($products as $product) {
                $quantity = $_SESSION['cart'][$product['id']];
                $order->addOrderItem($order_id, $product['id'], $quantity, $product['price']);
            }

            // Clear the cart
            unset($_SESSION['cart']);
            
            $success = true;
        } else {
            $error = "Failed to create order";
        }

    } catch(SignatureVerificationError $e) {
        $error = 'Payment verification failed';
    }
} else {
    $error = 'Payment failed';
}

if ($success) {
    header('Location: payment-success.php');
    exit();
} else {
    // Handle error
    $_SESSION['payment_error'] = $error;
    header('Location: checkout.php');
    exit();
}
?>
