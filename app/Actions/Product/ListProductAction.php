<?php

namespace App\Actions\Product;

use App\DTO\Filters\ProductFilterDTO;
use App\DTO\ProductDTO;
use App\Enums\OrderStatusEnum;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class ListProductAction
{
    public function __construct()
    {

    }

    public function handle(ProductFilterDTO $productFilterDTO): Collection | LengthAwarePaginator
    {
        $products = Product::query();

        if (! empty($productFilterDTO->ids)) {
            $products->whereIn('id', $productFilterDTO->ids);
        }
        if (! empty($productFilterDTO->categoryId)) {
            $products->withWhereHas('categories', fn ($query) => $query->where('categories.id', $productFilterDTO->categoryId));
        }
        if (! empty($productFilterDTO->search)) {
            $products->where('name', 'like', '%' . $productFilterDTO->search . '%');
        }
        if (! empty($productFilterDTO->formatCheckQuantity)) {
            $products->with(['orders' => fn ($query) => $query->whereNotIn('status', [
                OrderStatusEnum::FAILED->value,
                OrderStatusEnum::WAITING->value
            ])]);
        }
        if (! empty($productFilterDTO->withCategory)) {
            $products->with('categories');
        }
        if (! empty($productFilterDTO->take)) {
            $products->take($productFilterDTO->take);
        }
        if (! empty($productFilterDTO->isLatest)) {
            $products->latest('id');
        }
        if (! empty($productFilterDTO->isSaleOff)) {
            $products->whereNotNull('sale_off')->latest('sale_off');
        }
        if (! empty($productFilterDTO->orderByOrder)) {
            $products->whereHas('orders', fn ($query) => $query->whereNotIn('status', [
                OrderStatusEnum::FAILED->value,
                OrderStatusEnum::WAITING->value
            ]));
        }
        if (! empty($productFilterDTO->perPage)) {
            $response = $products->paginate($productFilterDTO->perPage);

            $response->getCollection()->transform(fn (Product $product) => ProductDTO::format($product, $productFilterDTO));

            return $response;
        }

        $response = $products->get();

        if (! empty($productFilterDTO->isRandom)) {
            $response->shuffle();
        }

        return $response->map(fn (Product $product) => ProductDTO::format($product, $productFilterDTO));
    }
}
