<?php
require_once "autoload.php";
session_start();

use Core\Inventory;
use Models\Item;

if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = new Inventory();
}

$inventory = $_SESSION['inventory'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    
    if (empty($name)) {
        $error = 'Product name is required!';
    } elseif ($inventory->productExists($name)) {
        $error = 'Product is already added! Please add stocks instead.';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0!';
    } elseif ($stock < 0) {
        $error = 'Stock cannot be negative!';
    } else {
        $item = new Item($name, $price, $stock);
        $inventory->addItem($item);
        $message = 'Product added successfully!';
        
        // Redirect to home after 2 seconds
        header("refresh:2;url=index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Add New Product</h1>
        
        <a href="index.php" class="back-link">🏠</a>
        
        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
            <p>Redirecting to home...</p>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (!$message): ?>
        <form method="POST" class="form">
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price (₱):</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Initial Stock:</label>
                <input type="number" id="stock" name="stock" min="0" value="0" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Product</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
        
        <footer class="footer">
            © 2025 Inventory System. All rights reserved
        </footer>
    </div>
</body>
</html>