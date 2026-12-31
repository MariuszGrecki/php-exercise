<?php

class Invoice
{
    public string $number;
    public string $status = 'draft';

    public function __construct(string $number)
    {
        $this->number = $number;
    }
}

$invoice = new Invoice('FV/11/2026');

echo $invoice->number . ' / ' . $invoice->status;