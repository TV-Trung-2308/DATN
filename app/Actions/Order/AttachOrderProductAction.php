<?php

namespace App\Actions\Order;

use App\Actions\Product\ShowProductAction;
use App\DTO\Filters\ProductFilterDTO;
use App\DTO\OrderDTO;
use App\Models\Order;
use Exception;
use Throwable;

final readonly class AttachOrderProductAction
{
    public function __construct(private ShowProductAction $showProductAction)
    {

    }

    public function handle(OrderDTO $dto, array $products)
    {
        $order = Order::query()->find($dto->id);

        collect($products)->each(/**
         * @throws Throwable
         */ function ($product) {
            $originalProduct = $this->showProductAction->handle(new ProductFilterDTO(id: $product['id'], formatCheckQuantity: true, formatCalculatePrice: true));
            $isOutOfStock = $originalProduct->quantity - $product['quantity'] < 0;
            throw_if($isOutOfStock, new Exception("Xin lỗi, {$originalProduct->name} chỉ còn lại {$originalProduct->quantity} sản phẩm !"));
        });

        $transform = collect($products)->mapWithKeys(fn ($product) => [$product['id'] => ['quantity' => $product['quantity']]]);

        $order->products()->attach($transform->toArray());
    }
}
