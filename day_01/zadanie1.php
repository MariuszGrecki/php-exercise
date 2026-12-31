<?php

class Customer
{
    public string $name = 'Anna';

    public function __clone():void 
    {
        $this->customer = clone $this->customer;
    }
}

$a = new Customer();
$b = $a;

$b->name = 'Jan';

echo $a->name; // Jan