<?php
class Order {
    private $conn;
    private $table = 'orders';

    // Order properties
    public $id;
    public $user_id;
    public $total_amount;
    public $order_status;
    public $created;
    public $payment_status;
    public $shipping_address;
    public $billing_address;
    public $tracking_number;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get orders for a specific user
    public function getUserOrders($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                 WHERE user_id = :user_id 
                 ORDER BY created DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt;
    }

    // Get single order
    public function getOrder() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->user_id = $row['user_id'];
            $this->total_amount = $row['total_amount'];
            $this->order_status = $row['order_status'];
            $this->created = $row['created'];
            $this->payment_status = $row['payment_status'];
            $this->shipping_address = $row['shipping_address'];
            $this->billing_address = $row['billing_address'];
            $this->tracking_number = $row['tracking_number'];
            return true;
        }

        return false;
    }

    // Get order items
    public function getOrderItems() {
        $query = "SELECT oi.*, p.name, p.price, p.image 
                 FROM order_items oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id = :order_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $this->id);
        $stmt->execute();

        return $stmt;
    }

    // Create new order
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                 SET 
                    user_id = :user_id,
                    total_amount = :total_amount,
                    order_status = :order_status,
                    payment_status = :payment_status,
                    shipping_address = :shipping_address,
                    billing_address = :billing_address";

        $stmt = $this->conn->prepare($query);

        // Clean and bind data
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->order_status = htmlspecialchars(strip_tags($this->order_status));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->shipping_address = htmlspecialchars(strip_tags($this->shipping_address));
        $this->billing_address = htmlspecialchars(strip_tags($this->billing_address));

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':total_amount', $this->total_amount);
        $stmt->bindParam(':order_status', $this->order_status);
        $stmt->bindParam(':payment_status', $this->payment_status);
        $stmt->bindParam(':shipping_address', $this->shipping_address);
        $stmt->bindParam(':billing_address', $this->billing_address);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    // Add order items
    public function addOrderItem($order_id, $product_id, $quantity, $price) {
        $query = "INSERT INTO order_items
                 SET 
                    order_id = :order_id,
                    product_id = :product_id,
                    quantity = :quantity,
                    price = :price";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':order_id', $order_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':price', $price);

        return $stmt->execute();
    }

    // Update order status
    public function updateStatus() {
        $query = "UPDATE " . $this->table . "
                 SET 
                    order_status = :order_status,
                    payment_status = :payment_status,
                    tracking_number = :tracking_number
                 WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->order_status = htmlspecialchars(strip_tags($this->order_status));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->tracking_number = htmlspecialchars(strip_tags($this->tracking_number));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':order_status', $this->order_status);
        $stmt->bindParam(':payment_status', $this->payment_status);
        $stmt->bindParam(':tracking_number', $this->tracking_number);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }
}
?>