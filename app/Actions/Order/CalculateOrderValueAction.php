<?php

namespace App\Actions\Order;

use App\Actions\Product\ListProductAction;
use App\DTO\Filters\ProductFilterDTO;

final readonly class CalculateOrderValueAction
{
    public function __construct(
        private ListProductAction $listProductAction
    ) {
    }

    public function handle(array $products): array
    {
        $originProducts = $this->listProductAction->handle(new ProductFilterDTO(ids: collect($products)->pluck('id')->toArray()));

        $keyByIdOriginProducts = $originProducts->keyBy('id');

        $totalValue = collect($products)->map(fn (array $product) => $keyByIdOriginProducts[$product['id']]->sale_price * intVal($product['quantity']))->sum();

        $setting = app('default-setting');

        $shippingFee = $totalValue > $setting->freeship_price ? 0 : $setting->cod;

        return [
            'total_value' => $totalValue,
            'shipping_fee' => $shippingFee,
        ];
    }
}
