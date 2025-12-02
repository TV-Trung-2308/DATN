<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class CustomerDTO extends Data
{
    public function __construct(
        public ?int $id,
        public string $full_name,
        public string $phone,
        public string $email,
        public string $province,
        public string $district,
        public string $ward,
        public string $address,
    ) {}
}
