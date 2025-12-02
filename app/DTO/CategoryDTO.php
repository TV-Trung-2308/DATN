<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class CategoryDTO extends Data
{
    public function __construct(
        public ?int $id,
        public string $name,
        public ?string $description,
        public string $image,
        public ?int $products_count,
    ) {
        $this->image = asset('storage/'.$this->image);
    }
}
