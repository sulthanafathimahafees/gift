<?php
class Product {
    // Database connection and table name
    private $conn;
    private $table_name = "products";
    
    // Object properties
    public $id;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $image;
    public $created;
    public $featured;
    public $stock;
    
    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all products
    public function getProducts($category_id = null) {
        // Select query
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.featured, p.stock, 
                  c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id";
        
        // If category_id is provided, filter by category
        if($category_id) {
            $query .= " WHERE p.category_id = :category_id";
        }
        
        $query .= " ORDER BY p.created DESC";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Bind category_id if provided
        if($category_id) {
            $stmt->bindParam(":category_id", $category_id);
        }
        
        // Execute query
        $stmt->execute();
        
        return $stmt;
    }
    
    // Get featured products
    public function getFeaturedProducts() {
        // Select query
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.stock, 
                  c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.featured = 1 
                  ORDER BY p.created DESC 
                  LIMIT 8";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Execute query
        $stmt->execute();
        
        return $stmt;
    }
    
    // Get single product
    public function getProduct() {
        // Query to read single record
        $query = "SELECT p.id, p.name, p.description, p.price, p.category_id, p.image, p.featured, p.stock, 
                  c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ? 
                  LIMIT 0,1";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Bind id of product to be updated
        $stmt->bindParam(1, $this->id);
        
        // Execute query
        $stmt->execute();
        
        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Set values to object properties
        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->category_id = $row['category_id'];
            $this->image = $row['image'];
            $this->featured = $row['featured'];
            $this->stock = $row['stock'];
            
            return true;
        }
        
        return false;
    }
    
    // Create product
    public function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, category_id=:category_id, 
                  image=:image, featured=:featured, stock=:stock, created=:created";
        
        // Prepare query
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->featured = htmlspecialchars(strip_tags($this->featured));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->created = date('Y-m-d H:i:s');
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":featured", $this->featured);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":created", $this->created);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Update product
    public function update() {
        // Query to update record
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, category_id=:category_id, 
                  image=:image, featured=:featured, stock=:stock 
                  WHERE id=:id";
        
        // Prepare query
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->featured = htmlspecialchars(strip_tags($this->featured));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":featured", $this->featured);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":id", $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Delete product
    public function delete() {
        // Query to delete record
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        // Prepare query
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind id of record to delete
        $stmt->bindParam(1, $this->id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Search products
    public function search($keywords) {
        // Select query
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.featured, p.stock, 
                  c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ? 
                  ORDER BY p.created DESC";
        
        // Prepare statement
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        
        // Bind
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        
        // Execute query
        $stmt->execute();
        
        return $stmt;
    }
}
?>