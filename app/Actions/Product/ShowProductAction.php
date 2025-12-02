<?php

namespace App\Actions\Product;

use App\Decorators\CalculateProductPrice;
use App\Decorators\CheckProductQuantity;
use App\DTO\Filters\ProductFilterDTO;
use App\DTO\ProductDTO;
use App\Models\Product;
use Illuminate\Support\Collection;

final class ShowProductAction
{
    public function __construct()
    {

    }

    public function handle(ProductFilterDTO $productFilterDTO): ProductDTO
    {
        $product = Product::query();

        if (! empty($productFilterDTO->formatCheckQuantity)) {
            $product->with('orders');
        }
        if (! empty($productFilterDTO->withCategory)) {
            $product->with('categories');
        }
        if (! empty($productFilterDTO->slug)) {
            $product->whereSlug($productFilterDTO->slug);
        }
        if (! empty($productFilterDTO->id)) {
            $product->whereId($productFilterDTO->id);
        }

        return ProductDTO::format($product->firstOrFail(), $productFilterDTO);
    }
}
