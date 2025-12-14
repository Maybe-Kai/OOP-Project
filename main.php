<?php
require_once "autoload.php";

use Core\Inventory;
use Models\Item;
use Exceptions\StockException;

$inventory = new Inventory();

while (true) {
    echo "\n=== INVENTORY SYSTEM ===\n";
    echo "1. Add Product\n";
    echo "2. List Products\n";
    echo "3. Add Stock\n";
    echo "4. Remove Stock\n";
    echo "5. Exit\n";
    echo "Choose: ";
    $choice = trim(fgets(STDIN));

    switch ($choice) {

        case 1:
            echo "Product name: ";
            $name = trim(fgets(STDIN));

            echo "Price: ";
            $price = floatval(trim(fgets(STDIN)));

            echo "Initial stock: ";
            $stock = intval(trim(fgets(STDIN)));

            $item = new Item($name, $price, $stock);
            $inventory->addItem($item);

            echo "Product added!\n";
            break;

        case 2:
            echo "\n--- Product List ---\n";
            $inventory->listItems();
            break;

        case 3:
            echo "Choose product number: ";
            $index = intval(trim(fgets(STDIN))) - 1;

            $item = $inventory->getItem($index);
            if (!$item) { echo "Invalid product!\n"; break; }

            echo "Quantity to add: ";
            $qty = intval(trim(fgets(STDIN)));

            try {
                $item->addStock($qty);
                echo "Stock updated!\n";
            } catch (StockException $e) {
                echo "Error: " . $e->getMessage() . "\n";
            } finally {
                echo "(Done)\n";
            }
            break;

        case 4:
            echo "Choose product number: ";
            $index = intval(trim(fgets(STDIN))) - 1;

            $item = $inventory->getItem($index);
            if (!$item) { echo "Invalid product!\n"; break; }

            echo "Quantity to remove: ";
            $qty = intval(trim(fgets(STDIN)));

            try {
                $item->removeStock($qty);
                echo "Stock updated!\n";
            } catch (StockException $e) {
                echo "Error: " . $e->getMessage() . "\n";
            } finally {
                echo "(Done)\n";
            }
            break;

        case 5:
            exit("Goodbye!\nCome back anytime!\n");

        default:
            echo "Please only choose numbers 1-5.\n";
    }
}