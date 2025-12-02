<?php

namespace App\Decorators;

use App\DTO\ProductDTO;
use App\Enums\OrderStatusEnum;

readonly class CheckProductQuantity
{
    public function __construct(private ProductDTO $productDTO)
    {
        if (isset($this->productDTO->orders)) {
            if (is_array($this->productDTO->orders)) {
                $this->productDTO->orders = collect($this->productDTO->orders)
                    ->whereNotIn('status', [
                        OrderStatusEnum::FAILED->value,
                        OrderStatusEnum::WAITING->value
                    ])
                    ->sum('pivot.quantity');
            }
            $this->productDTO->orders = $this->productDTO->orders
                ->whereNotIn('status', [
                    OrderStatusEnum::FAILED->value,
                    OrderStatusEnum::WAITING->value
                ])
                ->sum('pivot.quantity');
            $this->productDTO->quantity = $this->productDTO->quantity - $this->productDTO->orders;
        }
    }

    public function getProduct(): ProductDTO
    {
        return $this->productDTO;
    }
}
