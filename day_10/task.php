<?php

class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $sku,
        public int $quantity
    ) {}
}

$product = new Product(1, 'LOG-001', 10);

$product->quantity = 25;

echo $product->sku . ' / ' . $product->quantity;