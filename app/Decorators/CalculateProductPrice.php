<?php

namespace App\Decorators;

use App\DTO\ProductDTO;

readonly class CalculateProductPrice
{
    public function __construct(private ProductDTO $productDTO)
    {
        if ($this->productDTO->sale_off) {
            $this->productDTO->sale_price = $this->productDTO->price - (($this->productDTO->price / 100) * $this->productDTO->sale_off);
            return;
        }

        if (is_null($this->productDTO->sale_price)) {
            $this->productDTO->sale_price = $this->productDTO->price;
            $this->productDTO->price = 0;
        }
    }

    public function getProduct(): ProductDTO
    {
        return $this->productDTO;
    }
}
