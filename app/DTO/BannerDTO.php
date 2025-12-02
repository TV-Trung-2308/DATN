<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class BannerDTO extends Data
{
    public function __construct(
        public ?string $name,
        public ?string $description,
        public string $image,
        public ?string $discount,
        public ?string $label,
        public ?string $link,
    ) {
        $this->image = asset('storage/'.$this->image);
    }
}
