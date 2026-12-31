<?php

class OrderItem 
{
    public int $productId;
    public int $quantity;

    public function __construct(int $productId, int $quantity)
    {
        $this->productId = $productId;
        $this->quantity = $quantity;
    }
}

$orderItem = new OrderItem(15, 3);

echo $orderItem->productId . "x" . $orderItem->quantity;