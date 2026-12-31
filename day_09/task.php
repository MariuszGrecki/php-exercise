<?php

class Invoice
{
    public function __construct(
        public int $id,
        public string $number,
        public string $status
    ) {}
}

$invoice = new Invoice(
    10,
    'FV/11/2026',
    'draft'
);

echo $invoice->number;