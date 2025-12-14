<?php
require_once "autoload.php";
session_start();

use Core\Inventory;

// Initialize inventory in session if not exists
if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = new Inventory();
}

$inventory = $_SESSION['inventory'];
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_product') {
        header('Location: add_product.php');
        exit;
    } elseif ($action === 'add_stock') {
        header('Location: manage_stock.php?action=add');
        exit;
    } elseif ($action === 'remove_stock') {
        header('Location: manage_stock.php?action=remove');
        exit;
    } elseif ($action === 'clear_all') {
        $inventory->clearAll();
        unset($_SESSION['inventory']);
        $_SESSION['inventory'] = new Inventory();
        $inventory = $_SESSION['inventory'];
        $message = 'All products cleared!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📦 Inventory Management System</h1>
        
        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="menu">
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="add_product">
                <button type="submit" class="btn btn-primary">➕ Add Product</button>
            </form>
            
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="add_stock">
                <button type="submit" class="btn btn-success">📈 Add Stock</button>
            </form>
            
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="remove_stock">
                <button type="submit" class="btn btn-warning">📉 Remove Stock</button>
            </form>
            
            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to clear all products?');">
                <input type="hidden" name="action" value="clear_all">
                <button type="submit" class="btn btn-danger">🗑️ Clear All</button>
            </form>
        </div>

        <div class="product-list">
            <h2>Product List</h2>
            <?php
            $items = $inventory->getAllItems();
            if (empty($items)):
            ?>
                <p class="empty-message">No products found. Add your first product to get started!</p>
            <?php else: ?>
                <div class="stats-card">
                    <div class="stat-item">
                        <span class="stat-label">Total Products</span>
                        <span class="stat-value"><?= count($items) ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Inventory Value</span>
                        <span class="stat-value">₱<?= number_format($inventory->getTotalValue(), 2) ?></span>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Total Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= htmlspecialchars($item->name) ?></strong></td>
                                <td>₱<?= number_format($item->price, 2) ?></td>
                                <td><span class="stock-badge"><?= $item->stock ?></span></td>
                                <td><strong>₱<?= number_format($item->price * $item->stock, 2) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <footer class="footer">
            © 2025 Inventory System. All rights reserved
        </footer>
    </div>
</body>
</html>