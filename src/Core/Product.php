<?php
namespace Core;

abstract class Product {
    protected string $name;
    protected float $price;
    protected int $stock;

    public function __construct($name, $price, $stock = 0) {
        $this->name  = $name;
        $this->price = $price;
        $this->stock = $stock;
    }
    // MAGIC GET
    public function __get($prop) {
        return $this->$prop ?? null;
    }
    // MAGIC SET
    public function __set($prop, $value) {
        if (isset($this->$prop)) {
            $this->$prop = $value;
        }
    }
    // MAGIC ToString
    public function __toString() {
        return "{$this->name} | ₱{$this->price} | Stock: {$this->stock}";
    }

    abstract public function showType();
}