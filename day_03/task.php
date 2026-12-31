<?php

class Product
{
    public string $name;
    public float $price;
    public int $quantity;
}

$first = new Product();
$second = new Product();

$first->name = 'first';
$first->price = 1;
$first->quantity = 2;

$second->name = 'second';
$second->price = 1;
$second->quantity = 2;

echo($first->name);
echo($first->price);
echo($second->name);
echo($second->price);