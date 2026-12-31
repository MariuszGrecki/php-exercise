<?php

class Product
{
    public float $price;
    public int $quantity;

    public function __construct(
        float $price,
        int $quantity
    ) {
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function calculateTotal(): float
    {
        return $this->price * $this->quantity;
    }
}

$product = new Product(25.50, 4);

echo $product->calculateTotal();