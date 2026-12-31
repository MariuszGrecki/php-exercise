<?php

class Invoice
{
    public int $id;
    public string $number;
    public float $total;

    public function __construct(
        int $id,
        string $number,
        float $total
    )
    {
        $this->id = $id;
        $this->number = $number;
        $this->total = $total;
    }
}

$invoice = new Invoice(10, 'FV/10/2026', 123.45);

echo $invoice->number;

echo $invoice->total;
