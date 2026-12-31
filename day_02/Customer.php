<?php

class Customer
{
    public string $email;

    public function __construct(
        string $email
    ){
        $this->email = $email;
    }
}

$customerA = new Customer('Piotr');
$customerB = new Customer('Adam');

echo($customerA->email);
echo($customerB->email);