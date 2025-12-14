<?php
namespace Core;

use Models\Item;

class Inventory {
    private array $items = [];

    public function addItem(Item $item) {
        $this->items[] = $item;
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
}