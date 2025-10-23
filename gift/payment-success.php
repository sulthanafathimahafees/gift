<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Gift Shop</title>
    <style>
    .success-container {
        max-width: 600px;
        margin: 4rem auto;
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: #27ae60;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        color: white;
        font-size: 2.5rem;
    }

    .success-message h1 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }

    .success-message p {
        color: #666;
        margin-bottom: 2rem;
    }

    .btn-continue {
        display: inline-block;
        padding: 1rem 2rem;
        background: #e74c3c;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-continue:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="success-message">
            <h1>Payment Successful!</h1>
            <p>Thank you for your purchase. Your order has been successfully placed and will be processed shortly.</p>
            <a href="index.php" class="btn-continue">Continue Shopping</a>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
