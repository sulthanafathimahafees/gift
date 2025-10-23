<?php
session_start();
include_once '../config/Database.php';
include_once '../models/Product.php';
include_once '../models/Category.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Create database instance
$database = new Database();
$db = $database->getConnection();

// Create product object
$product = new Product($db);

// Create category object
$category = new Category($db);
$categories = $category->getCategories();

// Initialize variables
$name = $description = $price = $stock = "";
$category_id = $is_featured = 0;
$image = "";
$id = "";
$error_message = $success_message = "";

// Check if editing existing product
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $product->id = $id;
    
    // Get product details
    if($product->getProduct()) {
        $name = $product->name;
        $description = $product->description;
        $price = $product->price;
        $stock = $product->stock;
        $category_id = $product->category_id;
        $is_featured = $product->is_featured;
        $image = $product->image;
    } else {
        $error_message = "Product not found.";
    }
}

// Process form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Set product properties
    $product->name = $_POST['name'];
    $product->description = $_POST['description'];
    $product->price = $_POST['price'];
    $product->stock = $_POST['stock'];
    $product->category_id = $_POST['category_id'];
    $product->is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_dir = dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'products';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $upload_path = $upload_dir . DIRECTORY_SEPARATOR . $new_filename;

            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $product->image = $new_filename;
            } else {
                $error_message = "Failed to upload image. Path: " . $upload_path;
            }
        } else {
            $error_message = "Invalid file type. Allowed: jpg, jpeg, png, gif";
        }
    }

    if(empty($error_message)) {
        // Update or create product
        if(!empty($id)) {
            $product->id = $id;
            if($product->update()) {
                $success_message = "Product updated successfully.";
            } else {
                $error_message = "Unable to update product.";
            }
        } else {
            if($product->create()) {
                $success_message = "Product created successfully.";
                // Clear form after successful creation
                $name = $description = $price = $stock = "";
                $category_id = $is_featured = 0;
            } else {
                $error_message = "Unable to create product.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($id) ? 'Add New Product' : 'Edit Product'; ?> - Gift Shop Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
/* Product Form Styles */
.product-form {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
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

textarea.form-control {
    min-height: 150px;
    resize: vertical;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.checkbox-group input[type="checkbox"] {
    width: 18px;
    height: 18px;
    border: 2px solid #e9ecef;
}

.form-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.btn-submit {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #c0392b, #a93226);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

.btn-cancel {
    padding: 1rem 2rem;
    background: #ecf0f1;
    color: #2c3e50;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #bdc3c7;
    transform: translateY(-2px);
}

/* Image Preview */
.image-preview {
    margin-top: 1rem;
    max-width: 200px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.image-preview img {
    width: 100%;
    height: auto;
    display: block;
}

/* Alert Messages */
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
@media (max-width: 768px) {
    .product-form {
        padding: 1.5rem;
    }
    
    .form-buttons {
        flex-direction: column;
    }
    
    .btn-submit,
    .btn-cancel {
        width: 100%;
    }
}

/* Loading State */
.loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Required Field Indicator */
.required::after {
    content: '*';
    color: #e74c3c;
    margin-left: 4px;
}

/* Custom File Input */
.file-input-container {
    position: relative;
    overflow: hidden;
}

.file-input-button {
    display: inline-block;
    padding: 0.8rem 1rem;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.file-input-button:hover {
    background: #e9ecef;
}

.file-input {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.file-name {
    margin-left: 1rem;
    color: #666;
}
</style>
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <?php include_once 'includes/header.php'; ?>
    
    <div class="admin-container">
        <!-- Admin Sidebar -->
        <?php include_once 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1><?php echo empty($id) ? 'Add New Product' : 'Edit Product'; ?></h1>
                <a href="products.php" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Back to Products
                </a>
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
            
            <form class="product-form" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name" class="required">Product Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="required">Description</label>
                    <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($description); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="category_id" class="required">Category</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php while($category_row = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?php echo $category_row['id']; ?>" <?php echo $category_id == $category_row['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category_row['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="price" class="required">Price ($)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($price); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="stock" class="required">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?php echo htmlspecialchars($stock); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <div class="file-input-container">
                        <label class="file-input-button">
                            <i class="fas fa-upload"></i> Choose File
                            <input type="file" id="image" name="image" class="file-input" accept="image/*">
                        </label>
                        <span class="file-name" id="file-name"><?php echo $image ? $image : 'No file chosen'; ?></span>
                    </div>
                    <?php if($image): ?>
                        <div class="image-preview">
                            <img src="../assets/images/products/<?php echo htmlspecialchars($image); ?>" alt="Current product image">
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group checkbox-group">
                    <input type="checkbox" id="is_featured" name="is_featured" <?php echo $is_featured ? 'checked' : ''; ?>>
                    <label for="is_featured">Featured Product</label>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> <?php echo empty($id) ? 'Create Product' : 'Update Product'; ?>
                    </button>
                    <a href="products.php" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </main>
    </div>
    
    <script>
    // Update file name display
    document.getElementById('image').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'No file chosen';
        document.getElementById('file-name').textContent = fileName;
    });

    // Form submission loading state
    document.querySelector('.product-form').addEventListener('submit', function(e) {
        this.classList.add('loading');
    });
    </script>
</body>
</html>