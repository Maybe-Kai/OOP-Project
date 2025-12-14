<?php
require_once "autoload.php";
session_start();

use Core\Inventory;
use Exceptions\StockException;

if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = new Inventory();
}

$inventory = $_SESSION['inventory'];
$action = $_GET['action'] ?? 'add';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = intval($_POST['product_index'] ?? -1);
    $qty = intval($_POST['quantity'] ?? 0);
    
    $item = $inventory->getItem($index);
    
    if (!$item) {
        $error = 'Invalid product selected!';
    } else {
        try {
            if ($action === 'add') {
                $item->addStock($qty);
                $message = "Stock added successfully! New stock: {$item->stock}";
            } else {
                $item->removeStock($qty);
                $message = "Stock removed successfully! New stock: {$item->stock}";
            }
            
            // Save changes to file
            $inventory->saveToFile();
            
            // Redirect after 2 seconds
            header("refresh:2;url=index.php");
        } catch (StockException $e) {
            $error = $e->getMessage();
        }
    }
}

$items = $inventory->getAllItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $action === 'add' ? 'Add' : 'Remove' ?> Stock - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?= $action === 'add' ? '📈 Add Stock' : '📉 Remove Stock' ?></h1>
        
        <a href="index.php" class="back-link">🏠</a>
        
        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
            <p>Redirecting to home...</p>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (empty($items)): ?>
            <p class="empty-message">No products available. Please add products first!</p>
            <a href="add_product.php" class="btn btn-primary">Add Product</a>
        <?php elseif (!$message): ?>
        <form method="POST" class="form">
            <div class="form-group">
                <label for="product_index">Select Product:</label>
                <select id="product_index" name="product_index" required>
                    <option value="">-- Choose a product --</option>
                    <?php foreach ($items as $index => $item): ?>
                        <option value="<?= $index ?>">
                            [<?= $index + 1 ?>] <?= htmlspecialchars($item->name) ?> 
                            (Current Stock: <?= $item->stock ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn <?= $action === 'add' ? 'btn-success' : 'btn-warning' ?>">
                    <?= $action === 'add' ? 'Add Stock' : 'Remove Stock' ?>
                </button>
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