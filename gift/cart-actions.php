<?php
session_start();
include_once 'config/Database.php';
include_once 'models/Product.php';

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create product object
$product = new Product($db);

// Check if action is set
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    $response = [];
    
    switch($action) {
        case 'add':
            // Add item to cart
            if(isset($_POST['product_id']) && isset($_POST['quantity'])) {
                $product_id = $_POST['product_id'];
                $quantity = (int)$_POST['quantity'];
                
                // Get product details
                $product->id = $product_id;
                $product->getProduct();
                
                // Check if product exists
                if($product->name) {
                    // Check if product is in stock
                    if($product->stock >= $quantity) {
                        // Check if product is already in cart
                        if(isset($_SESSION['cart'][$product_id])) {
                            // Update quantity
                            $new_quantity = $_SESSION['cart'][$product_id]['quantity'] + $quantity;
                            
                            // Check if new quantity is available
                            if($product->stock >= $new_quantity) {
                                $_SESSION['cart'][$product_id]['quantity'] = $new_quantity;
                                $response['success'] = true;
                                $response['message'] = 'Product quantity updated in cart.';
                            } else {
                                $response['success'] = false;
                                $response['message'] = 'Not enough stock available.';
                            }
                        } else {
                            // Add product to cart
                            $_SESSION['cart'][$product_id] = [
                                'name' => $product->name,
                                'price' => $product->price,
                                'quantity' => $quantity,
                                'image' => $product->image,
                                'stock' => $product->stock
                            ];
                            $response['success'] = true;
                            $response['message'] = 'Product added to cart successfully.';
                        }
                        
                        // Calculate cart count
                        $cart_count = 0;
                        foreach($_SESSION['cart'] as $item) {
                            $cart_count += $item['quantity'];
                        }
                        $response['cart_count'] = $cart_count;
                    } else {
                        $response['success'] = false;
                        $response['message'] = 'Not enough stock available.';
                    }
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Product not found.';
                }
            } else {
                $response['success'] = false;
                $response['message'] = 'Invalid request.';
            }
            break;
            
        case 'increase':
            // Increase item quantity
            if(isset($_POST['product_id'])) {
                $product_id = $_POST['product_id'];
                
                // Check if product is in cart
                if(isset($_SESSION['cart'][$product_id])) {
                    // Check if new quantity is available
                    if($_SESSION['cart'][$product_id]['quantity'] < $_SESSION['cart'][$product_id]['stock']) {
                        // Increase quantity
                        $_SESSION['cart'][$product_id]['quantity']++;
                        $response['success'] = true;
                        $response['message'] = 'Product quantity increased.';
                    } else {
                        $response['success'] = false;
                        $response['message'] = 'Maximum stock reached.';
                    }
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Product not found in cart.';
                }
            } else {
                $response['success'] = false;
                $response['message'] = 'Invalid request.';
            }
            break;
            
        case 'decrease':
            // Decrease item quantity
            if(isset($_POST['product_id'])) {
                $product_id = $_POST['product_id'];
                
                // Check if product is in cart
                if(isset($_SESSION['cart'][$product_id])) {
                    // Check if quantity is greater than 1
                    if($_SESSION['cart'][$product_id]['quantity'] > 1) {
                        // Decrease quantity
                        $_SESSION['cart'][$product_id]['quantity']--;
                        $response['success'] = true;
                        $response['message'] = 'Product quantity decreased.';
                    } else {
                        // Remove product from cart
                        unset($_SESSION['cart'][$product_id]);
                        $response['success'] = true;
                        $response['message'] = 'Product removed from cart.';
                    }
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Product not found in cart.';
                }
            } else {
                $response['success'] = false;
                $response['message'] = 'Invalid request.';
            }
            break;
            
        case 'remove':
            // Remove item from cart
            if(isset($_POST['product_id'])) {
                $product_id = $_POST['product_id'];
                
                // Check if product is in cart
                if(isset($_SESSION['cart'][$product_id])) {
                    // Remove product from cart
                    unset($_SESSION['cart'][$product_id]);
                    $response['success'] = true;
                    $response['message'] = 'Product removed from cart.';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Product not found in cart.';
                }
            } else {
                $response['success'] = false;
                $response['message'] = 'Invalid request.';
            }
            break;
            
        default:
            $response['success'] = false;
            $response['message'] = 'Invalid action.';
            break;
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    // Redirect to home page if accessed directly
    header('Location: index.php');
    exit();
}
?>