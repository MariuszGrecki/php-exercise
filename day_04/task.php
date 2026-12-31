<?php

class Product
{
    public function calculateTotal(
        float $price,
        int $quantity
    ): float {
        $sum  = $price * $quantity;

        return $sum;
    }
}

$product = new Product();

echo $product->calculateTotal(25.50, 4);