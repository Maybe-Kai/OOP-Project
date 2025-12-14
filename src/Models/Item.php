<?php
namespace Models;

use Core\Product;
use Interfaces\Manageable;
use Exceptions\StockException;

class Item extends Product implements Manageable {

    public function addStock(int $qty) {
        if ($qty <= 0) throw new StockException("Invalid quantity.");
        $this->stock += $qty;
    }

    public function removeStock(int $qty) {
        if ($qty > $this->stock) 
            throw new StockException("Not enough stock to remove!");
        $this->stock -= $qty;
    }

    // Polymorphism (overridden)
    public function showType() {
        return "General Inventory Item";
    }
}