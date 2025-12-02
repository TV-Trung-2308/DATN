<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class OrderDTO extends Data
{
    public function __construct(
        public ?int $id,
        public ?string $note,
        public int $payment_method,
        public int $value,
        public int $shipping_fee,
        public int $shipping_method,
        public int $customer_id,
    ) {}
}
