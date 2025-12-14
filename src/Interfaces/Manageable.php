<?php
namespace Interfaces;

interface Manageable {
    public function addStock(int $qty);
    public function removeStock(int $qty);
}