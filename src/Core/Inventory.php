<?php
namespace Core;

use Models\Item;

class Inventory {
    private array $items = [];
    private string $filename = 'Products.txt';

    public function __construct() {
        $this->loadFromFile();
    }

    public function addItem(Item $item) {
        $this->items[] = $item;
        $this->saveToFile();
    }

    public function listItems() {
        if (empty($this->items)) {
            echo "No products found.\n";
            return;
        }

        foreach ($this->items as $i => $item) {
            echo "[" . ($i+1) . "] " . $item . "\n";
        }
    }

    public function getItem(int $index): ?Item {
        return $this->items[$index] ?? null;
    }

    // New method for web interface
    public function getAllItems(): array {
        return $this->items;
    }

    // Check if product name already exists
    public function productExists(string $name): bool {
        foreach ($this->items as $item) {
            if (strcasecmp($item->name, $name) === 0) {
                return true;
            }
        }
        return false;
    }

    // Get total value of all products
    public function getTotalValue(): float {
        $total = 0;
        foreach ($this->items as $item) {
            $total += ($item->price * $item->stock);
        }
        return $total;
    }

    // Save inventory to file
    public function saveToFile() {
        $data = [];
        foreach ($this->items as $item) {
            $data[] = [
                'name' => $item->name,
                'price' => $item->price,
                'stock' => $item->stock
            ];
        }
        file_put_contents($this->filename, json_encode($data, JSON_PRETTY_PRINT));
    }

    // Load inventory from file
    private function loadFromFile() {
        if (file_exists($this->filename)) {
            $content = file_get_contents($this->filename);
            $data = json_decode($content, true);
            
            if (is_array($data)) {
                foreach ($data as $itemData) {
                    $item = new \Models\Item(
                        $itemData['name'],
                        $itemData['price'],
                        $itemData['stock']
                    );
                    $this->items[] = $item;
                }
            }
        }
    }

    // Clear all items and delete file
    public function clearAll() {
        $this->items = [];
        if (file_exists($this->filename)) {
            unlink($this->filename);
        }
    }
}