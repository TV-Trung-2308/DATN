<?php

namespace App\DTO;

use App\Decorators\CalculateProductPrice;
use App\Decorators\CheckProductQuantity;
use App\DTO\Filters\ProductFilterDTO;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;

class ProductDTO extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public ?string $short,
        public ?string $slug,
        public ?string $sku,
        public string $image,
        public ?array $attachments,
        public ?array $information,
        public int $cost,
        public ?int $price,
        public int $quantity,
        public ?int $sale_off,
        public null|int|array|Collection $orders,
        public ?int $sale_price,
        public null|array|Collection $categories
    ) {
        $this->image = asset('storage/'.$this->image);
        $this->attachments = collect($this->attachments)
            ->map(fn ($value) => asset('storage/'.$value))
            ->toArray();
        $this->categories = collect($this->categories)
            ->map(fn (Category|array $category) => CategoryDTO::from($category));
    }

    public static function format(Product $product, ProductFilterDTO $productFilterDTO): ProductDTO
    {
        $productDTO = self::from($product);
        if (! empty($productFilterDTO->formatCalculatePrice)) {
            $productDTO = (new CalculateProductPrice($productDTO))->getProduct();
        }
        if (! empty($productFilterDTO->formatCheckQuantity)) {
            $productDTO = (new CheckProductQuantity($productDTO))->getProduct();
        }

        return $productDTO;
    }
}
